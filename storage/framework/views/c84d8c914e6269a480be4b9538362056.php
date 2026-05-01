<?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'clientformconfig','title' => 'Client Form Configuration','size' => '2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clientformconfig','title' => 'Client Form Configuration','size' => '2xl']); ?>
    <div x-data="clientFormConfigModal()">
        <div x-show="client">
            <div class="mb-4 pb-4 border-b border-secondary-200">
                <h4 class="text-base font-semibold text-secondary-900">Configure Forms for Client ID: <span x-text="client?.id" class="text-primary-600"></span></h4>
                <p class="text-sm text-secondary-600 mt-1">Select the forms this client can access</p>
            </div>

            <div class="space-y-4 max-h-96 overflow-y-auto">
                <!-- Form Configs grouped by Menu -->
                <template x-for="menu in menus" :key="menu.menu_id">
                    <div class="border border-secondary-200 rounded-lg p-4 hover:bg-secondary-50 transition-colors">
                        <!-- Menu Header -->
                        <div class="flex items-start space-x-3 mb-3">
                            <input 
                                type="checkbox" 
                                :value="menu.menu_id"
                                @change="toggleMenu($event, menu)"
                                :checked="isMenuSelected(menu.menu_id)"
                                class="mt-1 rounded border-secondary-300 text-primary-600 focus:ring-primary-500 w-5 h-5"
                            />
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-secondary-900" x-text="menu.menu_name"></span>
                                    <span class="text-xs px-2 py-1 bg-primary-100 text-primary-700 rounded" x-text="menu.menu_master || 'form'"></span>
                                </div>
                                <p class="text-xs text-secondary-500 mt-1" x-text="menu.menu_path"></p>
                            </div>
                        </div>
                        
                        <!-- Form Types -->
                        <div class="ml-8 space-y-2">
                            <template x-for="formType in menu.form_types" :key="formType">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input 
                                        type="checkbox" 
                                        :value="formType"
                                        :data-menu-id="menu.menu_id"
                                        @change="toggleFormType($event, menu.menu_id, formType)"
                                        :checked="isFormTypeSelected(menu.menu_id, formType)"
                                        class="rounded border-secondary-300 text-primary-600 focus:ring-primary-500 w-4 h-4"
                                    />
                                    <span class="text-sm text-secondary-700" x-text="formType"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </template>

                <div x-show="menus.length === 0" class="text-center py-8 text-secondary-500">
                    <p>No forms available for configuration</p>
                </div>
            </div>

            <div class="flex justify-between items-center mt-6 pt-6 border-t border-secondary-200">
                <button 
                    @click="selectAll()"
                    type="button"
                    class="text-sm text-primary-600 hover:text-primary-700 font-medium"
                >
                    Select All
                </button>
                <div class="flex space-x-3">
                    <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-clientformconfig\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-clientformconfig\')']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'primary','@click' => 'saveFormConfig()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'primary','@click' => 'saveFormConfig()']); ?>
                        Save Configuration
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
            </div>
        </div>

        <div x-show="!client" class="text-center py-8">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto"></div>
            <p class="mt-4 text-secondary-600">Loading form configuration...</p>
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

<?php $__env->startPush('scripts'); ?>
<script>
function clientFormConfigModal() {
    return {
        client: null,
        menus: [],
        selectedConfigs: [], // Array of { menu_id, form_type }
        
        init() {
            window.addEventListener('open-client-form-config', (e) => {
                this.loadClientConfig(e.detail.clientId);
            });
        },
        
        loadClientConfig(clientId) {
            this.client = { id: clientId };
            
            // Fetch form configs (menus with their form types) and current client config
            Promise.all([
                fetch('/master/form/configs-for-client', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }).then(r => {
                    if (!r.ok) throw new Error(`HTTP error! status: ${r.status}`);
                    return r.json();
                }),
                fetch(`/master/clients/${clientId}/form-config`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }).then(r => {
                    if (!r.ok) throw new Error(`HTTP error! status: ${r.status}`);
                    return r.json();
                })
            ])
                .then(([formConfigsResponse, clientConfigResponse]) => {
                // Helper::responseOnSuccess returns: { success: true, data: [...], message: "...", method: "GET" }
                let formConfigs = [];
                if (formConfigsResponse.data && Array.isArray(formConfigsResponse.data)) {
                    formConfigs = formConfigsResponse.data;
                } else if (Array.isArray(formConfigsResponse)) {
                    formConfigs = formConfigsResponse;
                }
                
                this.menus = formConfigs;
                
                // Handle client config data structure
                // Extract selected form types: { menu_id: X, form_type: Y }
                this.selectedConfigs = [];
                if (clientConfigResponse.data && Array.isArray(clientConfigResponse.data)) {
                    this.selectedConfigs = clientConfigResponse.data.map(c => ({
                        menu_id: c.menu_id,
                        form_type: c.form_type
                    }));
                }
                
                window.dispatchEvent(new CustomEvent('open-modal-clientformconfig'));
            })
            .catch(error => {
                console.error('Error loading configuration:', error);
                Swal.fire('Error!', 'Failed to load form configuration: ' + error.message, 'error');
            });
        },
        
        isMenuSelected(menuId) {
            return this.menus.find(m => m.menu_id === menuId)?.form_types.some(ft => 
                this.isFormTypeSelected(menuId, ft)
            ) || false;
        },
        
        isFormTypeSelected(menuId, formType) {
            return this.selectedConfigs.some(c => c.menu_id === menuId && c.form_type === formType);
        },
        
        toggleMenu(event, menu) {
            const isChecked = event.target.checked;
            if (isChecked) {
                // Add all form types for this menu
                menu.form_types.forEach(formType => {
                    if (!this.isFormTypeSelected(menu.menu_id, formType)) {
                        this.selectedConfigs.push({
                            menu_id: menu.menu_id,
                            form_type: formType
                        });
                    }
                });
            } else {
                // Remove all form types for this menu
                this.selectedConfigs = this.selectedConfigs.filter(c => c.menu_id !== menu.menu_id);
            }
        },
        
        toggleFormType(event, menuId, formType) {
            const isChecked = event.target.checked;
            if (isChecked) {
                if (!this.isFormTypeSelected(menuId, formType)) {
                    this.selectedConfigs.push({ menu_id: menuId, form_type: formType });
                }
            } else {
                this.selectedConfigs = this.selectedConfigs.filter(c => 
                    !(c.menu_id === menuId && c.form_type === formType)
                );
            }
        },
        
        selectAll() {
            this.selectedConfigs = [];
            this.menus.forEach(menu => {
                menu.form_types.forEach(formType => {
                    this.selectedConfigs.push({
                        menu_id: menu.menu_id,
                        form_type: formType
                    });
                });
            });
        },
        
        saveFormConfig() {
            if (!this.client || !this.client.id) {
                Swal.fire('Error!', 'Invalid client data', 'error');
                return;
            }

            // Group by menu_id and form_type
            const dataToInsert = [];
            const grouped = {};
            
            this.selectedConfigs.forEach(config => {
                if (!grouped[config.menu_id]) {
                    grouped[config.menu_id] = [];
                }
                grouped[config.menu_id].push(config.form_type);
            });
            
            Object.entries(grouped).forEach(([menu_id, form_types]) => {
                dataToInsert.push({
                    menu_id: parseInt(menu_id),
                    form_type: form_types
                });
            });

            fetch('/master/clients/save-form-config', {
                method: 'POST',
                body: JSON.stringify({
                    client_id: this.client.id,
                    dataToInsert: dataToInsert
                }),
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Save failed');
                return response.json();
            })
            .then(data => {
                Swal.fire('Success!', 'Form configuration saved successfully', 'success');
                window.dispatchEvent(new CustomEvent('close-modal-clientformconfig'));
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'Failed to save form configuration', 'error');
            });
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/client/modals/client-form-config.blade.php ENDPATH**/ ?>