@extends('layouts.main')

@section('title', 'Edit Notification Template')

@section('content')
<div x-data="notificationTemplateForm()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Edit Notification Template</h1>
            <p class="text-sm text-secondary-600">Update email or WhatsApp notification template</p>
        </div>
        <a href="{{ route('notification-templates.index') }}" class="text-sm text-secondary-600 hover:text-secondary-900">
            ← Back to Templates
        </a>
    </div>

    <x-ui.card>
        <form action="{{ route('notification-templates.update', $notificationTemplate) }}" method="POST" @submit.prevent="submitForm">
            @csrf
            @method('PUT')
            @include('masters.notification-templates.form')
            
            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <a href="{{ route('notification-templates.index') }}" class="px-4 py-2 border border-secondary-300 rounded-lg text-secondary-700 hover:bg-secondary-50 transition-colors">
                    Cancel
                </a>
                <x-ui.button type="submit" variant="primary">Update Template</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</div>

@push('scripts')
<script>
function notificationTemplateForm() {
    return {
        submitForm(event) {
            // Let the form submit normally for now
            // We can add AJAX submission later if needed
            event.target.submit();
        }
    };
}
</script>
@endpush
@endsection
