<?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'statusworkflow','title' => 'Manage Status Workflow','size' => '2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'statusworkflow','title' => 'Manage Status Workflow','size' => '2xl']); ?>
    <div x-data="statusWorkflowModal()">
        <form @submit.prevent="saveWorkflow" x-show="parentStatus">
            <input type="hidden" name="parent_status_id" x-model="parentStatus.id" />
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Parent Status -->
                <div>
                    <h6 class="text-center mb-3 font-semibold text-secondary-900">Parent Status</h6>
                    <div class="card p-6 text-center shadow-sm border-2 border-primary-500 bg-primary-50">
                        <span class="font-bold text-lg text-primary-900" x-text="parentStatus?.name"></span>
                    </div>
                </div>

                <!-- Available Statuses -->
                <div>
                    <h6 class="text-center mb-3 font-semibold text-secondary-900">Available Statuses</h6>
                    <div class="card shadow-sm border border-secondary-200">
                        <div class="max-h-96 overflow-y-auto scrollbar-thin">
                            <template x-for="status in availableStatuses" :key="status.id">
                                <div class="flex items-center justify-between p-3 border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                                    <span class="text-sm font-medium text-secondary-900" x-text="status.name"></span>
                                    <button
                                        type="button"
                                        @click="moveToMapped(status)"
                                        class="text-success-600 hover:text-success-800 transition-colors"
                                        title="Add to Mapped"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                            <div x-show="availableStatuses.length === 0" class="p-4 text-center text-secondary-500 text-sm">
                                No available statuses
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mapped Child Statuses -->
                <div>
                    <h6 class="text-center mb-3 font-semibold text-secondary-900">Mapped Child Statuses</h6>
                    <div class="card shadow-sm border border-secondary-200">
                        <div class="max-h-96 overflow-y-auto scrollbar-thin">
                            <template x-for="status in mappedStatuses" :key="status.id">
                                <div class="flex items-center justify-between p-3 border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                                    <button
                                        type="button"
                                        @click="moveToAvailable(status)"
                                        class="text-danger-600 hover:text-danger-800 transition-colors"
                                        title="Remove from Mapped"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                                        </svg>
                                    </button>
                                    <span class="text-sm font-medium text-secondary-900" x-text="status.name"></span>
                                </div>
                            </template>
                            <div x-show="mappedStatuses.length === 0" class="p-4 text-center text-secondary-500 text-sm">
                                No mapped statuses
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-statusworkflow\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-statusworkflow\')']); ?>
                    Close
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
                    Save Workflow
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
function statusWorkflowModal() {
    return {
        parentStatus: null,
        allStatuses: <?php echo json_encode($statuses ?? [], 15, 512) ?>,
        statusWorkflows: <?php echo json_encode($statusWorkflows ?? [], 15, 512) ?>,
        mappedStatuses: [],
        availableStatuses: [],
        
        init() {
            window.addEventListener('open-status-workflow', (e) => {
                this.parentStatus = e.detail;
                this.reloadWorkflows().then(() => {
                    this.loadWorkflowData();
                    window.dispatchEvent(new CustomEvent('open-modal-statusworkflow'));
                });
            });
        },
        
        async reloadWorkflows() {
            try {
                const response = await fetch('/master/status/workflows', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });
                
                if (!response.ok) {
                    console.error('Failed to reload workflows');
                    return;
                }
                
                const data = await response.json();
                if (data.data) {
                    this.statusWorkflows = data.data;
                }
            } catch (error) {
                console.error('Error reloading workflows:', error);
            }
        },
        
        loadWorkflowData() {
            if (!this.parentStatus) return;
            
            // Get mapped status names for this parent
            const mappedStatusNames = this.statusWorkflows[this.parentStatus.name] || [];
            
            // Separate statuses into mapped and available
            this.mappedStatuses = [];
            this.availableStatuses = [];
            
            this.allStatuses.forEach(status => {
                // Skip the parent status itself (check both name and id)
                if (status.name === this.parentStatus.name || status.id === this.parentStatus.id) {
                    return;
                }
                
                if (mappedStatusNames.includes(status.name)) {
                    this.mappedStatuses.push(status);
                } else {
                    this.availableStatuses.push(status);
                }
            });
        },
        
        moveToMapped(status) {
            // Remove from available
            const index = this.availableStatuses.findIndex(s => s.id === status.id);
            if (index > -1) {
                this.availableStatuses.splice(index, 1);
            }
            
            // Add to mapped
            if (!this.mappedStatuses.find(s => s.id === status.id)) {
                this.mappedStatuses.push(status);
            }
        },
        
        moveToAvailable(status) {
            // Remove from mapped
            const index = this.mappedStatuses.findIndex(s => s.id === status.id);
            if (index > -1) {
                this.mappedStatuses.splice(index, 1);
            }
            
            // Add to available
            if (!this.availableStatuses.find(s => s.id === status.id)) {
                this.availableStatuses.push(status);
            }
        },
        
        saveWorkflow() {
            if (!this.parentStatus || !this.parentStatus.id) {
                Swal.fire('Error!', 'Invalid parent status', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('parent_status_id', this.parentStatus.id);
            
            // Add all mapped status IDs
            this.mappedStatuses.forEach(status => {
                formData.append('child_status_ids[]', status.id);
            });

            fetch('<?php echo e(route("status.workflow.save")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => Promise.reject(err));
                }
                return response.json();
            })
            .then(data => {
                if (data.success === false || data.errors) {
                    const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to save workflow');
                    Swal.fire('Error!', errorMsg, 'error');
                    return;
                }
                
                // Reload workflows data from server
                this.reloadWorkflows().then(() => {
                    Swal.fire('Success!', 'Status workflow saved successfully', 'success');
                    window.dispatchEvent(new CustomEvent('close-modal-statusworkflow'));
                });
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to save workflow');
                Swal.fire('Error!', errorMsg, 'error');
            });
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/status/modals/status-workflow.blade.php ENDPATH**/ ?>