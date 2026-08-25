@extends('layouts.admin')

@section('title', 'Add Item')
@section('page-title', 'Add Product / Service')

@section('content')
    <x-form-header icon="box-seam" title="Add Product / Service" description="Add a product, service or package to the catalog." :back="route('admin.items.index')" color="warning" />

    <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data">
        @include('admin.items._form')
    </form>
@endsection
