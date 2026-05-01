<x-ui.modal name="editrole" title="Edit Role" size="md">
    <div x-data="editRoleModal()">
        <form @submit.prevent="submitEdit" x-show="role">
            <input type="hidden" name="client_id" x-bind:value="role?.client_id" />
            
            <x-ui.input 
                x-bind:value="role?.name"
                @input="role.name = $event.target.value.toUpperCase()"
                name="name" 
                label="Role Name" 
                placeholder="Enter role name" 
                required 
            />

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <x-ui.button 
                    type="button" 
                    variant="outline" 
                    @click="$dispatch('close-modal-editrole')"
                >
                    Cancel
                </x-ui.button>
                <x-ui.button type="submit" variant="primary">
                    Update Role
                </x-ui.button>
            </div>
        </form>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function editRoleModal() {
    return {
        role: null,
        
        init() {
            window.addEventListener('open-edit-role', (e) => {
                this.role = e.detail;
                window.dispatchEvent(new CustomEvent('open-modal-editrole'));
            });
        },
        
        submitEdit() {
            if (!this.role || !this.role.id) {
                Swal.fire('Error!', 'Invalid role data', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('name', this.role.name);

            fetch(`/master/roles/update/${this.role.id}`, {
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
                Swal.fire('Success!', 'Role updated successfully', 'success');
                window.dispatchEvent(new CustomEvent('close-modal-editrole'));
                Alpine.$data(document.querySelector('[x-data*="rolesPage"]')).dataTable.ajax.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'Failed to update role', 'error');
            });
        }
    };
}
</script>
@endpush

