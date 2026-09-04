@extends('layouts.admin')

@section('title', 'Edit Expense')
@section('page-title', 'Edit Expense')

@section('content')
    <x-form-header icon="wallet2" :title="$expense->paid_to" description="Update this expense entry." :back="route('admin.expenses.index')" color="danger" />

    <form method="POST" action="{{ route('admin.expenses.update', $expense) }}">
        @include('admin.expenses._form')
    </form>
@endsection
