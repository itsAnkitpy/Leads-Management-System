@extends('layouts.main')

@section('title', 'Edit Notification Trigger')

@section('content')
<div x-data="notificationTriggerForm()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Edit Notification Trigger</h1>
            <p class="text-sm text-secondary-600">Update trigger configuration for status change notifications</p>
        </div>
        <a href="{{ route('notification-triggers.index') }}" class="text-sm text-secondary-600 hover:text-secondary-900">
            ← Back to Triggers
        </a>
    </div>

    <x-ui.card>
        <form action="{{ route('notification-triggers.update', $notificationTrigger->id) }}" method="POST" @submit.prevent="submitForm">
            @csrf
            @method('PUT')
            @include('masters.notification-triggers.form', ['trigger' => $notificationTrigger])
            
            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-secondary-200">
                <a href="{{ route('notification-triggers.index') }}" class="px-4 py-2 border border-secondary-300 rounded-lg text-secondary-700 hover:bg-secondary-50 transition-colors">
                    Cancel
                </a>
                <x-ui.button type="submit" variant="primary">Update Trigger</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</div>

@push('scripts')
<script>
function notificationTriggerForm() {
    return {
        submitForm(event) {
            // Let the form submit normally
            event.target.submit();
        }
    };
}
</script>
@endpush
@endsection
