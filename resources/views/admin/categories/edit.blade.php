<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Category: {{ $category->name }}</h2>
    </x-slot>

    <div class="max-w-3xl space-y-4">
        @if ($errors->any())
            <div class="admin-alert-error">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="adminlte-card p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category->name)" required />
            </div>
            <div>
                <x-input-label for="description" :value="__('Description')" />
                <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description', $category->description) }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $category->is_active))>
                <span class="text-sm text-gray-700">Active</span>
            </label>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="admin-btn-primary">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="admin-btn-light">Back</a>
            </div>
        </form>
    </div>
</x-admin-layout>
