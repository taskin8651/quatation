<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Mail\SmtpTestMail;
use App\Models\Company;
use App\Models\Setting;
use App\Services\CompanyMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! $request->user()->isSuperAdmin()) {
            return $request->user()->company_id
                ? redirect()->route('admin.companies.edit', $request->user()->company_id)
                : redirect()->route('admin.dashboard');
        }

        $companies = Company::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->withCount(['customers', 'quotations'])
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.companies.index', compact('companies'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isSuperAdmin(), 403, 'Only Super Admin can create new companies.');

        return view('admin.companies.create', ['company' => new Company]);
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403, 'Only Super Admin can create new companies.');

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);
        $data = $this->handleUploads($request, $data);

        $company = Company::create($data);

        return redirect()->route('admin.companies.edit', $company)->with('success', 'Company created successfully.');
    }

    public function edit(Request $request, Company $company): View
    {
        $this->ensureAccess($request, $company);

        $smtp = null;
        $smtpConfigured = false;

        if ($request->user()->isSuperAdmin()) {
            $smtp = Setting::get('smtp', [
                'host' => '', 'port' => 587, 'username' => '', 'encryption' => 'tls',
                'from_address' => '', 'from_name' => '',
            ], $company->id);
            $smtpConfigured = ! empty($smtp['host']);
            $smtp['password'] = '';
        }

        return view('admin.companies.edit', compact('company', 'smtp', 'smtpConfigured'));
    }

    public function update(UpdateCompanyRequest $request, Company $company): RedirectResponse
    {
        $this->ensureAccess($request, $company);

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);
        $data = $this->handleUploads($request, $data, $company);

        $company->update($data);

        if ($request->user()->isSuperAdmin()) {
            $this->updateSmtp($request, $company);
        }

        return redirect()->route('admin.companies.edit', $company)->with('success', 'Company updated successfully.');
    }

    public function sendTestEmail(Request $request, Company $company): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $data = $request->validate(['test_email' => ['required', 'email', 'max:255']]);

        $smtp = CompanyMailer::resolveSettings($company);

        if (! $smtp) {
            return back()->with('error', 'Please save this company\'s SMTP settings before sending a test email.');
        }

        try {
            Mail::mailer(CompanyMailer::mailerFor($company))
                ->to($data['test_email'])
                ->send(new SmtpTestMail(
                    $company,
                    $smtp['from_address'] ?: ($company->email ?: config('mail.from.address')),
                    $smtp['from_name'] ?: $company->name,
                ));
        } catch (\Throwable $e) {
            return back()->with('error', 'Test email failed: '.$e->getMessage());
        }

        return back()->with('success', 'Test email sent to '.$data['test_email'].'.');
    }

    private function updateSmtp(Request $request, Company $company): void
    {
        $data = $request->validate([
            'smtp.host' => ['nullable', 'string', 'max:255'],
            'smtp.port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'smtp.username' => ['nullable', 'string', 'max:255'],
            'smtp.password' => ['nullable', 'string', 'max:255'],
            'smtp.encryption' => ['nullable', 'in:tls,ssl,none'],
            'smtp.from_address' => ['nullable', 'email', 'max:255'],
            'smtp.from_name' => ['nullable', 'string', 'max:255'],
        ]);

        $smtp = $data['smtp'] ?? [];

        if (empty($smtp)) {
            return;
        }

        $existing = Setting::get('smtp', [], $company->id);

        $smtp['password'] = filled($smtp['password'] ?? null)
            ? Crypt::encryptString($smtp['password'])
            : ($existing['password'] ?? null);

        Setting::set('smtp', $smtp, $company->id);
    }

    public function toggleStatus(Request $request, Company $company): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $company->update(['status' => ! $company->status]);

        return back()->with('success', 'Company status updated.');
    }

    public function destroy(Request $request, Company $company): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $company->delete();

        return redirect()->route('admin.companies.index')->with('success', 'Company deleted successfully.');
    }

    private function ensureAccess(Request $request, Company $company): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $request->user()->company_id === $company->id,
            403
        );
    }

    private function handleUploads(Request $request, array $data, ?Company $company = null): array
    {
        foreach (['logo' => 'companies/logos', 'favicon' => 'companies/logos', 'signature' => 'companies/signatures'] as $field => $path) {
            if ($request->hasFile($field)) {
                if ($company?->{$field}) {
                    Storage::disk('public')->delete($company->{$field});
                }
                $data[$field] = $request->file($field)->store($path, 'public');
            } else {
                unset($data[$field]);
            }
        }

        return $data;
    }
}
