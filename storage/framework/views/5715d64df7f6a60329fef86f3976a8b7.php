<?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'selectleads','title' => 'Select Leads','size' => '2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'selectleads','title' => 'Select Leads','size' => '2xl']); ?>
    <div x-data="selectLeadsModal()">
        <div class="mb-4">
            <input 
                type="text" 
                id="leadSearchInput" 
                x-model="searchTerm"
                @input="filterLeads()"
                placeholder="Search by name or number..." 
                class="form-input w-full"
            />
        </div>

        <div class="max-h-96 overflow-y-auto space-y-2" id="leadsListContainer">
            <template x-for="lead in filteredLeads" :key="lead.id">
                <label 
                    class="flex items-center p-3 border border-secondary-200 rounded-lg hover:bg-secondary-50 cursor-pointer transition-colors"
                >
                    <input 
                        class="rounded border-secondary-300 text-primary-600 focus:ring-primary-500 w-5 h-5 mr-3" 
                        type="checkbox" 
                        :value="lead.id"
                        :id="`lead-${lead.id}`"
                        :checked="isLeadSelected(lead.id)"
                        @change="toggleLead(lead.id, $event.target.checked)"
                    />
                    <span class="text-sm text-secondary-900">
                        <span x-text="lead.name"></span> <span class="text-secondary-500" x-text="`(${lead.contact})`"></span>
                    </span>
                </label>
            </template>
            
            <div x-show="filteredLeads.length === 0" class="text-center py-8 text-secondary-500 text-sm">
                No leads found matching your search
            </div>
        </div>

        <div class="flex justify-between items-center mt-6 pt-6 border-t border-secondary-200">
            <div class="text-sm text-secondary-600">
                <span x-text="selectedCount"></span> selected
            </div>
            <div class="flex space-x-3">
                <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-selectleads\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'outline','@click' => '$dispatch(\'close-modal-selectleads\')']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['type' => 'button','variant' => 'primary','@click' => 'addSelectedLeads()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'primary','@click' => 'addSelectedLeads()']); ?>
                    Add Selected Leads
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
function selectLeadsModal() {
    return {
        searchTerm: '',
        selectedLeadIds: new Set(),
        filteredLeads: <?php echo json_encode($leads->map(function($lead) {
            return ['id' => $lead->id, 'name' => $lead->name, 'contact' => $lead->contact];
        })) ?>,
        allLeads: <?php echo json_encode($leads->map(function($lead) {
            return ['id' => $lead->id, 'name' => $lead->name, 'contact' => $lead->contact];
        })) ?>,
        
        init() {
            // Listen for modal open to sync selected leads
            window.addEventListener('open-modal-selectleads', () => {
                this.syncSelectedLeads();
            });
        },
        
        syncSelectedLeads() {
            // Get currently selected leads from parent component
            const parentData = Alpine.$data(document.querySelector('[x-data*="bulkWhatsappPage"]'));
            if (parentData && parentData.selectedLeads) {
                this.selectedLeadIds = new Set(Array.from(parentData.selectedLeads.keys()));
            }
        },
        
        isLeadSelected(id) {
            return this.selectedLeadIds.has(id);
        },
        
        toggleLead(id, checked) {
            if (checked) {
                this.selectedLeadIds.add(id);
            } else {
                this.selectedLeadIds.delete(id);
            }
        },
        
        filterLeads() {
            const term = this.searchTerm.toLowerCase();
            if (!term) {
                this.filteredLeads = [...this.allLeads];
                return;
            }
            this.filteredLeads = this.allLeads.filter(lead => {
                const name = (lead.name || '').toLowerCase();
                const contact = (lead.contact || '').toString();
                return name.includes(term) || contact.includes(term);
            });
        },
        
        get selectedCount() {
            return this.selectedLeadIds.size;
        },
        
        addSelectedLeads() {
            const leadIds = Array.from(this.selectedLeadIds);
            window.dispatchEvent(new CustomEvent('leads-selected', { detail: { leadIds } }));
            window.dispatchEvent(new CustomEvent('close-modal-selectleads'));
        }
    };
}
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/bulk-whatsapp/modals/select-leads.blade.php ENDPATH**/ ?>