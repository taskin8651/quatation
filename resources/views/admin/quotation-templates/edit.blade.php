@extends('layouts.admin')

@section('title', 'Edit Template')
@section('page-title', 'Edit Quotation Template')

@section('content')
    <x-form-header icon="file-earmark-ruled" :title="$template->name" description="Update branding, colors and visible sections." :back="route('admin.quotation-templates.index')" color="violet" />

    <form method="POST" action="{{ route('admin.quotation-templates.update', $template) }}">
        @include('admin.quotation-templates._form')
    </form>
@endsection
