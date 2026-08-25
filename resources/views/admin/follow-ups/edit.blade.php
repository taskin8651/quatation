@extends('layouts.admin')

@section('title', 'Edit Follow-up')
@section('page-title', 'Edit Follow-up')

@section('content')
    <x-form-header icon="telephone-outbound" title="Edit Follow-up" description="Update the date, assignee or status." :back="route('admin.follow-ups.index')" color="warning" />

    <form method="POST" action="{{ route('admin.follow-ups.update', $followUp) }}">
        @include('admin.follow-ups._form')
    </form>
@endsection
