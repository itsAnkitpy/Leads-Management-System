<x-ui.modal name="addstatus" title="Add New Status" size="md">
    <form action="{{ route('status.create') }}" method="POST" @submit.prevent="submitAddStatus">
        @csrf
        <div class="space-y-4">
            <x-ui.input 
                name="name" 
                label="Name" 
                placeholder="Enter status name" 
                required 
                x-on:input="$event.target.value = $event.target.value.toUpperCase()"
            />
            <x-ui.input type="color" name="color" label="Color" value="#3b82f6" required />
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
            <x-ui.button type="button" variant="outline" @click="$dispatch('close-modal-addstatus')">Cancel</x-ui.button>
            <x-ui.button type="submit" variant="primary">Save</x-ui.button>
        </div>
    </form>
</x-ui.modal>

@push('scripts')
<script>
function submitAddStatus(event) {
    const form = event.target;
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
            const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to create status');
            Swal.fire('Error!', errorMsg, 'error');
            return;
        }
        
        Alpine.$data(document.querySelector('[x-data*="statusPage"]')).dataTable.ajax.reload();
        window.dispatchEvent(new CustomEvent('close-modal-addstatus'));
        window.dispatchEvent(new CustomEvent('show-notification', {
            detail: { message: 'Status added successfully', type: 'success' }
        }));
        form.reset();
    })
    .catch(error => {
        console.error('Error:', error);
        const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to create status');
        Swal.fire('Error!', errorMsg, 'error');
    });
}
</script>
@endpush

