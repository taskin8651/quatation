<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

class CompanyMailer
{
    /**
     * Read the company's configured SMTP settings, if any, with the stored
     * password decrypted. Returns null when no host has been configured
     * (falls back to the global company_id=null row, then null).
     */
    public static function resolveSettings(?Company $company): ?array
    {
        $settings = Setting::get('smtp', null, $company?->id);

        if (empty($settings['host'])) {
            return null;
        }

        if (! empty($settings['password'])) {
            try {
                $settings['password'] = Crypt::decryptString($settings['password']);
            } catch (\Exception) {
                $settings['password'] = null;
            }
        }

        return $settings;
    }

    /**
     * Build a runtime "company_smtp" mailer from the company's settings and
     * return its name, or fall back to the system default mailer when the
     * company (and the global fallback) have no SMTP configured.
     */
    public static function mailerFor(?Company $company): string
    {
        $settings = self::resolveSettings($company);

        if (! $settings) {
            return config('mail.default');
        }

        config(['mail.mailers.company_smtp' => [
            'transport' => 'smtp',
            'scheme' => ($settings['encryption'] ?? null) === 'ssl' ? 'smtps' : null,
            'host' => $settings['host'],
            'port' => $settings['port'] ?? 587,
            'username' => $settings['username'] ?? null,
            'password' => $settings['password'] ?? null,
        ]]);

        app('mail.manager')->forgetMailers();

        return 'company_smtp';
    }
}
