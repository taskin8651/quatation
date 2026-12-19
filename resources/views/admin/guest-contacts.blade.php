@extends('layouts.admin')

@section('title', 'Guest Contacts')
@section('page-title', 'Guest Contacts')

@section('content')
    <x-page-header icon="person-lines-fill" title="Guest Contacts" description="People who downloaded a quotation without an account." :count="$contacts->total()" color="info" />
    <form method="get" class="list-toolbar d-flex flex-wrap gap-2 mb-4">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control" name="search" value="{{ $search }}" maxlength="254" placeholder="Name, phone or email" aria-label="Search guest contacts">
        </div>
        <button class="btn btn-light border">Search</button>
        @if ($search !== '')
            <a href="{{ route('admin.guest-contacts.index') }}" class="btn btn-link">Clear</a>
        @endif
    </form>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead><tr><th class="ps-4">Name</th><th>Phone</th><th>Email</th></tr></thead>
                <tbody>
                    @forelse ($contacts as $contact)
                        <tr>
                            <td class="ps-4">{{ $contact->name }}</td>
                            <td><a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a></td>
                            <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-4">No guest contacts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($contacts->hasPages())
            <div class="card-footer">{{ $contacts->links() }}</div>
        @endif
    </div>
@endsection
