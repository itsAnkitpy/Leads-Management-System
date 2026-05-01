<x-ui.modal name="editmenu" title="Edit Menu" size="md">
    <div x-data="editMenuModal()">
        <form @submit.prevent="submitEdit" x-show="menu">
            <div class="space-y-4">
                <x-ui.input 
                    x-bind:value="menu?.name"
                    @input="menu.name = $event.target.value"
                    name="name" 
                    label="Menu Name" 
                    placeholder="Enter menu name" 
                    required 
                />
                
                <x-ui.input 
                    x-bind:value="menu?.master"
                    @input="menu.master = $event.target.value"
                    name="master" 
                    label="Category" 
                    placeholder="Enter category (e.g., master, reports)" 
                    required 
                />
                
                <x-ui.input 
                    x-bind:value="menu?.path"
                    @input="menu.path = $event.target.value"
                    name="path" 
                    label="Path" 
                    placeholder="Enter route path (e.g., /master/clients)" 
                    required 
                />
                
                <x-ui.input 
                    x-bind:value="menu?.icon"
                    @input="menu.icon = $event.target.value"
                    name="icon" 
                    label="Icon" 
                    placeholder="Enter icon class (e.g., bi bi-house)" 
                    required 
                />
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <x-ui.button 
                    type="button" 
                    variant="outline" 
                    @click="$dispatch('close-modal-editmenu')"
                >
                    Cancel
                </x-ui.button>
                <x-ui.button type="submit" variant="primary">
                    Update Menu
                </x-ui.button>
            </div>
        </form>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function editMenuModal() {
    return {
        menu: null,
        
        init() {
            window.addEventListener('open-edit-menu', (e) => {
                this.menu = e.detail;
                window.dispatchEvent(new CustomEvent('open-modal-editmenu'));
            });
        },
        
        submitEdit() {
            if (!this.menu || !this.menu.id) {
                Swal.fire('Error!', 'Invalid menu data', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('name', this.menu.name || '');
            formData.append('master', this.menu.master || '');
            formData.append('path', this.menu.path || '');
            formData.append('icon', this.menu.icon || '');

            fetch(`/master/menu/update/${this.menu.id}`, {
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
                    const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to update menu');
                    Swal.fire('Error!', errorMsg, 'error');
                    return;
                }
                
                Swal.fire('Success!', 'Menu updated successfully', 'success');
                window.dispatchEvent(new CustomEvent('close-modal-editmenu'));
                Alpine.$data(document.querySelector('[x-data*="menusPage"]')).dataTable.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to update menu');
                Swal.fire('Error!', errorMsg, 'error');
            });
        }
    };
}
</script>
@endpush

