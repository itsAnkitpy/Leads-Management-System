<div class="space-y-6">
    <div>
        <label for="status_id" class="block text-sm font-medium text-secondary-700 mb-2">
            Status <span class="text-danger-500">*</span>
        </label>
        <select name="status_id" id="status_id" required class="form-input w-full">
            <option value="" selected disabled>Select a status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}" {{ (isset($notificationTrigger) && $notificationTrigger->status_id == $status->id) || (isset($trigger) && $trigger->status_id == $status->id) || old('status_id') == $status->id ? 'selected' : '' }}>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
        @error('status_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="template_id" class="block text-sm font-medium text-secondary-700 mb-2">
            Notification Template <span class="text-danger-500">*</span>
        </label>
        <select name="template_id" id="template_id" required class="form-input w-full">
            <option value="" selected disabled>Select a template</option>
            @foreach ($templates as $template)
                <option value="{{ $template->id }}" {{ (isset($notificationTrigger) && $notificationTrigger->template_id == $template->id) || (isset($trigger) && $trigger->template_id == $template->id) || old('template_id') == $template->id ? 'selected' : '' }}>
                    {{ $template->name }} ({{ ucfirst($template->type) }})
                </option>
            @endforeach
        </select>
        @error('template_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
