@extends('layouts.admin')

@section('title', 'Edit Expense Category')
@section('page-title', 'Edit Expense Category')

@section('content')
    <x-form-header icon="tags" :title="$expenseCategory->name" description="Update this expense category." :back="route('admin.expense-categories.index')" color="orange" />

    <form method="POST" action="{{ route('admin.expense-categories.update', $expenseCategory) }}">
        @include('admin.expense-categories._form')
    </form>
@endsection
