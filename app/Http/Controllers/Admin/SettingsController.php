<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $companyId = $request->user()->company_id;

        $general = Setting::get('general', ['timezone' => 'Asia/Kolkata', 'date_format' => 'd M Y'], $companyId);
        $quotation = Setting::get('quotation', ['default_validity_days' => 15], $companyId);

        return view('admin.settings.edit', compact('general', 'quotation'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'general.timezone' => ['required', 'string', 'max:100'],
            'general.date_format' => ['required', 'string', 'max:30'],
            'quotation.default_validity_days' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $companyId = $request->user()->company_id;

        Setting::set('general', $data['general'], $companyId);
        Setting::set('quotation', $data['quotation'], $companyId);

        return back()->with('success', 'Settings updated successfully.');
    }
}
