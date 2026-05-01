<x-ui.modal name="editflavour" title="Edit Flavour" size="md">
    <div x-data="editFlavourModal()">
        <form @submit.prevent="submitEdit($event)" x-show="flavour">
            @csrf
            <div class="space-y-4">
                <x-ui.input 
                    x-bind:value="flavour?.name"
                    @input="flavour.name = $event.target.value"
                    name="name" 
                    label="Flavour Name" 
                    placeholder="Enter flavour name" 
                    required 
                />

                <x-ui.input 
                    x-bind:value="flavour?.code"
                    @input="flavour.code = $event.target.value"
                    name="code" 
                    label="Code" 
                    placeholder="Enter flavour code (optional)" 
                />

                <x-ui.textarea 
                    x-bind:value="flavour?.description"
                    @input="flavour.description = $event.target.value"
                    name="description" 
                    label="Description" 
                    placeholder="Enter flavour description (optional)" 
                    rows="3"
                />
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <x-ui.button 
                    type="button" 
                    variant="outline" 
                    @click="$dispatch('close-modal-editflavour')"
                >
                    Cancel
                </x-ui.button>
                <x-ui.button type="submit" variant="primary">
                    Update Flavour
                </x-ui.button>
            </div>
        </form>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function editFlavourModal() {
    return {
        flavour: null,
        
        init() {
            window.addEventListener('open-edit-flavour', (e) => {
                this.flavour = e.detail;
                window.dispatchEvent(new CustomEvent('open-modal-editflavour'));
            });
        },
        
        submitEdit(event) {
            event.preventDefault();
            
            if (!this.flavour || !this.flavour.id) {
                Swal.fire('Error!', 'Invalid flavour data', 'error');
                return;
            }

            const submitButton = event.target.querySelector('button[type="submit"]');
            const originalText = submitButton ? submitButton.innerHTML : 'Update Flavour';
            
            // Disable submit button
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="inline-block animate-spin rounded-full h-4 w-4 border-b-2 border-white"></span> Updating...';
            }

            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('name', this.flavour.name || '');
            formData.append('code', this.flavour.code || '');
            formData.append('description', this.flavour.description || '');

            fetch(`/master/flavour/update/${this.flavour.id}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Failed to update flavour');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Reload DataTable
                    if (typeof reloadFlavoursTable === 'function') {
                        reloadFlavoursTable();
                    } else {
                        // Fallback
                        const flavoursPage = Alpine.$data(document.querySelector('[x-data*="flavoursPage"]'));
                        if (flavoursPage && flavoursPage.dataTable) {
                            flavoursPage.dataTable.ajax.reload(null, false);
                        }
                    }
                    
                    // Close modal
                    window.dispatchEvent(new CustomEvent('close-modal-editflavour'));
                    
                    // Show success notification
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Flavour updated successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    throw new Error(data.message || 'Failed to update flavour');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.message || 'Failed to update flavour. Please try again.',
                });
            })
            .finally(() => {
                // Re-enable submit button
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                }
            });
        }
    };
}
</script>
@endpush

