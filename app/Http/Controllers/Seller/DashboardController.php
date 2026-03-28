<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $sellerId = auth()->id();

        return view('seller.dashboard', [
            'totalProducts' => Product::query()->where('seller_id', $sellerId)->count(),
            'activeProducts' => Product::query()->where('seller_id', $sellerId)->where('is_active', true)->count(),
            'products' => Product::query()->with(['category', 'images', 'variants'])->where('seller_id', $sellerId)->latest()->paginate(10),
        ]);
    }
}
