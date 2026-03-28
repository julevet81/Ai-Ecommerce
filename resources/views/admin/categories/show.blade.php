<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Category Details: {{ $category->name }}</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="adminlte-card p-6">
            <div class="grid md:grid-cols-2 gap-3 text-sm">
                <p><span class="font-semibold">Name:</span> {{ $category->name }}</p>
                <p><span class="font-semibold">Slug:</span> {{ $category->slug }}</p>
                <p><span class="font-semibold">Status:</span> {{ $category->is_active ? 'Active' : 'Inactive' }}</p>
                <p><span class="font-semibold">Description:</span> {{ $category->description ?: 'N/A' }}</p>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('admin.categories.edit', $category) }}" class="admin-btn-primary">Edit Category</a>
                <a href="{{ route('admin.categories.index') }}" class="admin-btn-light">Back</a>
            </div>
        </div>

        <div class="admin-table-wrap">
            <div class="adminlte-card-header">Products in this Category</div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Images</th>
                            <th>Types</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($category->products as $product)
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $product->name }}</td>
                                <td>${{ number_format((float) $product->price, 2) }}</td>
                                <td>{{ $product->images->count() }}</td>
                                <td>{{ $product->variants->count() }}</td>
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
                            <tr><td colspan="5" class="text-center text-slate-500 py-8">No products in this category.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
