<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Role: {{ $role->name }}</h2>
    </x-slot>

    <div class="max-w-4xl space-y-4">
        @if ($errors->any())
            <div class="admin-alert-error">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="adminlte-card p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" :value="__('Role Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $role->name)" required />
            </div>

            <div>
                <x-input-label :value="__('Assign Permissions')" />
                <div class="mt-2 grid sm:grid-cols-2 lg:grid-cols-3 gap-2">
                    @foreach ($permissions as $permission)
                        <label class="inline-flex items-center gap-2 text-sm p-2 rounded-md border border-slate-200">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="rounded border-gray-300" @checked(in_array($permission->id, old('permissions', $selectedPermissionIds), true))>
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="admin-btn-primary">Update Role</button>
                <a href="{{ route('admin.roles.index') }}" class="admin-btn-light">Back</a>
            </div>
        </form>
    </div>
</x-admin-layout>
