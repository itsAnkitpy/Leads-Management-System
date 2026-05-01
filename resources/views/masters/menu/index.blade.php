@extends('layouts.main')

@section('title', 'Menu Management')

@section('content')
<div x-data="menusPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Menu Management</h1>
            <p class="text-sm text-secondary-600">Manage application menus and navigation items</p>
        </div>
        <x-ui.button variant="primary" @click="$dispatch('open-modal-addmenu')">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Menu
        </x-ui.button>
    </div>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-secondary-900">All Menus</h3>
        </x-slot>

        <div class="overflow-x-auto">
            <table id="menusTable" class="table">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Path</th>
                        <th>Actions</th>
                </tr>
            </thead>
                <tbody></tbody>
        </table>
    </div>
    </x-ui.card>

    @include('masters.menu.modals.add-menu')
    @include('masters.menu.modals.edit-menu')
</div>

@push('scripts')
<script>
function menusPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#menusTable').DataTable({
        processing: true,
        serverSide: true,
                ajax: "{{ route('menu.dataTable') }}",
        columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name' },
                    { data: 'master' },
                    { data: 'path' },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
    });
        }
    };
}

// Edit Menu Function
function editMenu(menuJson) {
    try {
        const menu = JSON.parse(menuJson);
        window.dispatchEvent(new CustomEvent('open-edit-menu', { detail: menu }));
    } catch (error) {
        console.error('Error parsing menu data:', error);
        Swal.fire('Error!', 'Failed to load menu data.', 'error');
    }
}
</script>
@endpush
@endsection
