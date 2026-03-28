<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Permissions</h2>
            <a href="{{ route('admin.permissions.create') }}" class="admin-btn-primary">Add Permission</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if (session('status'))
            <div class="admin-alert-success">{{ session('status') }}</div>
        @endif

        <div class="admin-table-wrap">
            <div class="adminlte-card-header">Permissions List</div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Permission</th>
                            <th>Guard</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($permissions as $permission)
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $permission->name }}</td>
                                <td>{{ $permission->guard_name }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.permissions.edit', $permission) }}" class="admin-btn-primary !px-3 !py-1.5 !text-xs">Edit</a>
                                        <form method="POST" action="{{ route('admin.permissions.destroy', $permission) }}" onsubmit="return confirm('Delete this permission?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-btn-danger !px-3 !py-1.5 !text-xs">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-slate-500 py-8">No permissions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $permissions->links() }}</div>
        </div>
    </div>
</x-admin-layout>
