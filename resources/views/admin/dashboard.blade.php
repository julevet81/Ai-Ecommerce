<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div class="adminlte-small-box bg-[#17a2b8]">
                <p class="adminlte-small-box-title">Total Users</p>
                <p class="adminlte-small-box-value">{{ $totalUsers }}</p>
                <p class="adminlte-small-box-foot">Users in platform</p>
            </div>
            <div class="adminlte-small-box bg-[#28a745]">
                <p class="adminlte-small-box-title">Verified Users</p>
                <p class="adminlte-small-box-value">{{ $verifiedUsers }}</p>
                <p class="adminlte-small-box-foot">Email confirmed</p>
            </div>
            <div class="adminlte-small-box bg-[#ffc107] text-slate-900">
                <p class="adminlte-small-box-title">Admin Users</p>
                <p class="adminlte-small-box-value">{{ $adminUsers }}</p>
                <p class="adminlte-small-box-foot">Privileged accounts</p>
            </div>
            <div class="adminlte-small-box bg-[#dc3545]">
                <p class="adminlte-small-box-title">Categories</p>
                <p class="adminlte-small-box-value">{{ $totalCategories }}</p>
                <p class="adminlte-small-box-foot">Active catalog groups</p>
            </div>
            <div class="adminlte-small-box bg-[#6f42c1]">
                <p class="adminlte-small-box-title">Products</p>
                <p class="adminlte-small-box-value">{{ $totalProducts }}</p>
                <p class="adminlte-small-box-foot">Total listed products</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-[#007bff] text-white rounded-md text-sm">Add Category</a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-[#343a40] text-white rounded-md text-sm">Add Product</a>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-white border border-slate-300 rounded-md text-sm">Categories Table</a>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-white border border-slate-300 rounded-md text-sm">Products Table</a>
        </div>

        <div class="adminlte-card overflow-hidden">
            <div class="adminlte-card-header">Categories Table</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Products</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestCategories as $category)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $category->name }}</td>
                                <td class="px-4 py-3">{{ $category->products_count }}</td>
                                <td class="px-4 py-3">{{ $category->is_active ? 'Active' : 'Inactive' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.categories.show', $category) }}" class="px-3 py-2 bg-slate-700 text-white rounded-md text-xs">View</a>
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="px-3 py-2 bg-indigo-600 text-white rounded-md text-xs">Edit</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-2 bg-red-600 text-white rounded-md text-xs">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="adminlte-card overflow-hidden">
            <div class="adminlte-card-header">Products Table</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Seller</th>
                            <th class="px-4 py-3">Images</th>
                            <th class="px-4 py-3">Types</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestProducts as $product)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $product->name }}</td>
                                <td class="px-4 py-3">{{ $product->category->name }}</td>
                                <td class="px-4 py-3">{{ $product->seller?->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3">{{ $product->images->count() }}</td>
                                <td class="px-4 py-3">{{ $product->variants->count() }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.products.show', $product) }}" class="px-3 py-2 bg-slate-700 text-white rounded-md text-xs">View</a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="px-3 py-2 bg-indigo-600 text-white rounded-md text-xs">Edit</a>
                                        <a href="{{ route('admin.products.images.index', $product) }}" class="px-3 py-2 bg-emerald-600 text-white rounded-md text-xs">Images</a>
                                        <a href="{{ route('admin.products.variants.index', $product) }}" class="px-3 py-2 bg-amber-600 text-white rounded-md text-xs">Types</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-2 bg-red-600 text-white rounded-md text-xs">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No products yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
