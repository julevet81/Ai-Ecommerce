<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'verifiedUsers' => User::query()->whereNotNull('email_verified_at')->count(),
            'adminUsers' => User::role('admin')->count(),
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'latestCategories' => Category::query()->withCount('products')->latest()->take(6)->get(),
            'latestProducts' => Product::query()->with(['category', 'seller', 'images', 'variants'])->latest()->take(6)->get(),
        ]);
    }
}
