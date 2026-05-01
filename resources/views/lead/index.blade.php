@extends('layouts.main')

@section('title', 'Lead')

@section('content')
<div x-data="leadsPage()">
    <!-- Status Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
        @foreach($statusList as $status)
            <button 
                @click="changeTabStatus('{{$status->id}}')"
                class="p-4 rounded-lg shadow-sm border-0 text-left transition-all hover:shadow-md cursor-pointer"
                style="background-color: {{$status->color}};"
            >
                <div class="flex items-center justify-between">
                    <span class="font-medium text-black">{{$status->name}}</span>
                    <span class="text-2xl font-semibold text-black">{{ $status->leads_count }}</span>
                </div>
            </button>
        @endforeach
    </div>

    <x-ui.card>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <h4 class="text-xl font-bold text-secondary-900 mb-4 sm:mb-0">Lead List</h4>
            <x-ui.button variant="primary" @click="$dispatch('open-modal-addlead')">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Lead
            </x-ui.button>
        </div>

        <!-- Filters -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div>
                <label for="dateRange" class="block text-sm font-medium text-secondary-700 mb-2">Date Range</label>
                <input 
                    type="text" 
                    id="dateRange" 
                    name="date_range" 
                    placeholder="Pick date range" 
                    class="form-input w-full"
                    readonly
                />
            </div>
            <div>
                <label for="searchStatus" class="block text-sm font-medium text-secondary-700 mb-2">Status</label>
                <select id="searchStatus" class="form-input w-full">
                    <option value="" selected>Choose status</option>
                    @foreach($statusList as $status)
                        <option value="{{$status->id}}">{{$status->name}}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="searchLeadSource" class="block text-sm font-medium text-secondary-700 mb-2">Lead Source</label>
                <select id="searchLeadSource" class="form-input w-full">
                    <option value="" selected>Choose source</option>
                    @foreach($leadSources as $source)
                        <option value="{{$source}}">{{$source}}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button id="resetFiltersBtn" class="w-full px-4 py-2 border border-secondary-300 rounded-lg text-secondary-700 hover:bg-secondary-50 transition-colors">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Reset
                </button>
            </div>
        </div>

        <!-- DataTable -->
        <div class="overflow-x-auto">
            <table id="leadTable" class="min-w-full divide-y divide-secondary-200">
                <thead class="bg-secondary-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">Sr No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">Lead Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-secondary-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-secondary-200">
                    <!-- DataTables will populate this -->
                </tbody>
            </table>
        </div>
    </x-ui.card>

    <!-- Modals -->
    @include('lead.modals.add-lead')
    @include('lead.modals.edit-lead')
    @include('lead.modals.view-lead')
</div>

@push('styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endpush

@push('scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
let leadDataTable;

function leadsPage() {
    return {
        isLoading: false,
        clientSwitchListener: null,
        
        async init() {
            // Ensure a client is selected before loading data (for admin users)
            await this.ensureClientSelected();
            
            // Wait for jQuery and DataTables to be available
            const initDataTable = () => {
                if (typeof $ !== 'undefined' && typeof $.fn.DataTable !== 'undefined') {
                    this.initializeDataTables();
                    this.initializeDateRangePicker();
                    this.initializeFilters();
                    this.setupClientSwitchListener();
                } else {
                    // Retry after a short delay
                    setTimeout(initDataTable, 100);
                }
            };
            initDataTable();
        },
        
        /**
         * Setup listener for client-switched event
         * This is triggered when user switches client in navbar
         */
        setupClientSwitchListener() {
            this.clientSwitchListener = (event) => {
                console.log('🔄 Client switched detected, reloading leads...', event.detail);
                this.handleClientSwitch(event.detail);
            };
            
            window.addEventListener('client-switched', this.clientSwitchListener);
            
            // Cleanup on component destroy
            this.$el.addEventListener('alpine:destroy', () => {
                if (this.clientSwitchListener) {
                    window.removeEventListener('client-switched', this.clientSwitchListener);
                }
            });
        },
        
        /**
         * Handle client switch - reload all data
         */
        async handleClientSwitch(detail) {
            if (this.isLoading) return;
            
            try {
                this.isLoading = true;
                
                // Destroy existing DataTable instance
                if (leadDataTable) {
                    leadDataTable.destroy();
                    leadDataTable = null;
                }
                
                // Clear the table body
                $('#leadTable tbody').empty();
                
                // Show loading state
                $('#leadTable tbody').html('<tr><td colspan="7" class="text-center py-8"><div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></div><p class="mt-2 text-secondary-600">Loading leads...</p></td></tr>');
                
                // Wait a moment for session to be fully updated
                await new Promise(resolve => setTimeout(resolve, 300));
                
                // Reinitialize DataTable with fresh data
                this.initializeDataTables();
                
                // Reload the page to refresh status cards
                // This is necessary because status cards are server-rendered
                setTimeout(() => {
                    window.location.reload();
                }, 500);
                
            } catch (error) {
                console.error('Error handling client switch:', error);
                window.dispatchEvent(new CustomEvent('show-notification', {
                    detail: { message: 'Error reloading data', type: 'error' }
                }));
            } finally {
                this.isLoading = false;
            }
        },
        
        async ensureClientSelected() {
            const select = document.querySelector('select[x-model="selectedClient"]');
            if (select) {
                const selectedValue = select.value;
                // If no client is selected (empty or "Choose Client"), select the first available
                if (!selectedValue || selectedValue === '') {
                    const firstOption = select.querySelector('option:not([disabled])');
                    if (firstOption && firstOption.value) {
                        // Set the value and trigger change
                        select.value = firstOption.value;
                        const alpineData = Alpine.$data(select);
                        if (alpineData) {
                            alpineData.selectedClient = firstOption.value;
                            await alpineData.handleClientChange(firstOption.value);
                            // Wait for session to be set
                            await new Promise(resolve => setTimeout(resolve, 500));
                        }
                    }
                }
            }
        },

        initializeDataTables() {
            if (leadDataTable) {
                leadDataTable.destroy();
            }
            leadDataTable = $('#leadTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("lead.dataTable") }}',
                    type: 'GET',
                    data: function (d) {
                        d.dateRange = $('#dateRange').val();
                        d.searchStatus = $('#searchStatus').val();
                        d.searchLeadSource = $('#searchLeadSource').val();
                    }
                },
                columns: [
                    { data: 'sr', name: 'sr', orderable: false, searchable: false },
                    { data: 'leadNumber', name: 'leadNumber', orderable: false },
                    { data: 'name', name: 'name', orderable: false },
                    { data: 'email', name: 'email', orderable: false },
                    { data: 'contact', name: 'contact', orderable: false },
                    { data: 'status', name: 'status', orderable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                responsive: true,
                lengthMenu: [5, 10, 25, 50],
                pageLength: 10,
                language: {
                    processing: '<div class="flex justify-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></div></div>',
                    emptyTable: 'No leads found',
                    zeroRecords: 'No matching leads found'
                }
            });
        },

        initializeDateRangePicker() {
            let start = moment().subtract(29, "days");
            let end = moment();
            
            function cb(start, end) {
                $('#dateRange').val(start.format('DD/MM/YYYY') + ' - ' + end.format('DD/MM/YYYY'));
            }
            
            $('#dateRange').daterangepicker({
                startDate: start,
                endDate: end,
                locale: { format: 'DD/MM/YYYY' },
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(30, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);
            
            cb(start, end);
        },

        initializeFilters() {
            $('#dateRange, #searchStatus, #searchLeadSource').on('change', function () {
                if (leadDataTable) {
                    leadDataTable.draw();
                }
            });

            $('#resetFiltersBtn').on('click', () => {
                $('#searchStatus').val('').trigger('change');
                $('#searchLeadSource').val('').trigger('change');
                
                let start = moment().subtract(29, "days");
                let end = moment();
                const daterange = $('#dateRange').data('daterangepicker');
                if (daterange) {
                    daterange.setStartDate(start);
                    daterange.setEndDate(end);
                }
                $('#dateRange').val(start.format('DD/MM/YYYY') + ' - ' + end.format('DD/MM/YYYY'));
                
                if (leadDataTable) {
                    leadDataTable.draw();
                }
            });
        },
        
        reloadTable() {
            if (leadDataTable) {
                leadDataTable.draw();
            }
        }
    };
}

function changeTabStatus(statusId) {
    const dropdown = document.getElementById('searchStatus');
    if (dropdown) {
        dropdown.value = statusId;
        if (typeof $ !== 'undefined') {
            $(dropdown).trigger('change');
        } else {
            dropdown.dispatchEvent(new Event('change'));
        }
    }
}

// Reload table after successful lead creation/update
document.addEventListener('DOMContentLoaded', function() {
    // Listen for page reload after form submission (standard form submission)
    // The table will automatically reload when the page loads
    
    // Also listen for custom events in case of AJAX submission
    window.addEventListener('lead-created', function() {
        if (leadDataTable) {
            leadDataTable.draw();
        } else {
            const pageData = Alpine.$data(document.querySelector('[x-data*="leadsPage"]'));
            if (pageData && pageData.reloadTable) {
                pageData.reloadTable();
            }
        }
    });
    
    window.addEventListener('lead-updated', function() {
        if (leadDataTable) {
            leadDataTable.draw();
        } else {
            const pageData = Alpine.$data(document.querySelector('[x-data*="leadsPage"]'));
            if (pageData && pageData.reloadTable) {
                pageData.reloadTable();
            }
        }
    });
});

function confirmStatusChange(selectElement, leadId) {
    const originalStatusId = $(selectElement).data('original-status');
    const newStatusId = selectElement.value;
    const newStatusName = selectElement.options[selectElement.selectedIndex].text;

    Swal.fire({
        title: 'Confirm Status Change',
        text: `Are you sure you want to change the status to ${newStatusName}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, change it!'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/operation/lead/update-status/${leadId}`;

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);

            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = newStatusId;
            form.appendChild(statusInput);

            document.body.appendChild(form);
            form.submit();
        } else {
            $(selectElement).val(originalStatusId);
        }
    });
}

function editLead(leadJson) {
    let lead = JSON.parse(leadJson);
    window.dispatchEvent(new CustomEvent('open-edit-lead', { detail: lead }));
}

function viewLead(leadJson) {
    let lead = JSON.parse(leadJson);
    window.dispatchEvent(new CustomEvent('open-view-lead', { detail: lead }));
}
</script>
@endpush
@endsection
