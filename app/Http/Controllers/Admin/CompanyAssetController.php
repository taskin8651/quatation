<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Company;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CompanyAssetController
{
    public function company(Request $request, Company $company, string $asset): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user->isSuperAdmin() || $user->company_id === $company->id, 404);

        return $this->image($company->getAttribute($asset));
    }

    public function category(Category $category): StreamedResponse
    {
        abort_unless(auth()->user()->canAny(['category.view', 'category.edit']), 403);

        return $this->image($category->image);
    }

    public function item(Item $item): StreamedResponse
    {
        abort_unless(auth()->user()->canAny(['item.view', 'item.edit']), 403);

        return $this->image($item->image);
    }

    private function image(?string $path): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, headers: ['Cache-Control' => 'private, no-store']);
    }
}
