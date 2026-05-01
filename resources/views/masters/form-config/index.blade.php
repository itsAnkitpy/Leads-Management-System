@extends('layouts.main')

@section('title', 'Form Configuration')

@section('content')
<div x-data="formConfigPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Form Configuration</h1>
            <p class="text-sm text-secondary-600">Manage form types for menus</p>
        </div>
        <x-ui.button variant="primary" @click="$dispatch('open-modal-addformconfig')">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Form Config
        </x-ui.button>
    </div>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-secondary-900">All Form Configurations</h3>
        </x-slot>

        <div class="overflow-x-auto">
            <table id="formConfigTable" class="table">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Menu Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </x-ui.card>

    @include('masters.form-config.modals.add-form-config')
    @include('masters.form-config.modals.edit-form-config')
</div>

@push('scripts')
<script>
function formConfigPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#formConfigTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('form.config.dataTable') }}",
                columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'menu', orderable: false },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
            });
        }
    };
}

// Edit Form Config - Populate modal with config data
function editFormConfig(configJson) {
    try {
        const config = JSON.parse(configJson);
        window.dispatchEvent(new CustomEvent('open-edit-formconfig', { detail: config }));
    } catch (error) {
        console.error('Error parsing config data:', error);
        Swal.fire('Error!', 'Failed to load form config data.', 'error');
    }
}
</script>
@endpush
@endsection
