<x-ui.modal name="addlead" title="Add New Lead" size="xl">
    <form 
        id="addLeadForm" 
        action="{{ route('lead.create') }}" 
        method="POST" 
        enctype="multipart/form-data"
        novalidate
        onsubmit="handleLeadFormSubmit(event)"
    >
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Left Column -->
            <div class="space-y-4">
                <x-ui.input
                    name="name"
                    label="Name"
                    placeholder="Enter lead name"
                    required
                />

                <x-ui.input
                    name="contact"
                    label="Contact"
                    placeholder="Enter contact number"
                    required
                />

                <x-ui.input
                    type="email"
                    name="email"
                    label="Email"
                    placeholder="Enter email address"
                    required
                />

                <x-ui.select
                    name="status"
                    label="Status"
                    placeholder="Choose status"
                    :options="collect($statusList ?? [])->pluck('name', 'id')->toArray()"
                    required
                />
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <x-ui.input
                    name="designation"
                    label="SPOC Designation"
                    placeholder="Enter designation"
                />

                <x-ui.input
                    name="company_name"
                    label="Company Name"
                    placeholder="Enter company name"
                />

                <x-ui.input
                    type="email"
                    name="company_email"
                    label="Company Email"
                    placeholder="Enter company email"
                />

                <x-ui.textarea
                    name="company_address"
                    label="Company Address"
                    placeholder="Enter company address"
                    rows="3"
                />
            </div>
        </div>

        <!-- Lead Source -->
        <div class="mt-4">
            <label for="lead_source" class="block text-sm font-medium text-secondary-700 mb-2">
                Lead Source
                <span class="text-xs text-secondary-500 ml-2">(Type to add new or select existing)</span>
            </label>
            <select name="lead_source" id="lead_source" class="form-input w-full" style="width: 100%;">
                <option value=""></option>
                @foreach($leadSources ?? [] as $source)
                    <option value="{{ $source }}">{{ $source }}</option>
                @endforeach
            </select>
            <p class="text-xs text-secondary-500 mt-1">💡 Tip: Start typing to create a new source or select from existing ones</p>
        </div>

        @if(session('client_config') && in_array('lead_flavour_form', session('client_config')))
        <!-- Flavour Section -->
        <div class="mt-6 pt-6 border-t border-secondary-200">
            <h5 class="text-lg font-semibold text-secondary-900 mb-4">Flavour Information</h5>
            
            <!-- Flavour Selection Dropdown with Search -->
            <div class="mb-4">
                <label for="leadFlavour" class="block text-sm font-medium text-secondary-700 mb-2">
                    Select Flavours
                    <span class="text-xs text-secondary-500 ml-2">(Search and select multiple)</span>
                </label>
                <select id="leadFlavour" class="form-input w-full" name="flavour_ids[]" multiple="multiple" style="width: 100%;">
                    @foreach($flavourList ?? [] as $flavour)
                        <option value="{{$flavour->id}}">{{$flavour->name}}</option>
                    @endforeach
                </select>
                <p class="text-xs text-secondary-500 mt-1">💡 Tip: Type to search through flavours and select multiple</p>
            </div>
            
            <div class="mb-4">
                <label for="otherFlavours" class="block text-sm font-medium text-secondary-700 mb-2">Other Flavours</label>
                <textarea 
                    class="form-input w-full" 
                    id="otherFlavours" 
                    name="other_flavours" 
                    rows="2" 
                    placeholder="Enter any other flavours not listed above, separated by commas"
                ></textarea>
            </div>
        </div>
        @endif

        <!-- Additional Information -->
        <div class="mt-6 pt-6 border-t border-secondary-200">
            <h5 class="text-lg font-semibold text-secondary-900 mb-4">Additional Information</h5>
            
            <div class="mb-4">
                <label for="addLeadNotes" class="block text-sm font-medium text-secondary-700 mb-2">Add Note</label>
                <textarea 
                    class="form-input w-full" 
                    id="addLeadNotes" 
                    name="notes" 
                    rows="3" 
                    placeholder="Add any additional notes here"
                ></textarea>
            </div>
            
            <div class="mb-4">
                <label for="addLeadDocument" class="block text-sm font-medium text-secondary-700 mb-2">Upload Document</label>
                <input 
                    type="file"
                    id="addLeadDocument"
                    name="document"
                    class="form-input w-full"
                    accept=".pdf,.jpg,.jpeg,.png"
                />
                <p class="text-xs text-secondary-500 mt-1">Supported formats: PDF, JPG, JPEG, PNG (Max: 5MB)</p>
            </div>
        </div>

        <!-- Modal Actions -->
        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
            <x-ui.button 
                type="button" 
                variant="outline" 
                @click="$dispatch('close-modal-addlead')"
            >
                Cancel
            </x-ui.button>
            <x-ui.button 
                type="submit" 
                variant="primary"
            >
                Save
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--single {
    height: 42px;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 40px;
    padding-left: 0.75rem;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px;
}
.select2-dropdown {
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
}
.flavour-dropdown-container .select2-container {
    display: none;
}
.flavour-dropdown-container.show-dropdown .select2-container {
    display: block;
}
.flavour-dropdown-btn {
    background: white;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    padding: 8px 12px;
    color: #6b7280;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.2s ease;
}
.flavour-dropdown-btn:hover {
    border-color: #3b82f6;
    color: #3b82f6;
}
.flavour-dropdown-btn.active .dropdown-arrow {
    transform: rotate(180deg);
}

/* Modern Select2 Styling for Lead Source */
.select2-container--default .select2-selection--single {
    height: 42px !important;
    border: 1px solid #d1d5db !important;
    border-radius: 0.375rem !important;
    padding: 0.5rem !important;
    transition: all 0.2s !important;
}

.select2-container--default .select2-selection--single:hover {
    border-color: #9ca3af !important;
}

.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    outline: none !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 26px !important;
    padding-left: 8px !important;
    color: #1f2937 !important;
}

.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #9ca3af !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
    right: 8px !important;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #3b82f6 !important;
}

.select2-container--default .select2-results__option[aria-selected=true] {
    background-color: #dbeafe !important;
    color: #1e40af !important;
}

.select2-dropdown {
    border: 1px solid #d1d5db !important;
    border-radius: 0.375rem !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
}

.select2-search--dropdown .select2-search__field {
    border: 1px solid #d1d5db !important;
    border-radius: 0.375rem !important;
    padding: 0.5rem !important;
    outline: none !important;
}

.select2-search--dropdown .select2-search__field:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

.select2-results__option {
    padding: 0.5rem 0.75rem !important;
    transition: all 0.15s !important;
}

.select2-results__option:hover {
    background-color: #f3f4f6 !important;
}

/* Style for "Create new" options */
.select2-results__option .bi-plus-circle {
    color: #10b981;
    margin-right: 0.25rem;
}

/* Select2 Multi-select Styling */
.select2-container--default .select2-selection--multiple {
    min-height: 42px !important;
    border: 1px solid #d1d5db !important;
    border-radius: 0.375rem !important;
    padding: 0.25rem !important;
    transition: all 0.2s !important;
}

.select2-container--default .select2-selection--multiple:hover {
    border-color: #9ca3af !important;
}

.select2-container--default.select2-container--focus .select2-selection--multiple {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    outline: none !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #3b82f6 !important;
    border: 1px solid #2563eb !important;
    color: white !important;
    padding: 0.25rem 0.5rem !important;
    margin: 0.125rem !important;
    border-radius: 0.25rem !important;
    font-size: 0.875rem !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: white !important;
    margin-right: 0.5rem !important;
    border-right: 1px solid rgba(255, 255, 255, 0.3) !important;
    padding-right: 0.5rem !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #fef3c7 !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__rendered {
    padding: 0.25rem !important;
}

.select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
    margin-top: 0.25rem !important;
    padding: 0.25rem !important;
    min-height: 28px !important;
}

/* Fix Select2 dropdown positioning in modals - z-index only */
.select2-dropdown-modal {
    z-index: 10000 !important;
}

/* Ensure Select2 dropdowns appear above modal content */
.fixed.inset-0.z-50 .select2-container--open .select2-dropdown {
    z-index: 10000 !important;
}

/* Prevent Select2 from being positioned incorrectly */
.select2-container {
    position: relative;
    display: inline-block;
    width: 100% !important;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Initialize Select2 and flavour dropdowns when modal opens
document.addEventListener('DOMContentLoaded', function() {
    window.addEventListener('open-modal-addlead', function() {
        setTimeout(function() {
            // Initialize lead source Select2 with improved settings
            if ($('#lead_source').length) {
                // Destroy existing Select2 instance if any
                if ($('#lead_source').hasClass('select2-hidden-accessible')) {
                    $('#lead_source').select2('destroy');
                }
                
                // Find the modal content container - use the form's parent modal structure
                // The modal has structure: .fixed.inset-0 > .flex > .bg-white.rounded-lg.shadow-xl
                const $form = $('#lead_source').closest('form');
                const modalContainer = $form.closest('.fixed.inset-0').length ? $form.closest('.fixed.inset-0') : $('body');
                
                $('#lead_source').select2({
                    placeholder: "Select existing or type new source...",
                    tags: true,
                    tokenSeparators: [','],
                    width: '100%',
                    allowClear: true,
                    dropdownParent: modalContainer.length ? modalContainer : $('body'),
                    theme: 'default',
                    dropdownCssClass: 'select2-dropdown-modal',
                    createTag: function (params) {
                        var term = $.trim(params.term);
                        if (term === '') {
                            return null;
                        }
                        return {
                            id: term,
                            text: term,
                            newTag: true // Add custom data to identify new tags
                        };
                    },
                    templateResult: function(data) {
                        if (data.newTag) {
                            return $('<span><i class="bi bi-plus-circle"></i> Create: <strong>' + data.text + '</strong></span>');
                        }
                        return data.text;
                    }
                }).on('select2:open', function() {
                    $('.select2-search__field').attr('placeholder', 'Type to search or create new...');
                }).on('select2:select', function(e) {
                    console.log('Lead source selected:', e.params.data);
                });
            }
            
            // Initialize flavour Select2 if exists
            if ($('#leadFlavour').length) {
                // Destroy existing Select2 instance if any
                if ($('#leadFlavour').hasClass('select2-hidden-accessible')) {
                    $('#leadFlavour').select2('destroy');
                }
                
                // Find the modal content container - use the form's parent modal structure
                const $form = $('#leadFlavour').closest('form');
                const modalContainer = $form.closest('.fixed.inset-0').length ? $form.closest('.fixed.inset-0') : $('body');
                
                $('#leadFlavour').select2({
                    placeholder: "Search and select flavours...",
                    allowClear: true,
                    dropdownParent: modalContainer.length ? modalContainer : $('body'),
                    width: '100%',
                    closeOnSelect: false,
                    theme: 'default',
                    dropdownCssClass: 'select2-dropdown-modal'
                }).on('select2:open', function() {
                    $('.select2-search__field').attr('placeholder', 'Type to search flavours...');
                });
            }
        }, 300); // Increased timeout for better reliability
    });
});

// Handle form submission and reload table after success
function handleLeadFormSubmit(event) {
    // Let the form submit normally
    // The page will reload and show success message
    // After page reload, the table will automatically show the new lead
}
</script>
@endpush

