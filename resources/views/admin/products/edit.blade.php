<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product: {{ $product->name }}</h2>
    </x-slot>

    <div class="max-w-5xl space-y-4">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            @include('admin.products._form')
        </form>
    </div>
</x-admin-layout>


