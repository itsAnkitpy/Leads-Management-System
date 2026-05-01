@extends('layouts.main')

@section('title', 'Users Management')

@section('content')
<div x-data="usersPage()">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Users Management</h1>
            <p class="text-sm text-secondary-600">Manage system users and their permissions</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <x-ui.button variant="primary" @click="$dispatch('open-modal-adduser')">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add User
            </x-ui.button>
    </div>
</div>

    <!-- Data Table Card -->
    <x-ui.card>
        <x-slot name="header">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-secondary-900">All Users</h3>
                <div class="flex items-center space-x-2">
                        <input
                        type="text"
                        x-model="search"
                        @input.debounce.500ms="loadUsers()"
                        placeholder="Search users..."
                        class="form-input text-sm"
                    />
                </div>
            </div>
        </x-slot>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table id="usersTable" class="table">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTables will populate this -->
                </tbody>
            </table>
        </div>
    </x-ui.card>

    <!-- Add User Modal -->
    @include('masters.user.modals.add-user')

    <!-- Edit User Modal -->
    @include('masters.user.modals.edit-user')

    <!-- User Menu Config Modal -->
    @include('masters.user.modals.user-menu-config')
</div>

@push('scripts')
<script>
function usersPage() {
    return {
        search: '',
        dataTable: null,

        init() {
            this.initDataTable();
        },

        initDataTable() {
            this.dataTable = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
                ajax: {
                    url: "{{ route('users.dataTable') }}",
                    data: (d) => {
                        d.search_value = this.search;
                        return d;
                    }
                },
        columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name', orderable: false },
                    { data: 'email', orderable: false },
                    { data: 'phone', orderable: false },
                    { data: 'role', orderable: false },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25,
                responsive: true
            });
        },

        loadUsers() {
            if (this.dataTable) {
                this.dataTable.ajax.reload();
        }
        },

        deleteUser(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/master/users/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        Swal.fire('Deleted!', 'User has been deleted.', 'success');
                        this.loadUsers();
                    })
                    .catch(error => {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
    });
                }
            });
        }
    };
}

function deleteUser(id) {
    Alpine.$data(document.querySelector('[x-data]')).deleteUser(id);
}

// Edit User - Populate modal with user data
function editUser(userJson) {
    try {
        const user = JSON.parse(userJson);

        // Dispatch event to open edit modal with user data
        window.dispatchEvent(new CustomEvent('open-modal-edituser', {
            detail: { user: user }
        }));
    } catch (error) {
        console.error('Error parsing user data:', error);
        Swal.fire('Error!', 'Failed to load user data.', 'error');
}
}

// Open User Config - User Menu Access
function openUserConfig(userConfigJson) {
    try {
        const userConfig = JSON.parse(userConfigJson);
        window.dispatchEvent(new CustomEvent('open-user-menu-config', { 
            detail: {
                id: userConfig.id,
                menuIds: userConfig.menuIds || []
            }
        }));
    } catch (error) {
        console.error('Error parsing user config:', error);
        Swal.fire('Error!', 'Failed to load user configuration', 'error');
    }
}
</script>
@endpush
@endsection
