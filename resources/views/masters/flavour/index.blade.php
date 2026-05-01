@extends('layouts.main')

@section('title', 'Flavours Management')

@section('content')
<div x-data="flavoursPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Flavours Management</h1>
            <p class="text-sm text-secondary-600">Manage product flavours and variants</p>
        </div>
        <x-ui.button variant="primary" @click="$dispatch('open-modal-addflavour')">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Flavour
        </x-ui.button>
    </div>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-secondary-900">All Flavours</h3>
        </x-slot>

        <div class="overflow-x-auto">
            <table id="flavoursTable" class="table">
            <thead>
                <tr>
                        <th>Sr No</th>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Actions</th>
                </tr>
            </thead>
                <tbody></tbody>
        </table>
    </div>
    </x-ui.card>

    @include('masters.flavour.modals.add-flavour')
    @include('masters.flavour.modals.edit-flavour')
</div>

@push('scripts')
<script>
// Global reference to DataTable for easy access
let flavoursDataTable = null;

function flavoursPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#flavoursTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('flavour.dataTable') }}",
                columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name' },
                    { data: 'code' },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
            });
            
            // Store globally for easy access
            flavoursDataTable = this.dataTable;
        }
    };
}

// Edit Flavour - Populate modal with flavour data
function editFlavour(flavourJson) {
    try {
        const flavour = JSON.parse(flavourJson);
        window.dispatchEvent(new CustomEvent('open-edit-flavour', { detail: flavour }));
    } catch (error) {
        console.error('Error parsing flavour data:', error);
        Swal.fire('Error!', 'Failed to load flavour data.', 'error');
    }
}

// Helper function to reload DataTable
function reloadFlavoursTable() {
    if (flavoursDataTable) {
        flavoursDataTable.ajax.reload(null, false); // false = don't reset pagination
    } else {
        // Fallback: try to get from Alpine component
        const flavoursPage = Alpine.$data(document.querySelector('[x-data*="flavoursPage"]'));
        if (flavoursPage && flavoursPage.dataTable) {
            flavoursPage.dataTable.ajax.reload(null, false);
        }
    }
}
</script>
@endpush
@endsection
