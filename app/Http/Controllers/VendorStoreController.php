<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\View\View;

class VendorStoreController extends Controller
{
    public function index(): View
    {
        return view('store.stores.index', [
            'stores' => Store::query()
                ->with(['owner', 'images'])
                ->where('is_active', true)
                ->latest()
                ->paginate(12),
        ]);
    }

    public function show(Store $store): View
    {
        abort_unless($store->is_active, 404);

        $store->load([
            'owner',
            'images',
            'products' => fn ($query) => $query->where('is_active', true)->with(['images', 'category'])->latest(),
        ]);

        return view('store.stores.show', [
            'store' => $store,
            'categories' => $store->products->pluck('category')->filter()->unique('id')->values(),
            'selectedCategory' => null,
        ]);
    }
}