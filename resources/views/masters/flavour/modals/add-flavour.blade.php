<x-ui.modal name="addflavour" title="Add New Flavour" size="md">
    <form action="{{ route('flavour.create') }}" method="POST" @submit.prevent="submitAddFlavour">
        @csrf
        <div class="space-y-4">
            <x-ui.input name="name" label="Name" placeholder="Enter flavour name" required />
            <x-ui.input name="code" label="Code" placeholder="Enter flavour code" />
            <x-ui.textarea name="description" label="Description" placeholder="Enter description" rows="3" />
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
            <x-ui.button type="button" variant="outline" @click="$dispatch('close-modal-addflavour')">Cancel</x-ui.button>
            <x-ui.button type="submit" variant="primary">Save</x-ui.button>
        </div>
    </form>
</x-ui.modal>

@push('scripts')
<script>
function submitAddFlavour(event) {
    event.preventDefault();
    const form = event.target;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Disable submit button
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="inline-block animate-spin rounded-full h-4 w-4 border-b-2 border-white"></span> Saving...';
    
    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 
            'X-CSRF-TOKEN': '{{ csrf_token() }}', 
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.message || 'Failed to create flavour');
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
            window.dispatchEvent(new CustomEvent('close-modal-addflavour'));
            
            // Show success notification
            window.dispatchEvent(new CustomEvent('show-notification', {
                detail: { message: data.message || 'Flavour added successfully', type: 'success' }
            }));
            
            // Reset form
            form.reset();
        } else {
            throw new Error(data.message || 'Failed to create flavour');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: error.message || 'Failed to create flavour. Please try again.',
        });
    })
    .finally(() => {
        // Re-enable submit button
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    });
}
</script>
@endpush

