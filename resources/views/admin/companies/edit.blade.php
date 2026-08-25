@extends('layouts.admin')

@section('title', 'Edit Company')
@section('page-title', 'Edit Company')

@section('content')
    <x-form-header icon="building" :title="$company->name" description="Update branding, contact, GST and bank details." :back="auth()->user()->isSuperAdmin() ? route('admin.companies.index') : null" />

    <form method="POST" action="{{ route('admin.companies.update', $company) }}" enctype="multipart/form-data">
        @include('admin.companies._form')
    </form>
@endsection
