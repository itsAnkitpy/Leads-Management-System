@extends('layouts.main')

@section('title', 'Roles Management')

@section('content')
<div x-data="rolesPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Roles Management</h1>
            <p class="text-sm text-secondary-600">Manage user roles and permissions</p>
        </div>
        <x-ui.button variant="primary" @click="$dispatch('open-modal-addrole')">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Role
        </x-ui.button>
    </div>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-secondary-900">All Roles</h3>
        </x-slot>

        <div class="overflow-x-auto">
            <table id="rolesTable" class="table">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Name</th>
                        <th>Actions</th>
                </tr>
            </thead>
                <tbody></tbody>
        </table>
    </div>
    </x-ui.card>

    @include('masters.role.modals.add-role')
    @include('masters.role.modals.edit-role')
</div>

@push('scripts')
<script>
function rolesPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
                ajax: "{{ route('roles.data') }}",
        columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name', orderable: false },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
            });
                }
    };
}

// Edit Role - Populate modal with role data
function editRole(roleJson) {
    try {
        const role = JSON.parse(roleJson);
        window.dispatchEvent(new CustomEvent('open-edit-role', { detail: role }));
    } catch (error) {
        console.error('Error parsing role data:', error);
        Swal.fire('Error!', 'Failed to load role data.', 'error');
    }
}
</script>
@endpush
@endsection
