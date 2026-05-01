<x-ui.modal name="viewlead" title="Lead Details" size="lg">
    <div x-data="viewLeadModal()">
        <div x-show="lead" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-secondary-600">Name</label>
                    <p class="mt-1 text-secondary-900" x-text="lead?.name"></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-secondary-600">Contact</label>
                    <p class="mt-1 text-secondary-900" x-text="lead?.contact"></p>
                </div>
            </div>
            
            <div class="flex justify-end mt-6">
                <x-ui.button 
                    variant="outline" 
                    @click="$dispatch('close-modal-viewlead')"
                >
                    Close
                </x-ui.button>
            </div>
        </div>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function viewLeadModal() {
    return {
        lead: null,
        
        init() {
            window.addEventListener('open-view-lead', (e) => {
                this.loadLead(e.detail.id);
            });
        },
        
        loadLead(id) {
            fetch(`/lead/${id}`)
                .then(r => r.json())
                .then(data => {
                    this.lead = data;
                    window.dispatchEvent(new CustomEvent('open-modal-viewlead'));
                });
        }
    };
}
</script>
@endpush

