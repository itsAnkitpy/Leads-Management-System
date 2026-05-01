<x-ui.modal name="addclient" title="Add New Client" size="xl">
    <form action="{{ route('clients.create') }}" method="POST" @submit.prevent="submitAddClient" x-init="
        setTimeout(() => {
            ['gst_number', 'tin_number', 'pan_number'].forEach(name => {
                const field = $el.querySelector(`[name='${name}']`);
                if (field) {
                    field.addEventListener('input', (e) => {
                        e.target.value = e.target.value.toUpperCase();
                    });
                }
            });
        }, 100);
    ">
        @csrf
        
        <!-- Basic Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <x-ui.input name="name" label="Name" placeholder="Enter client name" required />
            <x-ui.input type="email" name="email" label="Email" placeholder="Enter email" required />
            <x-ui.input name="phone" label="Phone" placeholder="Enter phone number (10 digits)" required pattern="[0-9]{10}" />
            <x-ui.input type="password" name="password" label="Password" placeholder="Enter password" required minlength="6" />
        </div>

        <!-- Address Information -->
        <h4 class="text-md font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">Address Details</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="md:col-span-2">
                <x-ui.input name="address" label="Address" placeholder="Enter full address" required />
            </div>
            <x-ui.input name="city" label="City" placeholder="Enter city" required />
            <x-ui.input name="state" label="State" placeholder="Enter state" required />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <x-ui.input name="country" label="Country" placeholder="Enter country" required />
            <x-ui.input name="pin_code" label="Pin Code" placeholder="Enter pin code" required maxlength="10" pattern="^[0-9]{1,10}$" />
        </div>

        <!-- Tax Information -->
        <h4 class="text-md font-semibold text-secondary-900 mb-3 pb-2 border-b border-secondary-200">Tax Details</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-ui.input name="gst_number" label="GST Number" placeholder="Enter GST number" required maxlength="15" />
            <x-ui.input name="tin_number" label="TIN Number" placeholder="Enter TIN number" required />
            <x-ui.input name="pan_number" label="PAN Number" placeholder="Enter PAN number" required maxlength="10" />
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
            <x-ui.button type="button" variant="outline" @click="$dispatch('close-modal-addclient')">Cancel</x-ui.button>
            <x-ui.button type="submit" variant="primary">Save Client</x-ui.button>
        </div>
    </form>
</x-ui.modal>

@push('scripts')
<script>
function submitAddClient(event) {
    const form = event.target;
    
    // Ensure tax fields are uppercase before submission
    ['gst_number', 'tin_number', 'pan_number'].forEach(name => {
        const field = form.querySelector(`[name="${name}"]`);
        if (field) field.value = field.value.toUpperCase();
    });
    
    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        Alpine.$data(document.querySelector('[x-data*="clientsPage"]')).dataTable.ajax.reload();
        window.dispatchEvent(new CustomEvent('close-modal-addclient'));
        window.dispatchEvent(new CustomEvent('show-notification', {
            detail: { message: 'Client added successfully', type: 'success' }
        }));
        form.reset();
    });
}
</script>
@endpush

