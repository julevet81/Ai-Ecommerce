<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Roles</h2>
            <a href="{{ route('admin.roles.create') }}" class="admin-btn-primary">Add Role</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if (session('status'))
            <div class="admin-alert-success">{{ session('status') }}</div>
        @endif

        <div class="admin-table-wrap">
            <div class="adminlte-card-header">Roles List</div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Permissions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $role->name }}</td>
                                <td>{{ $role->permissions->pluck('name')->join(', ') ?: 'None' }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="admin-btn-primary !px-3 !py-1.5 !text-xs">Edit</a>
                                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-btn-danger !px-3 !py-1.5 !text-xs">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-slate-500 py-8">No roles found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $roles->links() }}</div>
        </div>
    </div>
</x-admin-layout>
