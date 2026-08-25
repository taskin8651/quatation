<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('admin.companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company): RedirectResponse
    {
        $this->ensureAccess($request, $company);

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);
        $data = $this->handleUploads($request, $data, $company);

        $company->update($data);

        return redirect()->route('admin.companies.edit', $company)->with('success', 'Company updated successfully.');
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
