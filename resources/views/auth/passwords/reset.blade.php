@extends('layouts.app')

@section('content')
<div class="max-w-md w-full mx-auto">
    <!-- Logo/Header -->
    <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/icon.png') }}" alt="Icon" class="h-16 w-16">
        </div>
        <h2 class="text-3xl font-bold text-secondary-900 mb-2">Reset Password</h2>
        <p class="text-secondary-600">Enter your new password below</p>
    </div>

    <!-- Reset Card -->
    <x-ui.card class="shadow-xl">
        <form method="POST" action="{{ route('password.update') }}" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email -->
            <x-ui.input
                type="email"
                name="email"
                id="email"
                label="Email Address"
                placeholder="name@example.com"
                :value="$email ?? old('email')"
                :error="$errors->first('email')"
                required
                autofocus
            />

            <!-- Password -->
            <x-ui.input
                type="password"
                name="password"
                id="password"
                label="New Password"
                placeholder="At least 8 characters"
                :error="$errors->first('password')"
                required
            />

            <!-- Confirm Password -->
            <x-ui.input
                type="password"
                name="password_confirmation"
                id="password-confirm"
                label="Confirm New Password"
                placeholder="Re-enter your password"
                required
            />

            <!-- Submit Button -->
            <x-ui.button
                type="submit"
                variant="primary"
                class="w-full"
                x-bind:disabled="loading"
            >
                <span x-show="!loading">Reset Password</span>
                <span x-show="loading" style="display: none;">Resetting...</span>
            </x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection
