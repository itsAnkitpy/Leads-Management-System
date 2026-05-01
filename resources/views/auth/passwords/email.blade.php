@extends('layouts.app')

@section('content')
<div class="max-w-md w-full mx-auto">
    <!-- Logo/Header -->
    <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/icon.png') }}" alt="Icon" class="h-16 w-16">
        </div>
        <h2 class="text-3xl font-bold text-secondary-900 mb-2">Reset Password</h2>
        <p class="text-secondary-600">Enter your email to receive a password reset link</p>
    </div>

    <!-- Reset Card -->
    <x-ui.card class="shadow-xl">
                    @if (session('status'))
            <x-ui.alert type="success" class="mb-6">
                            {{ session('status') }}
            </x-ui.alert>
                    @endif

        <form method="POST" action="{{ route('password.email') }}" x-data="{ loading: false }" @submit="loading = true">
                        @csrf

            <!-- Email -->
            <x-ui.input
                type="email"
                name="email"
                id="email"
                label="Email Address"
                placeholder="name@example.com"
                :value="old('email')"
                :error="$errors->first('email')"
                required
                autofocus
            />

            <!-- Submit Button -->
            <x-ui.button
                type="submit"
                variant="primary"
                class="w-full"
                x-bind:disabled="loading"
            >
                <span x-show="!loading">Send Reset Link</span>
                <span x-show="loading" style="display: none;">Sending...</span>
            </x-ui.button>

            <!-- Back to Login -->
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-secondary-600 hover:text-primary-600 transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to login
                </a>
            </div>
        </form>
    </x-ui.card>
</div>
@endsection
