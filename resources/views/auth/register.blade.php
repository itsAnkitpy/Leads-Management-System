@extends('layouts.app')

@section('content')
<div class="max-w-md w-full mx-auto">
    <!-- Logo/Header -->
    <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/icon.png') }}" alt="Icon" class="h-16 w-16">
                            </div>
        <h2 class="text-3xl font-bold text-secondary-900 mb-2">Create Account</h2>
        <p class="text-secondary-600">Get started with your free account</p>
                        </div>

    <!-- Register Card -->
    <x-ui.card class="shadow-xl">
        <form method="POST" action="{{ route('register') }}" x-data="{ loading: false }" @submit="loading = true">
            @csrf

            <!-- Name -->
            <x-ui.input
                type="text"
                name="name"
                id="name"
                label="Full Name"
                placeholder="John Doe"
                :value="old('name')"
                :error="$errors->first('name')"
                required
                autofocus
            />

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
            />

            <!-- Password -->
            <x-ui.input
                type="password"
                name="password"
                id="password"
                label="Password"
                placeholder="At least 8 characters"
                :error="$errors->first('password')"
                helpText="Must be at least 8 characters long"
                required
            />

            <!-- Confirm Password -->
            <x-ui.input
                type="password"
                name="password_confirmation"
                id="password-confirm"
                label="Confirm Password"
                placeholder="Re-enter your password"
                required
            />

            <!-- Terms & Conditions -->
            <div class="mb-6">
                <label class="flex items-start">
                    <input
                        type="checkbox"
                        name="terms"
                        id="terms"
                        class="w-4 h-4 mt-1 rounded border-secondary-300 text-primary-600 focus:ring-primary-500"
                        required
                    >
                    <span class="ml-2 text-sm text-secondary-700">
                        I agree to the
                        <a href="#" class="text-primary-600 hover:text-primary-700">Terms of Service</a>
                        and
                        <a href="#" class="text-primary-600 hover:text-primary-700">Privacy Policy</a>
                                    </span>
                </label>
                        </div>

            <!-- Submit Button -->
            <x-ui.button
                type="submit"
                variant="primary"
                class="w-full"
                x-bind:disabled="loading"
            >
                <span x-show="!loading">Create Account</span>
                <span x-show="loading" style="display: none;">Creating account...</span>
            </x-ui.button>

            <!-- Login Link -->
            <div class="mt-6 text-center text-sm text-secondary-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-primary-600 hover:text-primary-700 transition-colors">
                    Sign in
                </a>
            </div>
        </form>
    </x-ui.card>
</div>
@endsection
