<x-ui.modal name="edituser" title="Edit User" size="lg">
    <div x-data="editUserModal()">
        <template x-if="user">
            <form :action="`{{ url('/master/users/update') }}/${user.id}`" method="POST" @submit.prevent="submitEditUser">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <x-ui.input
                        x-model="user.name"
                        name="name"
                        label="Full Name"
                        placeholder="Enter full name"
                        required
                    />
                    
                    <x-ui.input
                        x-model="user.email"
                        type="email"
                        name="email"
                        label="Email Address"
                        placeholder="Enter email"
                        required
                    />
                    
                    <x-ui.input
                        x-model="user.phone"
                        name="phone"
                        label="Phone"
                        placeholder="Enter phone number (10 digits)"
                        required
                        pattern="[0-9]{10}"
                    />
                    
                    <div class="mb-4">
                        <label for="role_id" class="form-label">
                            Role
                            <span class="text-danger-500">*</span>
                        </label>
                        <select
                            id="role_id"
                            name="role_id"
                            x-model="user.role_id"
                            required
                            class="form-input"
                        >
                            <option value="">Select Role</option>
                            @foreach($roles ?? [] as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <x-ui.input
                        type="password"
                        name="password"
                        label="Password (Leave blank to keep current)"
                        placeholder="Enter new password"
                        minlength="6"
                    />
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <x-ui.button 
                        type="button" 
                        variant="outline" 
                        @click="$dispatch('close-modal-edituser')"
                    >
                        Cancel
                    </x-ui.button>
                    <x-ui.button type="submit" variant="primary">
                        Update User
                    </x-ui.button>
                </div>
            </form>
        </template>
        <template x-if="!user">
            <p class="text-center text-secondary-500 py-4">Loading...</p>
        </template>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function editUserModal() {
    return {
        user: null,
        
        init() {
            // Listen for edit user event from the table
            window.addEventListener('open-modal-edituser', (e) => {
                if (e.detail && e.detail.user) {
                    this.user = e.detail.user;
                }
            });
        },
        
        submitEditUser(event) {
            const form = event.target;
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || `Server error: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    Swal.fire('Success!', data.message || 'User updated successfully.', 'success');
                    this.$dispatch('close-modal-edituser');
                    
                    // Reload users table
                    const usersPage = document.querySelector('[x-data*="usersPage"]');
                    if (usersPage) {
                        Alpine.$data(usersPage).loadUsers();
                    }
                } else {
                    throw new Error(data.message || 'Failed to update user');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', error.message || 'Failed to update user.', 'error');
            });
        }
    };
}
</script>
@endpush

