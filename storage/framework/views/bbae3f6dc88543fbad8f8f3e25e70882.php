<div x-data="notificationTemplateFormFields()" class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <?php if (isset($component)) { $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.input','data' => ['name' => 'name','id' => 'name','label' => 'Name','placeholder' => 'Enter template name','value' => ''.e(old('name', $notificationTemplate->name ?? '')).'','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','id' => 'name','label' => 'Name','placeholder' => 'Enter template name','value' => ''.e(old('name', $notificationTemplate->name ?? '')).'','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $attributes = $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $component = $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
        </div>
        <div>
            <label for="type" class="block text-sm font-medium text-secondary-700 mb-2">
                Type <span class="text-danger-500">*</span>
            </label>
            <select name="type" id="type" x-model="type" @change="toggleWhatsAppFields()" required class="form-input w-full">
                <option value="email" <?php echo e(old('type', $notificationTemplate->type ?? 'email') == 'email' ? 'selected' : ''); ?>>Email</option>
                <option value="whatsapp" <?php echo e(old('type', $notificationTemplate->type ?? '') == 'whatsapp' ? 'selected' : ''); ?>>WhatsApp</option>
            </select>
        </div>
    </div>

    <div>
        <?php if (isset($component)) { $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.input','data' => ['name' => 'subject','id' => 'subject','label' => 'Subject','placeholder' => 'Enter email subject','value' => ''.e(old('subject', $notificationTemplate->subject ?? '')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'subject','id' => 'subject','label' => 'Subject','placeholder' => 'Enter email subject','value' => ''.e(old('subject', $notificationTemplate->subject ?? '')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $attributes = $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $component = $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
    </div>

    <div>
        <label for="body" class="block text-sm font-medium text-secondary-700 mb-2">Body</label>
        <textarea 
            name="body" 
            id="body" 
            rows="5"
            class="form-input w-full"
            placeholder="Enter template body content"
        ><?php echo e(old('body', $notificationTemplate->body ?? '')); ?></textarea>
    </div>

    <!-- WhatsApp Specific Fields -->
    <div x-show="showWhatsAppFields" x-transition class="space-y-4 pt-6 border-t border-secondary-200">
        <div>
            <?php if (isset($component)) { $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.input','data' => ['name' => 'provider_template_id','id' => 'provider_template_id','label' => 'Provider Template ID','placeholder' => 'Enter Gupshup template ID','value' => ''.e(old('provider_template_id', $notificationTemplate->provider_template_id ?? '')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'provider_template_id','id' => 'provider_template_id','label' => 'Provider Template ID','placeholder' => 'Enter Gupshup template ID','value' => ''.e(old('provider_template_id', $notificationTemplate->provider_template_id ?? '')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $attributes = $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $component = $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
        </div>

        <div>
            <div class="mb-3">
                <h5 class="text-base font-semibold text-secondary-900 mb-1">Placeholder Mapping</h5>
                <p class="text-sm text-secondary-600">Map the numbered parameters from your Gupshup template to the available data fields.</p>
            </div>
            
            <div id="placeholder-builder-container" class="space-y-3 mb-4">
                <!-- Rows will be added here by JavaScript -->
            </div>

            <button type="button" id="add-placeholder-row" class="inline-flex items-center px-3 py-2 border border-secondary-300 rounded-lg text-sm font-medium text-secondary-700 bg-white hover:bg-secondary-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Parameter
            </button>
            
            <!-- Hidden inputs for JSON data -->
            <input type="hidden" name="placeholder_mapping" id="placeholder_mapping_hidden">
            <input type="hidden" name="fallback_mapping" id="fallback_mapping_hidden">

            <!-- Script tags to safely store the initial JSON data -->
            <script id="existing_mapping_data" type="application/json">
                <?php echo old('placeholder_mapping', isset($notificationTemplate) ? json_encode($notificationTemplate->placeholder_mapping) : '{}'); ?>

            </script>
            <script id="existing_fallback_data" type="application/json">
                <?php echo old('fallback_mapping', isset($notificationTemplate) ? json_encode($notificationTemplate->fallback_mapping) : '{}'); ?>

            </script>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function notificationTemplateFormFields() {
    return {
        type: '<?php echo e(old('type', $notificationTemplate->type ?? 'email')); ?>',
        showWhatsAppFields: false,
        
        init() {
            this.toggleWhatsAppFields();
        },
        
        toggleWhatsAppFields() {
            this.showWhatsAppFields = this.type === 'whatsapp';
            if (this.showWhatsAppFields) {
                // Wait for DOM to update, then initialize builder
                this.$nextTick(() => {
                    initializePlaceholderBuilder();
                });
            }
        }
    };
}

function initializePlaceholderBuilder() {
    const builderContainer = document.getElementById('placeholder-builder-container');
    const addRowButton = document.getElementById('add-placeholder-row');
    const hiddenInput = document.getElementById('placeholder_mapping_hidden');
    const fallbackHiddenInput = document.getElementById('fallback_mapping_hidden');
    
    if (!builderContainer || !addRowButton) return;
    
    const availablePlaceholders = <?php echo json_encode($placeholders ?? [], 15, 512) ?>;
    let existingMapping = JSON.parse(document.getElementById('existing_mapping_data')?.textContent || '{}');
    let existingFallbacks = JSON.parse(document.getElementById('existing_fallback_data')?.textContent || '{}');

    function createRow(paramNumber, selectedValue = '', fallbackValue = '') {
        const row = document.createElement('div');
        row.className = 'flex items-center gap-4 p-3 bg-secondary-50 rounded-lg border border-secondary-200 placeholder-row';
        row.dataset.paramNumber = paramNumber;

        const labelCol = document.createElement('div');
        labelCol.className = 'w-24 flex-shrink-0';
        labelCol.innerHTML = `<label class="text-sm font-medium text-secondary-700">Parameter ${paramNumber}</label>`;
        
        const selectCol = document.createElement('div');
        selectCol.className = 'flex-1';
        
        const select = document.createElement('select');
        select.className = 'form-input w-full placeholder-select';
        
        let optionsHtml = '<option value="">-- Select Data --</option>';
        for (const [value, text] of Object.entries(availablePlaceholders)) {
            optionsHtml += `<option value="${value}" ${value === selectedValue ? 'selected' : ''}>${text}</option>`;
        }
        select.innerHTML = optionsHtml;
        selectCol.appendChild(select);
        
        const fallbackCol = document.createElement('div');
        fallbackCol.className = 'flex-1';
        const fallbackInput = document.createElement('input');
        fallbackInput.type = 'text';
        fallbackInput.className = 'form-input w-full fallback-input';
        fallbackInput.placeholder = 'Fallback Value (optional)';
        fallbackInput.value = fallbackValue;
        fallbackCol.appendChild(fallbackInput);

        const removeCol = document.createElement('div');
        removeCol.className = 'w-10 flex-shrink-0';
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'text-red-600 hover:text-red-800 transition-colors remove-placeholder-row';
        removeBtn.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        `;
        removeCol.appendChild(removeBtn);
        
        row.appendChild(labelCol);
        row.appendChild(selectCol);
        row.appendChild(fallbackCol);
        row.appendChild(removeCol);
        
        builderContainer.appendChild(row);
    }

    function updateHiddenInputs() {
        const rows = builderContainer.querySelectorAll('.placeholder-row');
        const mapping = {};
        const fallbacks = {};
        
        rows.forEach(row => {
            const paramNumber = row.dataset.paramNumber;
            const select = row.querySelector('.placeholder-select');
            const fallbackInput = row.querySelector('.fallback-input');

            if (select && select.value) {
                mapping[paramNumber] = select.value;
                if (fallbackInput && fallbackInput.value.trim() !== '') {
                    fallbacks[select.value] = fallbackInput.value.trim();
                }
            }
        });
        hiddenInput.value = JSON.stringify(mapping);
        fallbackHiddenInput.value = JSON.stringify(fallbacks);
    }

    function initializeBuilder() {
        builderContainer.innerHTML = ''; 
        if (existingMapping && Object.keys(existingMapping).length > 0) {
            const sortedParams = Object.keys(existingMapping).sort((a, b) => a - b);
            for (const param of sortedParams) {
                const placeholderValue = existingMapping[param];
                const fallbackValue = existingFallbacks[placeholderValue] || '';
                createRow(param, placeholderValue, fallbackValue);
            }
        } else {
            createRow(1);
        }
        updateHiddenInputs();
    }
    
    addRowButton.addEventListener('click', function() {
        const rows = builderContainer.querySelectorAll('.placeholder-row');
        const lastParam = rows.length > 0 ? parseInt(rows[rows.length - 1].dataset.paramNumber) : 0;
        createRow(lastParam + 1);
    });

    builderContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-placeholder-row')) {
            e.target.closest('.placeholder-row').remove();
            updateHiddenInputs();
        }
    });

    builderContainer.addEventListener('input', function(e) {
        if (e.target.classList.contains('placeholder-select') || e.target.classList.contains('fallback-input')) {
            updateHiddenInputs();
        }
    });
    
    // Initialize if WhatsApp is selected
    const typeDropdown = document.getElementById('type');
    if (typeDropdown && typeDropdown.value === 'whatsapp') {
        initializeBuilder();
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/notification-templates/form.blade.php ENDPATH**/ ?>