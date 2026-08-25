@extends('layouts.admin')

@section('title', 'Add Follow-up')
@section('page-title', 'Add Follow-up')

@section('content')
    <x-form-header icon="telephone-outbound" title="Add Follow-up" description="Schedule a reminder to check in with a customer." :back="route('admin.follow-ups.index')" color="warning" />

    <form method="POST" action="{{ route('admin.follow-ups.store') }}">
        @include('admin.follow-ups._form')
    </form>
@endsection
