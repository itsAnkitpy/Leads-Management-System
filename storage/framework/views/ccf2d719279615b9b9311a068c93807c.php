<?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'editformconfig','title' => 'Edit Form Configuration','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'editformconfig','title' => 'Edit Form Configuration','size' => 'lg']); ?>
    <div x-data="editFormConfigModal()" x-init="init()">
        <form :action="`<?php echo e(route('form.config.update', ':id')); ?>`.replace(':id', config.menu_id)" method="POST" @submit.prevent="submitEditFormConfig">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="space-y-4">
                <div>
                    <label for="edit_menu_id" class="block text-sm font-medium text-secondary-700 mb-2">
                        Menu <span class="text-danger-500">*</span>
                    </label>
                    <select 
                        name="menu_id" 
                        id="edit_menu_id" 
                        x-model="config.menu_id" 
                        required 
                        disabled
                        class="form-input w-full"
                    >
                        <option value="" selected disabled>Select a menu</option>
                        <?php $__currentLoopData = $allMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($menu->id); ?>"><?php echo e($menu->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="space-y-3">
                    <div>
                        <label for="editFormTypeInput" class="block text-sm font-medium text-secondary-700 mb-2">Define Form Types</label>
                        <div class="flex gap-2">
                            <input 
                                type="text"
                                id="editFormTypeInput" 
                                placeholder="Enter form type and press Enter"
                                x-model="newFormType"
                                @keydown.enter.prevent="addFormType()"
                                class="form-input flex-1"
                            />
                            <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'outline','@click' => 'addFormType()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'outline','@click' => 'addFormType()']); ?>Add <?php echo $__env->renderComponent(); ?>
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
                    </div>

                    <div x-show="formTypes.length > 0" x-transition>
                        <p class="text-sm font-medium text-secondary-700 mb-2">Added Form Types</p>
                        <div class="space-y-2">
                            <template x-for="(type, index) in formTypes" :key="index">
                                <div class="flex items-center justify-between p-3 bg-secondary-50 rounded-lg border border-secondary-200">
                                    <span class="font-semibold text-secondary-900" x-text="type"></span>
                                    <button 
                                        type="button" 
                                        @click="removeFormType(index)"
                                        class="text-red-600 hover:text-red-800 transition-colors"
                                        title="Remove"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div x-show="formTypes.length === 0" x-transition class="text-center py-4 text-secondary-500 text-sm">
                        No form types added yet.
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-editformconfig\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-editformconfig\')']); ?>Cancel <?php echo $__env->renderComponent(); ?>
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
<?php $component->withAttributes(['type' => 'submit','variant' => 'primary']); ?>Update <?php echo $__env->renderComponent(); ?>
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

<?php $__env->startPush('scripts'); ?>
<script>
function editFormConfigModal() {
    return {
        config: { menu_id: null, form_type: [] },
        formTypes: [],
        newFormType: '',
        allMenus: <?php echo json_encode($allMenus ?? [], 15, 512) ?>,
        
        init() {
            window.addEventListener('open-edit-formconfig', (e) => {
                this.config = e.detail;
                // Convert form_type array to regular array if it's a collection
                if (Array.isArray(this.config.form_type)) {
                    this.formTypes = [...this.config.form_type];
                } else if (this.config.form_type && typeof this.config.form_type === 'object') {
                    this.formTypes = Object.values(this.config.form_type);
                } else {
                    this.formTypes = [];
                }
                window.dispatchEvent(new CustomEvent('open-modal-editformconfig'));
            });
        },
        
        addFormType() {
            const type = this.newFormType.trim();
            if (type && !this.formTypes.includes(type)) {
                this.formTypes.push(type);
                this.newFormType = '';
                const input = document.getElementById('editFormTypeInput');
                if (input) input.focus();
            }
        },
        
        removeFormType(index) {
            this.formTypes.splice(index, 1);
        },
        
        submitEditFormConfig(event) {
            const form = event.target;
            const formData = new FormData(form);
            
            // Ensure menu_id is included (select is disabled, so we need to add it manually)
            if (this.config.menu_id) {
                formData.set('menu_id', this.config.menu_id);
            }
            
            // Add form types
            this.formTypes.forEach(type => {
                formData.append('form_types[]', type);
            });
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-HTTP-Method-Override': 'PUT'
                }
            })
            .then(r => {
                if (!r.ok) {
                    return r.json().then(err => Promise.reject(err));
                }
                return r.json();
            })
            .then(data => {
                if (data.success === false || data.errors) {
                    const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to update form config');
                    Swal.fire('Error!', errorMsg, 'error');
                    return;
                }
                
                Alpine.$data(document.querySelector('[x-data*="formConfigPage"]')).dataTable.ajax.reload();
                window.dispatchEvent(new CustomEvent('close-modal-editformconfig'));
                Swal.fire('Success!', 'Form config updated successfully', 'success');
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to update form config');
                Swal.fire('Error!', errorMsg, 'error');
            });
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/form-config/modals/edit-form-config.blade.php ENDPATH**/ ?>