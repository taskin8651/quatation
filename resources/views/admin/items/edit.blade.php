@extends('layouts.admin')

@section('title', 'Edit Item')
@section('page-title', 'Edit Product / Service')

@section('content')
    <x-form-header icon="box-seam" :title="$item->name" description="Update pricing, tax and custom fields." :back="route('admin.items.index')" color="warning" />

    <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
        @include('admin.items._form')
    </form>
@endsection
