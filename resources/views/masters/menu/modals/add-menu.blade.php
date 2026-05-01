<x-ui.modal name="addmenu" title="Add New Menu" size="md">
    <form action="{{ route('menu.create') }}" method="POST" @submit.prevent="submitAddMenu">
        @csrf
        
        <div class="space-y-4">
            <x-ui.input 
                name="name" 
                label="Menu Name" 
                placeholder="Enter menu name" 
                required 
            />
            
            <x-ui.input 
                name="master" 
                label="Category" 
                placeholder="Enter category (e.g., master, reports)" 
                required 
            />
            
            <x-ui.input 
                name="path" 
                label="Path" 
                placeholder="Enter route path (e.g., /master/clients)" 
                required 
            />
            
            <x-ui.input 
                name="icon" 
                label="Icon" 
                placeholder="Enter icon class (e.g., bi bi-house)" 
                required 
            />
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
            <x-ui.button type="button" variant="outline" @click="$dispatch('close-modal-addmenu')">Cancel</x-ui.button>
            <x-ui.button type="submit" variant="primary">Save Menu</x-ui.button>
        </div>
    </form>
</x-ui.modal>

@push('scripts')
<script>
function submitAddMenu(event) {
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
            const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Failed to create menu');
            Swal.fire('Error!', errorMsg, 'error');
            return;
        }
        
        Alpine.$data(document.querySelector('[x-data*="menusPage"]')).dataTable.ajax.reload();
        window.dispatchEvent(new CustomEvent('close-modal-addmenu'));
        window.dispatchEvent(new CustomEvent('show-notification', {
            detail: { message: 'Menu added successfully', type: 'success' }
        }));
        form.reset();
    })
    .catch(error => {
        console.error('Error:', error);
        const errorMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Failed to create menu');
        Swal.fire('Error!', errorMsg, 'error');
    });
}
</script>
@endpush

