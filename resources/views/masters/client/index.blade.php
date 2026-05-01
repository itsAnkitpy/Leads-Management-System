@extends('layouts.main')

@section('title', 'Clients Management')

@section('content')
<div x-data="clientsPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Clients Management</h1>
            <p class="text-sm text-secondary-600">Manage tenant clients and their configurations</p>
        </div>
        <x-ui.button variant="primary" @click="$dispatch('open-modal-addclient')">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Client
        </x-ui.button>
    </div>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-secondary-900">All Clients</h3>
        </x-slot>

        <div class="overflow-x-auto">
            <table id="clientsTable" class="table">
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
                <tbody></tbody>
        </table>
        </div>
    </x-ui.card>

    @include('masters.client.modals.add-client')
    @include('masters.client.modals.edit-client')
    @include('masters.client.modals.client-form-config')
    @include('masters.user.modals.user-menu-config')
</div>

@push('scripts')
<script>
function clientsPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#clientsTable').DataTable({
        processing: true,
        serverSide: true,
                ajax: "{{ route('clients.data') }}",
        columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'phone' },
                    { data: 'role' },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
            });
        }
    };
}

// Edit Client Function
function editClient(clientJson) {
    try {
        const client = JSON.parse(clientJson);
        window.dispatchEvent(new CustomEvent('open-edit-client', { detail: client }));
    } catch (error) {
        console.error('Error parsing client data:', error);
        Swal.fire('Error!', 'Failed to load client data.', 'error');
    }
}

// Open Client Config (User Menu Access)
function openClientConfig(userConfigJson) {
    try {
        const userConfig = JSON.parse(userConfigJson);
        // Open modal - user name will be fetched by the modal if needed
        window.dispatchEvent(new CustomEvent('open-user-menu-config', { 
            detail: {
                id: userConfig.id,
                name: 'User ' + userConfig.id, // Temporary name, can be improved later
                menuIds: userConfig.menuIds || []
            }
        }));
    } catch (error) {
        console.error('Error parsing user config:', error);
        Swal.fire('Error!', 'Failed to load user configuration', 'error');
        }
}

// Client Config (Form Configuration)
function clientConfig(clientId) {
    try {
        window.dispatchEvent(new CustomEvent('open-client-form-config', { 
            detail: { clientId: clientId }
        }));
    } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Failed to open form configuration', 'error');
            }
}
</script>
@endpush
@endsection
