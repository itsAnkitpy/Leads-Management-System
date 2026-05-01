<x-ui.modal name="addrole" title="Add New Role" size="md">
    <form action="{{ route('roles.create') }}" method="POST" @submit.prevent="submitAddRole">
        @csrf
        @php
            // Get client_id from user or session (for admin users)
            $clientId = auth()->user()->client_id ?? session('client_id');
        @endphp
        <input type="hidden" name="client_id" value="{{ $clientId }}" id="roleClientId" />
        
        <x-ui.input 
            name="name" 
            label="Role Name" 
            placeholder="Enter role name" 
            required 
            x-on:input="$event.target.value = $event.target.value.toUpperCase()"
        />

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
            <x-ui.button type="button" variant="outline" @click="$dispatch('close-modal-addrole')">Cancel</x-ui.button>
            <x-ui.button type="submit" variant="primary">Save</x-ui.button>
        </div>
    </form>
</x-ui.modal>

@push('scripts')
<script>
function submitAddRole(event) {
    const form = event.target;
    
    // Ensure client_id is set
    const clientIdInput = form.querySelector('[name="client_id"]');
    if (!clientIdInput || !clientIdInput.value) {
        Swal.fire('Error!', 'Client ID is required. Please select a client first.', 'error');
        return;
    }
    
    const formData = new FormData(form);
    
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
            const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to create role');
            Swal.fire('Error!', errorMsg, 'error');
            return;
        }
        
        Alpine.$data(document.querySelector('[x-data*="rolesPage"]')).dataTable.ajax.reload();
        window.dispatchEvent(new CustomEvent('close-modal-addrole'));
        window.dispatchEvent(new CustomEvent('show-notification', {
            detail: { message: 'Role added successfully', type: 'success' }
        }));
        form.reset();
    })
    .catch(error => {
        console.error('Error:', error);
        const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to create role');
        Swal.fire('Error!', errorMsg, 'error');
    });
}
</script>
@endpush

