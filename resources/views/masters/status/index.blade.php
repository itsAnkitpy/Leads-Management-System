@extends('layouts.main')

@section('title', 'Status Management')

@section('content')
<div x-data="statusPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Status Management</h1>
            <p class="text-sm text-secondary-600">Manage lead statuses and workflows</p>
        </div>
        <x-ui.button variant="primary" @click="$dispatch('open-modal-addstatus')">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Status
        </x-ui.button>
    </div>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-secondary-900">All Statuses</h3>
        </x-slot>

        <div class="overflow-x-auto">
            <table id="statusTable" class="table">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Name</th>
                        <th>Color</th>
                        <th>Actions</th>
                </tr>
            </thead>
                <tbody></tbody>
        </table>
    </div>
    </x-ui.card>

    @include('masters.status.modals.add-status')
    @include('masters.status.modals.edit-status')
    @include('masters.status.modals.status-workflow')
</div>

@push('scripts')
<script>
function statusPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#statusTable').DataTable({
        processing: true,
        serverSide: true,
                ajax: "{{ route('status.dataTable') }}",
        columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name', orderable: false },
                    { data: 'color', orderable: false },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
            });
        }
    };
}

// Edit Status - Populate modal with status data
function editStatus(statusJson) {
    try {
        const status = JSON.parse(statusJson);
        window.dispatchEvent(new CustomEvent('open-edit-status', { detail: status }));
    } catch (error) {
        console.error('Error parsing status data:', error);
        Swal.fire('Error!', 'Failed to load status data.', 'error');
    }
}

// Open Workflow Modal - Manage Status Mapping
function openWorkflowModal(statusJson) {
    try {
        const status = JSON.parse(statusJson);
        window.dispatchEvent(new CustomEvent('open-status-workflow', { detail: status }));
    } catch (error) {
        console.error('Error parsing status data:', error);
        Swal.fire('Error!', 'Failed to load status data.', 'error');
    }
}
</script>
@endpush
@endsection
