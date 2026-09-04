<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Company;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class RegisterController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $company = Company::create([
                'name' => $data['company_name'],
                'currency' => 'INR',
                'quotation_prefix' => 'QT',
                'quotation_number_format' => '{PREFIX}-{YEAR}-{NUMBER}',
                'quotation_number_padding' => 4,
                'status' => true,
            ]);

            $user = User::create([
                'company_id' => $company->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'status' => true,
                'email_verified_at' => now(),
            ]);

            // No authenticated user yet on this guest route, so the
            // permissions "team" context defaults to null — set it to the
            // brand-new company explicitly before assigning the role.
            app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);
            $user->syncRoles(['Admin']);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log('login', 'auth', $user, [], [], 'Registered new company and logged in');

        return redirect()->route('admin.dashboard');
    }
}
