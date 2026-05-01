<x-ui.modal name="addUser" title="Add New User" size="lg">
    <form 
        id="addUserForm" 
        action="{{ route('users.create') }}" 
        method="POST"
        x-data="{ loading: false }"
        @submit.prevent="submitAddUser"
    >
        @csrf
        
        <div class="space-y-4">
            <x-ui.input
                name="name"
                label="Full Name"
                placeholder="Enter user name"
                required
            />

            <x-ui.input
                type="email"
                name="email"
                label="Email Address"
                placeholder="Enter email"
                required
            />

            <x-ui.input
                name="phone"
                label="Phone"
                placeholder="Enter phone number (10 digits)"
                required
                pattern="[0-9]{10}"
            />

            <x-ui.input
                type="password"
                name="password"
                label="Password"
                placeholder="Enter password"
                required
            />

            <x-ui.select
                name="role_id"
                label="Role"
                placeholder="Select role"
                :options="collect($roles ?? [])->pluck('name', 'id')->toArray()"
                required
            />

            {{-- Client field will be added when needed --}}
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
            <x-ui.button 
                type="button" 
                variant="outline" 
                @click="$dispatch('close-modal-adduser')"
            >
                Cancel
            </x-ui.button>
            <x-ui.button 
                type="submit" 
                variant="primary"
                x-bind:disabled="loading"
            >
                <span x-show="!loading">Add User</span>
                <span x-show="loading" x-cloak>Adding...</span>
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>

@push('scripts')
<script>
function submitAddUser(event) {
    const form = event.target;
    const formData = new FormData(form);
    const alpineData = Alpine.$data(form);
    
    // Set loading state
    alpineData.loading = true;
    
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
            // Reload users table
            const usersPage = document.querySelector('[x-data*="usersPage"]');
            if (usersPage) {
                Alpine.$data(usersPage).loadUsers();
            }
            
            // Close modal
            window.dispatchEvent(new CustomEvent('close-modal-adduser'));
            
            // Show success notification
            window.dispatchEvent(new CustomEvent('show-notification', {
                detail: { message: data.message || 'User added successfully', type: 'success' }
            }));
            
            // Reset form
            form.reset();
        } else {
            throw new Error(data.message || 'Error adding user');
        }
    })
    .catch(error => {
        window.dispatchEvent(new CustomEvent('show-notification', {
            detail: { message: error.message || 'Failed to add user. Please try again.', type: 'error' }
        }));
    })
    .finally(() => {
        // Reset loading state
        alpineData.loading = false;
    });
}
</script>
@endpush

