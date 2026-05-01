<x-ui.modal name="editstatus" title="Edit Status" size="md">
    <div x-data="editStatusModal()">
        <form @submit.prevent="submitEdit" x-show="status">
            <div class="space-y-4">
                <x-ui.input 
                    x-bind:value="status?.name"
                    @input="status.name = $event.target.value.toUpperCase()"
                    name="name" 
                    label="Status Name" 
                    placeholder="Enter status name" 
                    required 
                />

                <div>
                    <label class="block text-sm font-medium text-secondary-700 mb-1">
                        Status Color
                    </label>
                    <input 
                        type="color" 
                        x-bind:value="status?.color"
                        @input="status.color = $event.target.value"
                        name="color" 
                        class="h-10 w-full rounded-lg border border-secondary-300 cursor-pointer"
                        required
                    />
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <x-ui.button 
                    type="button" 
                    variant="outline" 
                    @click="$dispatch('close-modal-editstatus')"
                >
                    Cancel
                </x-ui.button>
                <x-ui.button type="submit" variant="primary">
                    Update Status
                </x-ui.button>
            </div>
        </form>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function editStatusModal() {
    return {
        status: null,
        
        init() {
            window.addEventListener('open-edit-status', (e) => {
                this.status = e.detail;
                window.dispatchEvent(new CustomEvent('open-modal-editstatus'));
            });
        },
        
        submitEdit() {
            if (!this.status || !this.status.id) {
                Swal.fire('Error!', 'Invalid status data', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('name', this.status.name || '');
            formData.append('color', this.status.color || '#000000');

            fetch(`/master/status/update/${this.status.id}`, {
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
                    return response.json().then(err => Promise.reject(err));
                }
                return response.json();
            })
            .then(data => {
                if (data.success === false || data.errors) {
                    const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to update status');
                    Swal.fire('Error!', errorMsg, 'error');
                    return;
                }
                
                Swal.fire('Success!', 'Status updated successfully', 'success');
                window.dispatchEvent(new CustomEvent('close-modal-editstatus'));
                Alpine.$data(document.querySelector('[x-data*="statusPage"]')).dataTable.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to update status');
                Swal.fire('Error!', errorMsg, 'error');
            });
        }
    };
}
</script>
@endpush

