<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Products</h2>
            <a href="{{ route('admin.products.create') }}" class="admin-btn-primary">Add Product</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if (session('status'))
            <div class="admin-alert-success">{{ session('status') }}</div>
        @endif

        <div class="admin-table-wrap">
            <div class="adminlte-card-header">Products List</div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Seller</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Final</th>
                            <th>Stock</th>
                            <th>Images</th>
                            <th>Variants</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>
                                    <p class="font-semibold text-slate-800">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500">SKU: {{ $product->sku }}</p>
                                </td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->seller?->name ?? 'N/A' }}</td>
                                <td>${{ number_format((float) $product->price, 2) }}</td>
                                <td>
                                    @if ($product->has_discount)
                                        @if ($product->discount_type === 'percentage')
                                            {{ rtrim(rtrim(number_format((float) $product->discount_value, 2), '0'), '.') }}%
                                        @else
                                            ${{ number_format((float) $product->discount_value, 2) }}
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>${{ number_format((float) $product->final_price, 2) }}</td>
                                <td>{{ $product->total_stock }}</td>
                                <td>{{ $product->images->count() }}</td>
                                <td>{{ $product->variants->count() }}</td>
                                <td>
                                    <span class="px-2 py-1 rounded-full text-xs {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.products.show', $product) }}" class="admin-btn-dark !px-3 !py-1.5 !text-xs">View</a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="admin-btn-primary !px-3 !py-1.5 !text-xs">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-btn-danger !px-3 !py-1.5 !text-xs">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-slate-500 py-8">No products yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $products->links() }}</div>
        </div>
    </div>
</x-admin-layout>