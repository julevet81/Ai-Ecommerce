<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Permission: {{ $permission->name }}</h2>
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

        <form method="POST" action="{{ route('admin.permissions.update', $permission) }}" class="adminlte-card p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <x-input-label for="name" :value="__('Permission Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $permission->name)" required />
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="admin-btn-primary">Update Permission</button>
                <a href="{{ route('admin.permissions.index') }}" class="admin-btn-light">Back</a>
            </div>
        </form>
    </div>
</x-admin-layout>
