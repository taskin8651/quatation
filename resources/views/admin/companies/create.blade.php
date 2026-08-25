@extends('layouts.admin')

@section('title', 'Add Company')
@section('page-title', 'Add Company')

@section('content')
    <x-form-header icon="building" title="Add Company" description="Set up a new tenant company with its branding and bank details." :back="route('admin.companies.index')" />

    <form method="POST" action="{{ route('admin.companies.store') }}" enctype="multipart/form-data">
        @include('admin.companies._form')
    </form>
@endsection
