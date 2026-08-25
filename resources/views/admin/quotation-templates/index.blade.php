@extends('layouts.admin')

@section('title', 'Quotation Templates')
@section('page-title', 'Quotation Templates')

@section('content')
    <x-page-header icon="file-earmark-ruled" title="Quotation Templates" description="Control branding, colors and visible sections on your quotation PDFs." :count="$templates->total()" color="violet">
        <x-slot:actions>
            @can('quotationtemplate.create')
                <a href="{{ route('admin.quotation-templates.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Template</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    @if ($templates->isEmpty())
        <div class="card"><div class="card-body p-0">
            <x-empty-state icon="file-earmark-ruled" title="No templates yet" description="Create a quotation template to control branding, colors and visible sections on your PDFs."
                actionLabel="Add Template" :actionUrl="route('admin.quotation-templates.create')" />
        </div></div>
    @else
        <div class="row g-3">
            @foreach ($templates as $template)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold mb-0">{{ $template->name }}</h6>
                                @if ($template->is_default)
                                    <span class="badge text-bg-primary">Default</span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="rounded-circle d-inline-block" style="width:18px;height:18px;background:{{ $template->config['primary_color'] ?? '#4f46e5' }};"></span>
                                <span class="text-secondary small text-capitalize">{{ $template->layout }} layout</span>
                            </div>
                            <x-status-badge :status="$template->status ? 'active' : 'inactive'" />
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 d-flex gap-2">
                            @can('quotationtemplate.edit')
                                <a href="{{ route('admin.quotation-templates.edit', $template) }}" class="btn btn-sm btn-light border flex-fill">Edit</a>
                            @endcan
                            @can('quotationtemplate.delete')
                                <form action="{{ route('admin.quotation-templates.destroy', $template) }}" method="POST" data-confirm="Delete this template?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if ($templates->hasPages())
            <div class="mt-3">{{ $templates->links() }}</div>
        @endif
    @endif
@endsection
