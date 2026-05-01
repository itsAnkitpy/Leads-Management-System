@extends('layouts.main')

@section('title', 'Bulk WhatsApp Messaging')

@section('content')
<div x-data="bulkWhatsappPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Bulk WhatsApp Sender</h1>
            <p class="text-sm text-secondary-600">Send WhatsApp messages to multiple leads and phone numbers</p>
        </div>
        <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
            VIEW WHATSAPP LOG HISTORY
        </a>
    </div>

    <x-ui.card>
        <form action="{{ route('bulk-whatsapp.send') }}" method="POST" id="bulk-whatsapp-form" @submit.prevent="submitForm">
            @csrf
            <!-- Hidden fields for submission -->
            <input type="hidden" name="selected_lead_ids" id="selected_lead_ids">
            <input type="hidden" name="processed_numbers" id="processed_numbers">

            <div class="space-y-6">
                {{-- Select Template --}}
                <div>
                    <label for="template_id" class="block text-sm font-medium text-secondary-700 mb-2">
                        Select Template <span class="text-danger-500">*</span>
                    </label>
                    <select name="template_id" id="template_id" x-model="selectedTemplate" required class="form-input w-full">
                        <option value="" disabled selected>Select a Template</option>
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Select Existing Leads Button --}}
                <div>
                    <label class="block text-sm font-medium text-secondary-700 mb-2">Select Existing Leads</label>
                    <x-ui.button 
                        type="button" 
                        variant="outline"
                        @click="$dispatch('open-modal-selectleads')"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Select from Existing Leads
                    </x-ui.button>
                </div>

                {{-- Paste Multiple Numbers --}}
                <div>
                    <label for="pasted_numbers" class="block text-sm font-medium text-secondary-700 mb-2">Or Paste Multiple Numbers Here</label>
                    <textarea 
                        name="pasted_numbers" 
                        id="pasted_numbers" 
                        x-model="pastedNumbers"
                        @blur="processPastedNumbers()"
                        rows="4" 
                        placeholder="Paste/write numbers here, separated by commas, spaces, or new lines"
                        class="form-input w-full"
                    ></textarea>
                    <p class="mt-1 text-xs text-secondary-500">Separate numbers by commas, spaces, or new lines</p>
                </div>

                {{-- Invalid Numbers Display --}}
                <div x-show="invalidNumbers.size > 0" x-transition>
                    <label class="block text-sm font-medium text-secondary-700 mb-2">Invalid Numbers</label>
                    <div class="p-4 bg-red-50 border border-red-200 rounded-lg min-h-[80px]">
                        <div class="flex flex-wrap gap-2">
                            <template x-for="number in Array.from(invalidNumbers)" :key="number">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-300">
                                    <span x-text="number"></span>
                                    <button 
                                        type="button" 
                                        @click="removeInvalidNumber(number)"
                                        class="ml-2 text-red-600 hover:text-red-800"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </span>
                            </template>
                        </div>
                    </div>
                    <button 
                        type="button" 
                        @click="clearInvalidNumbers()"
                        class="mt-2 text-sm text-red-600 hover:text-red-700"
                    >
                        Clear Invalid Numbers
                    </button>
                </div>

                {{-- Added Phone Numbers Display --}}
                <div>
                    <label class="block text-sm font-medium text-secondary-700 mb-2">Added Phone Numbers</label>
                    <div class="p-4 bg-secondary-50 border border-secondary-200 rounded-lg min-h-[80px]">
                        <div x-show="selectedLeads.size === 0 && addedNumbers.size === 0" class="text-sm text-secondary-500">
                            No phone numbers added yet
                        </div>
                        <div x-show="selectedLeads.size > 0 || addedNumbers.size > 0" class="flex flex-wrap gap-2">
                            <!-- Lead Pills -->
                            <template x-for="[id, text] in Array.from(selectedLeads.entries())" :key="`lead-${id}`">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-300">
                                    <span x-text="text"></span>
                                    <button 
                                        type="button" 
                                        @click="removeLead(id)"
                                        class="ml-2 text-blue-600 hover:text-blue-800"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </span>
                            </template>
                            <!-- Number Pills -->
                            <template x-for="number in Array.from(addedNumbers)" :key="`number-${number}`">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-300">
                                    <span x-text="`+${number}`"></span>
                                    <button 
                                        type="button" 
                                        @click="removeNumber(number)"
                                        class="ml-2 text-green-600 hover:text-green-800"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6 pt-6 border-t border-secondary-200">
                <button 
                    type="submit" 
                    :disabled="isSubmitting"
                    class="px-4 py-2 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span x-show="!isSubmitting">SEND MESSAGES</span>
                    <span x-show="isSubmitting">Sending...</span>
                </button>
            </div>
        </form>
    </x-ui.card>

    @include('masters.bulk-whatsapp.modals.select-leads')
</div>

@push('scripts')
<script>
function bulkWhatsappPage() {
    return {
        selectedTemplate: '',
        pastedNumbers: '',
        selectedLeads: new Map(),
        addedNumbers: new Set(),
        invalidNumbers: new Set(),
        isSubmitting: false,
        leadsData: @json($leads->mapWithKeys(function ($lead) {
            return [$lead->id => $lead->name . ' (' . $lead->contact . ')'];
        })),
        
        init() {
            window.addEventListener('leads-selected', (e) => {
                const leadIds = e.detail.leadIds || [];
                leadIds.forEach(id => {
                    if (!this.selectedLeads.has(id) && this.leadsData[id]) {
                        this.selectedLeads.set(id, this.leadsData[id]);
                    }
                });
            });
        },
        
        processPastedNumbers() {
            if (!this.pastedNumbers.trim()) return;
            
            const numbers = this.pastedNumbers.split(/[,\s\n]+/).filter(num => num.trim() !== '');
            
            numbers.forEach(number => {
                const cleanNumber = number.trim().replace(/\D/g, '');
                
                if (this.isValidNumber(cleanNumber)) {
                    this.addedNumbers.add(cleanNumber);
                } else if (cleanNumber !== '') {
                    this.invalidNumbers.add(cleanNumber);
                }
            });
            
            this.pastedNumbers = '';
        },
        
        isValidNumber(number) {
            return /^\d{10}$/.test(number);
        },
        
        removeLead(id) {
            this.selectedLeads.delete(id);
            // Uncheck in modal if it exists
            const checkbox = document.getElementById(`lead-${id}`);
            if (checkbox) checkbox.checked = false;
        },
        
        removeNumber(number) {
            this.addedNumbers.delete(number);
        },
        
        removeInvalidNumber(number) {
            this.invalidNumbers.delete(number);
        },
        
        clearInvalidNumbers() {
            this.invalidNumbers.clear();
        },
        
        submitForm(event) {
            event.preventDefault();
            
            // Process any pending numbers
            this.processPastedNumbers();
            
            if (!this.selectedTemplate) {
                Swal.fire('Error!', 'Please select a template.', 'error');
                return;
            }
            
            if (this.selectedLeads.size === 0 && this.addedNumbers.size === 0) {
                Swal.fire('Error!', 'Please add at least one recipient.', 'error');
                return;
            }
            
            this.isSubmitting = true;
            
            // Update hidden inputs
            document.getElementById('selected_lead_ids').value = JSON.stringify(Array.from(this.selectedLeads.keys()));
            document.getElementById('processed_numbers').value = JSON.stringify(Array.from(this.addedNumbers));
            
            // Submit the form
            event.target.submit();
        }
    };
}
</script>
@endpush
@endsection
