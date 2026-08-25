<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Services\ActivityLogger;
use App\Services\PdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PublicQuotationController extends Controller
{
    private const RESPONDABLE = ['draft', 'sent', 'viewed'];

    public function show(string $token): View
    {
        $quotation = $this->findOrFail($token);

        $now = now();
        $updates = ['last_viewed_at' => $now];
        if (! $quotation->first_viewed_at) {
            $updates['first_viewed_at'] = $now;
        }
        if (in_array($quotation->status, ['draft', 'sent'], true)) {
            $updates['status'] = 'viewed';
        }
        $quotation->update($updates);

        $quotation->load(['company', 'customer', 'template', 'items.taxRate', 'items.options', 'terms']);

        return view('public.quotation', compact('quotation'));
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $quotation = $this->findOrFail($token);

        abort_unless(in_array($quotation->status, self::RESPONDABLE, true), 403, 'This quotation has already been responded to.');

        $quotation->update([
            'status' => 'accepted',
            'accepted_at' => now(),
            'response_ip' => $request->ip(),
            'response_user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        ActivityLogger::log('accepted', 'quotations', $quotation, description: "Quotation {$quotation->quotation_number} accepted by customer");

        return redirect()->route('public.quotations.show', $token)->with('public_status', 'accepted');
    }

    public function reject(Request $request, string $token): RedirectResponse
    {
        $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);

        $quotation = $this->findOrFail($token);

        abort_unless(in_array($quotation->status, self::RESPONDABLE, true), 403, 'This quotation has already been responded to.');

        $quotation->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejection_reason' => $request->input('rejection_reason'),
            'response_ip' => $request->ip(),
            'response_user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        ActivityLogger::log('rejected', 'quotations', $quotation, description: "Quotation {$quotation->quotation_number} rejected by customer");

        return redirect()->route('public.quotations.show', $token)->with('public_status', 'rejected');
    }

    public function pdf(string $token, PdfService $pdfService): Response
    {
        $quotation = $this->findOrFail($token);

        return $pdfService->quotation($quotation)->download($quotation->quotation_number.'.pdf');
    }

    private function findOrFail(string $token): Quotation
    {
        return Quotation::withoutGlobalScopes()->where('secure_token', $token)->firstOrFail();
    }
}
