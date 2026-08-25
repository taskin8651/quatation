@extends('layouts.admin')

@section('title', 'Edit Tax Rate')
@section('page-title', 'Edit Tax Rate')

@section('content')
    <x-form-header icon="percent" :title="$taxRate->name" description="Update the rate and type." :back="route('admin.tax-rates.index')" color="pink" />

    <form method="POST" action="{{ route('admin.tax-rates.update', $taxRate) }}">
        @include('admin.tax-rates._form')
    </form>
@endsection
