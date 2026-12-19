<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class GuestContactController extends Controller
{
    public function __invoke(Request $request): Response
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $search = $request->validate(['search' => 'nullable|string|max:254'])['search'] ?? '';
        $contacts = DB::table('guest_quotation_contacts')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderByDesc('id')->paginate(25)->withQueryString();

        return response()->view('admin.guest-contacts', compact('contacts', 'search'))
            ->header('Cache-Control', 'private, no-store');
    }
}
