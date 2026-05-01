<x-ui.modal name="addformconfig" title="Add Form Configuration" size="lg">
    <div x-data="addFormConfigModal()">
        <form action="{{ route('form.config.create') }}" method="POST" @submit.prevent="submitAddFormConfig">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="menu_id" class="block text-sm font-medium text-secondary-700 mb-2">
                        Menu <span class="text-danger-500">*</span>
                    </label>
                    <select 
                        name="menu_id" 
                        id="menu_id" 
                        required 
                        @change="showFormTypeSection = true"
                        class="form-input w-full"
                    >
                        <option value="" selected disabled>Select a menu</option>
                        @foreach ($menus as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="showFormTypeSection" x-transition class="space-y-3">
                    <div>
                        <label for="formTypeInput" class="block text-sm font-medium text-secondary-700 mb-2">Define Form Types</label>
                        <div class="flex gap-2">
                            <input 
                                type="text"
                                id="formTypeInput" 
                                placeholder="Enter form type and press Enter"
                                x-model="newFormType"
                                @keydown.enter.prevent="addFormType()"
                                class="form-input flex-1"
                            />
                            <x-ui.button type="button" variant="outline" @click="addFormType()">Add</x-ui.button>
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
                <x-ui.button type="button" variant="outline" @click="$dispatch('close-modal-addformconfig')">Cancel</x-ui.button>
                <x-ui.button type="submit" variant="primary">Save</x-ui.button>
            </div>
            </form>
        </div>
</x-ui.modal>

@push('scripts')
<script>
function addFormConfigModal() {
    return {
        showFormTypeSection: false,
        formTypes: [],
        newFormType: '',
        
        addFormType() {
            const type = this.newFormType.trim();
            if (type && !this.formTypes.includes(type)) {
                this.formTypes.push(type);
                this.newFormType = '';
                const input = document.getElementById('formTypeInput');
                if (input) input.focus();
            }
        },
        
        removeFormType(index) {
            this.formTypes.splice(index, 1);
        },
        
        submitAddFormConfig(event) {
            const form = event.target;
            const formData = new FormData(form);
            
            // Add form types
            this.formTypes.forEach(type => {
                formData.append('form_types[]', type);
            });
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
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
                    const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to create form config');
                    Swal.fire('Error!', errorMsg, 'error');
                    return;
                }
                
                Alpine.$data(document.querySelector('[x-data*="formConfigPage"]')).dataTable.ajax.reload();
                window.dispatchEvent(new CustomEvent('close-modal-addformconfig'));
                Swal.fire('Success!', 'Form config saved successfully', 'success');
                form.reset();
                
                // Reset state
                this.formTypes = [];
                this.newFormType = '';
                this.showFormTypeSection = false;
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to create form config');
                Swal.fire('Error!', errorMsg, 'error');
            });
        }
    };
}
</script>
@endpush

