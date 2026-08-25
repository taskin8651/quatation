@extends('layouts.admin')

@section('title', 'Add Tax Rate')
@section('page-title', 'Add Tax Rate')

@section('content')
    <x-form-header icon="percent" title="Add Tax Rate" description="Define a new GST, CGST, SGST or IGST rate." :back="route('admin.tax-rates.index')" color="pink" />

    <form method="POST" action="{{ route('admin.tax-rates.store') }}">
        @include('admin.tax-rates._form')
    </form>
@endsection
