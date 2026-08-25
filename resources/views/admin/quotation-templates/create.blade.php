@extends('layouts.admin')

@section('title', 'Add Template')
@section('page-title', 'Add Quotation Template')

@section('content')
    <x-form-header icon="file-earmark-ruled" title="Add Quotation Template" description="Define branding and sections for a PDF template." :back="route('admin.quotation-templates.index')" color="violet" />

    <form method="POST" action="{{ route('admin.quotation-templates.store') }}">
        @include('admin.quotation-templates._form')
    </form>
@endsection
