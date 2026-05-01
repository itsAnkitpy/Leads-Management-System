<x-ui.modal name="editclient" title="Edit Client" size="2xl">
    <div x-data="editClientModal()">
        <form @submit.prevent="submitEdit" x-show="client">
            <div class="space-y-6">
                <!-- Basic Information -->
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Basic Information
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-ui.input 
                            x-bind:value="client?.name"
                            @input="client.name = $event.target.value"
                            name="name" 
                            label="Client Name" 
                            placeholder="Enter client name" 
                            required 
                        />
                        
                        <x-ui.input 
                            x-bind:value="client?.email"
                            @input="client.email = $event.target.value"
                            type="email" 
                            name="email" 
                            label="Email Address" 
                            placeholder="Enter email" 
                            required 
                        />
                        
                        <x-ui.input 
                            x-bind:value="client?.phone"
                            @input="client.phone = $event.target.value"
                            name="phone" 
                            label="Phone" 
                            placeholder="Enter phone number" 
                            required 
                            pattern="[0-9]{10}"
                            maxlength="10"
                        />
                        
                        <x-ui.input 
                            type="password" 
                            name="password" 
                            label="Password" 
                            placeholder="Leave blank to keep current" 
                            minlength="6"
                        />
                    </div>
                </div>

                <!-- Address Information -->
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Address Details
                    </h4>
                    <div class="grid grid-cols-1 gap-4">
                        <x-ui.textarea 
                            x-bind:value="client?.address"
                            @input="client.address = $event.target.value"
                            name="address" 
                            label="Address" 
                            placeholder="Enter complete address" 
                            rows="2"
                            required 
                        />
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-ui.input 
                                x-bind:value="client?.city"
                                @input="client.city = $event.target.value"
                                name="city" 
                                label="City" 
                                placeholder="Enter city" 
                                required 
                            />
                            
                            <x-ui.input 
                                x-bind:value="client?.state"
                                @input="client.state = $event.target.value"
                                name="state" 
                                label="State" 
                                placeholder="Enter state" 
                                required 
                            />
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-ui.input 
                                x-bind:value="client?.country"
                                @input="client.country = $event.target.value"
                                name="country" 
                                label="Country" 
                                placeholder="Enter country" 
                                required 
                            />
                            
                            <x-ui.input 
                                x-bind:value="client?.pin_code"
                                @input="client.pin_code = $event.target.value"
                                name="pin_code" 
                                label="Pin Code" 
                                placeholder="Enter pin code" 
                                required 
                                maxlength="10"
                            />
                        </div>
                    </div>
                </div>

                <!-- Tax Information -->
                <div>
                    <h4 class="text-sm font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">
                        Tax Details
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <x-ui.input 
                            x-bind:value="client?.gst_number"
                            @input="client.gst_number = $event.target.value.toUpperCase()"
                            name="gst_number" 
                            label="GST Number" 
                            placeholder="Enter GST number" 
                            required 
                        />
                        
                        <x-ui.input 
                            x-bind:value="client?.tin_number"
                            @input="client.tin_number = $event.target.value.toUpperCase()"
                            name="tin_number" 
                            label="TIN Number" 
                            placeholder="Enter TIN number" 
                            required 
                        />
                        
                        <x-ui.input 
                            x-bind:value="client?.pan_number"
                            @input="client.pan_number = $event.target.value.toUpperCase()"
                            name="pan_number" 
                            label="PAN Number" 
                            placeholder="Enter PAN number" 
                            required 
                            maxlength="10"
                        />
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <x-ui.button 
                    type="button" 
                    variant="outline" 
                    @click="$dispatch('close-modal-editclient')"
                >
                    Cancel
                </x-ui.button>
                <x-ui.button type="submit" variant="primary">
                    Update Client
                </x-ui.button>
            </div>
        </form>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function editClientModal() {
    return {
        client: null,
        
        init() {
            window.addEventListener('open-edit-client', (e) => {
                this.client = e.detail;
                window.dispatchEvent(new CustomEvent('open-modal-editclient'));
            });
        },
        
        submitEdit() {
            if (!this.client || !this.client.id) {
                Swal.fire('Error!', 'Invalid client data', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('name', this.client.name || '');
            formData.append('email', this.client.email || '');
            formData.append('phone', this.client.phone || '');
            formData.append('address', this.client.address || '');
            formData.append('city', this.client.city || '');
            formData.append('state', this.client.state || '');
            formData.append('country', this.client.country || '');
            formData.append('pin_code', this.client.pin_code || '');
            formData.append('gst_number', this.client.gst_number || '');
            formData.append('tin_number', this.client.tin_number || '');
            formData.append('pan_number', this.client.pan_number || '');
            
            const passwordField = document.querySelector('[name="password"]');
            if (passwordField && passwordField.value) {
                formData.append('password', passwordField.value);
            }

            fetch(`/master/clients/update/${this.client.id}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Update failed');
                return response.json().catch(() => ({}));
            })
            .then(data => {
                Swal.fire('Success!', 'Client updated successfully', 'success');
                window.dispatchEvent(new CustomEvent('close-modal-editclient'));
                Alpine.$data(document.querySelector('[x-data*="clientsPage"]')).dataTable.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'Failed to update client', 'error');
            });
        }
    };
}
</script>
@endpush

