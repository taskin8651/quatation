<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuotationTemplateRequest;
use App\Http\Requests\Admin\UpdateQuotationTemplateRequest;
use App\Models\QuotationTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuotationTemplateController extends Controller
{
    public function index(): View
    {
        $templates = QuotationTemplate::orderByDesc('is_default')->orderBy('name')->paginate(15);

        return view('admin.quotation-templates.index', compact('templates'));
    }

    public function create(): View
    {
        return view('admin.quotation-templates.create', ['template' => new QuotationTemplate]);
    }

    public function store(StoreQuotationTemplateRequest $request): RedirectResponse
    {
        $data = $this->prepare($request);

        $template = QuotationTemplate::create($data);
        $this->handleDefault($request, $template);

        return redirect()->route('admin.quotation-templates.index')->with('success', 'Template created successfully.');
    }

    public function edit(QuotationTemplate $quotationTemplate): View
    {
        return view('admin.quotation-templates.edit', ['template' => $quotationTemplate]);
    }

    public function update(UpdateQuotationTemplateRequest $request, QuotationTemplate $quotationTemplate): RedirectResponse
    {
        $data = $this->prepare($request);

        $quotationTemplate->update($data);
        $this->handleDefault($request, $quotationTemplate);

        return redirect()->route('admin.quotation-templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroy(QuotationTemplate $quotationTemplate): RedirectResponse
    {
        $quotationTemplate->delete();

        return redirect()->route('admin.quotation-templates.index')->with('success', 'Template deleted successfully.');
    }

    private function prepare(Request $request): array
    {
        return [
            'name' => $request->input('name'),
            'layout' => $request->input('layout'),
            'config' => [
                'primary_color' => $request->input('config.primary_color', '#4f46e5'),
                'font' => $request->input('config.font', 'Inter, sans-serif'),
                'show_bank_details' => $request->boolean('config.show_bank_details', true),
                'show_signature' => $request->boolean('config.show_signature', true),
                'show_notes' => $request->boolean('config.show_notes', true),
            ],
            'is_default' => $request->boolean('is_default'),
            'status' => $request->boolean('status', true),
        ];
    }

    private function handleDefault(Request $request, QuotationTemplate $template): void
    {
        if ($request->boolean('is_default')) {
            QuotationTemplate::where('id', '!=', $template->id)->update(['is_default' => false]);
        }
    }
}
