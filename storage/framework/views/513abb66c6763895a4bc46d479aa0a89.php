<?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'editlead','title' => 'Edit Lead','size' => '2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'editlead','title' => 'Edit Lead','size' => '2xl']); ?>
    <div x-data="editLeadModal()" @open-edit-lead.window="loadLeadFromJson($event.detail)">
        <form 
            id="editLeadForm"
            method="POST"
            x-show="lead"
            enctype="multipart/form-data"
            novalidate
            x-bind:action="lead ? `/operation/lead/update/${lead.id}` : '#'"
        >
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="space-y-6">
                <!-- Personal Information -->
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Personal Information
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="editLeadName" class="block text-sm font-medium text-secondary-700 mb-2">
                                Name <span class="text-danger-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="editLeadName"
                                name="name"
                                x-bind:value="lead ? lead.name : ''"
                                placeholder="Enter lead name"
                                class="form-input w-full"
                                required
                            />
                        </div>
                        
                        <div>
                            <label for="editLeadContact" class="block text-sm font-medium text-secondary-700 mb-2">
                                Contact <span class="text-danger-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="editLeadContact"
                                name="contact"
                                x-bind:value="lead ? lead.contact : ''"
                                placeholder="Enter contact number"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                class="form-input w-full"
                                required
                            />
                        </div>
                        
                        <div>
                            <label for="editLeadEmail" class="block text-sm font-medium text-secondary-700 mb-2">Email</label>
                            <input
                                type="email"
                                id="editLeadEmail"
                                name="email"
                                x-bind:value="lead ? lead.email : ''"
                                placeholder="Enter email address"
                                class="form-input w-full"
                            />
                        </div>
                        
                        <div>
                            <label for="editLeadDesignation" class="block text-sm font-medium text-secondary-700 mb-2">Designation</label>
                            <input
                                type="text"
                                id="editLeadDesignation"
                                name="designation"
                                x-bind:value="lead ? lead.designation : ''"
                                placeholder="Enter designation"
                                class="form-input w-full"
                            />
                        </div>
                    </div>
                </div>

                <!-- Company Information -->
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Company Information
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="editLeadCompanyName" class="block text-sm font-medium text-secondary-700 mb-2">Company Name</label>
                            <input
                                type="text"
                                id="editLeadCompanyName"
                                name="company_name"
                                x-bind:value="lead ? lead.company_name : ''"
                                placeholder="Enter company name"
                                class="form-input w-full"
                            />
                        </div>
                        
                        <div>
                            <label for="editLeadCompanyEmail" class="block text-sm font-medium text-secondary-700 mb-2">Company Email</label>
                            <input
                                type="email"
                                id="editLeadCompanyEmail"
                                name="company_email"
                                x-bind:value="lead ? lead.company_email : ''"
                                placeholder="Enter company email"
                                class="form-input w-full"
                            />
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <label for="editLeadCompanyAddress" class="block text-sm font-medium text-secondary-700 mb-2">Company Address</label>
                        <textarea
                            id="editLeadCompanyAddress"
                            name="company_address"
                            placeholder="Enter company address"
                            rows="2"
                            class="form-input w-full"
                        ></textarea>
                    </div>
                </div>

                <!-- Lead Details -->
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Lead Details
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="editLeadSource" class="block text-sm font-medium text-secondary-700 mb-2">
                                Lead Source
                                <span class="text-xs text-secondary-500 ml-2">(Type to add new or select existing)</span>
                            </label>
                            <select 
                                id="editLeadSource"
                                name="lead_source" 
                                class="form-input w-full"
                                style="width: 100%;"
                            >
                                <option value=""></option>
                                <?php $__currentLoopData = $leadSources ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $source): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($source); ?>"><?php echo e($source); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <p class="text-xs text-secondary-500 mt-1">💡 Tip: Start typing to create a new source or select from existing ones</p>
                        </div>
                        
                        <div>
                            <label for="editLeadStatus" class="block text-sm font-medium text-secondary-700 mb-2">Status</label>
                            <select 
                                id="editLeadStatus"
                                name="status" 
                                class="form-input w-full"
                            >
                                <option value="">Select Status</option>
                                <?php $__currentLoopData = $statusList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($status->id); ?>"><?php echo e($status->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <label for="editLeadStatusReason" class="block text-sm font-medium text-secondary-700 mb-2">Status Reason</label>
                        <textarea
                            id="editLeadStatusReason"
                            name="status_reason"
                            placeholder="Enter status reason"
                            rows="2"
                            class="form-input w-full"
                        ></textarea>
                    </div>
                    
                    <div class="mt-4">
                        <label for="editLeadNotes" class="block text-sm font-medium text-secondary-700 mb-2">Notes</label>
                        <textarea
                            id="editLeadNotes"
                            name="notes"
                            placeholder="Enter additional notes"
                            rows="3"
                            class="form-input w-full"
                        ></textarea>
                    </div>
                </div>

                <!-- Flavours -->
                <?php if(session('client_config') && in_array('lead_flavour_form', session('client_config'))): ?>
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Flavours
                    </h4>
                    
                    <div class="mb-4">
                        <label for="editLeadFlavour" class="block text-sm font-medium text-secondary-700 mb-2">
                            Select Flavours
                            <span class="text-xs text-secondary-500 ml-2">(Search and select multiple)</span>
                        </label>
                        <select 
                            id="editLeadFlavour" 
                            name="flavour_ids[]" 
                            class="form-input w-full" 
                            multiple="multiple"
                            style="width: 100%;"
                        >
                            <?php $__currentLoopData = $flavourList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flavour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($flavour->id); ?>"><?php echo e($flavour->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="text-xs text-secondary-500 mt-1">💡 Tip: Type to search through flavours and select multiple</p>
                    </div>
                    
                    <div class="mt-4">
                        <label for="editOtherFlavours" class="block text-sm font-medium text-secondary-700 mb-2">Other Flavours</label>
                        <textarea
                            id="editOtherFlavours"
                            name="other_flavours"
                            placeholder="Enter other flavours (if not in list)"
                            rows="2"
                            class="form-input w-full"
                        ></textarea>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Document Upload -->
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Document
                    </h4>
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-1">Upload Document (Optional)</label>
                        <input 
                            type="file" 
                            name="document"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
                        />
                        <p class="mt-1 text-xs text-secondary-500">Accepted formats: PDF, JPG, JPEG, PNG (Max 5MB)</p>
                        
                        <div x-show="lead && lead.document_name" class="mt-2">
                            <p class="text-sm text-secondary-600">
                                Current: <span class="font-medium" x-text="lead && lead.document_name ? lead.document_name : ''"></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-editlead\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-editlead\')']); ?>
                    Cancel
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'submit','variant' => 'primary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'primary']); ?>
                    Update Lead
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
            </div>
        </form>
        
        <div x-show="!lead" class="text-center py-8">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto"></div>
            <p class="mt-4 text-secondary-600">Loading lead data...</p>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $attributes = $__attributesOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $component = $__componentOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__componentOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>

<?php $__env->startPush('styles'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function editLeadModal() {
    return {
        lead: null,
        
        loadLeadFromJson(leadData) {
            // leadData is already a parsed JSON object from editLead function
            if (typeof leadData === 'string') {
                leadData = JSON.parse(leadData);
            }
            this.lead = leadData || {};
            this.selectedFlavours = leadData.flavour_ids || [];
            
            // Update form action
            const form = document.getElementById('editLeadForm');
            if (form && this.lead.id) {
                form.action = `/operation/lead/update/${this.lead.id}`;
            }
            
            // Set textarea values directly (x-model doesn't work well with initial values)
            this.$nextTick(() => {
                if (this.lead) {
                    const companyAddress = document.getElementById('editLeadCompanyAddress');
                    if (companyAddress) companyAddress.value = this.lead.company_address || '';
                    
                    const statusReason = document.getElementById('editLeadStatusReason');
                    if (statusReason) statusReason.value = this.lead.status_reason || '';
                    
                    const notes = document.getElementById('editLeadNotes');
                    if (notes) notes.value = this.lead.notes || '';
                    
                    const otherFlavours = document.getElementById('editOtherFlavours');
                    if (otherFlavours) otherFlavours.value = this.lead.other_flavours || '';
                }
            });
            
            window.dispatchEvent(new CustomEvent('open-modal-editlead'));
            
            // Initialize Select2 and set values after modal opens
            setTimeout(() => {
                const lead = this.lead;
                
                // Initialize Select2 for lead source with improved settings
                if ($('#editLeadSource').length) {
                    // Destroy existing Select2 instance if any
                    if ($('#editLeadSource').hasClass('select2-hidden-accessible')) {
                        $('#editLeadSource').select2('destroy');
                    }
                    
                    // Find the modal content container - use the form's parent modal structure
                    const $form = $('#editLeadSource').closest('form');
                    const modalContainer = $form.closest('.fixed.inset-0').length ? $form.closest('.fixed.inset-0') : $('body');
                    
                    $('#editLeadSource').select2({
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
                
                // Initialize Select2 for flavours
                if ($('#editLeadFlavour').length) {
                    // Destroy existing Select2 instance if any
                    if ($('#editLeadFlavour').hasClass('select2-hidden-accessible')) {
                        $('#editLeadFlavour').select2('destroy');
                    }
                    
                    // Find the modal content container - use the form's parent modal structure
                    const $form = $('#editLeadFlavour').closest('form');
                    const modalContainer = $form.closest('.fixed.inset-0').length ? $form.closest('.fixed.inset-0') : $('body');
                    
                    $('#editLeadFlavour').select2({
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
                
                // Set select values
                if (lead) {
                    if (lead.lead_source && $('#editLeadSource').length) {
                        // Check if option exists, if not create it
                        if ($('#editLeadSource').find("option[value='" + lead.lead_source + "']").length === 0) {
                            const newOption = new Option(lead.lead_source, lead.lead_source, true, true);
                            $('#editLeadSource').append(newOption);
                        }
                        $('#editLeadSource').val(lead.lead_source).trigger('change');
                    }
                    if (lead.status && $('#editLeadStatus').length) {
                        $('#editLeadStatus').val(lead.status).trigger('change');
                    }
                    // Set selected flavours
                    if (lead.flavour_ids && Array.isArray(lead.flavour_ids) && lead.flavour_ids.length > 0 && $('#editLeadFlavour').length) {
                        // Convert to strings if needed (Select2 expects string values)
                        const flavourIds = lead.flavour_ids.map(id => String(id));
                        $('#editLeadFlavour').val(flavourIds).trigger('change');
                    }
                }
            }, 400); // Increased timeout for better reliability
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/lead/modals/edit-lead.blade.php ENDPATH**/ ?>