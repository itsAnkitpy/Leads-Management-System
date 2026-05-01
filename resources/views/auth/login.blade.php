@extends('layouts.app')

@section('content')
<div class="max-w-md w-full mx-auto">
    <!-- Logo/Header -->
    <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/icon.png') }}" alt="Icon" class="h-16 w-16">
                            </div>
        <h2 class="text-3xl font-bold text-secondary-900 mb-2">Welcome Back</h2>
        <p class="text-secondary-600">Sign in to your account to continue</p>
                    </div>

    <!-- Login Card -->
    <x-ui.card class="shadow-xl">
        <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true">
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

            <!-- Password -->
            <x-ui.input
                type="password"
                name="password"
                id="password"
                label="Password"
                placeholder="Enter your password"
                :error="$errors->first('password')"
                required
            />

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        class="w-4 h-4 rounded border-secondary-300 text-primary-600 focus:ring-primary-500"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span class="ml-2 text-sm text-secondary-700">Remember me</span>
                        </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-700 transition-colors">
                        Forgot password?
                    </a>
                @endif
                    </div>

            <!-- Submit Button -->
            <x-ui.button
                type="submit"
                variant="primary"
                class="w-full"
                x-bind:disabled="loading"
            >
                <span x-show="!loading">Sign In</span>
                <span x-show="loading" style="display: none;">Signing in...</span>
            </x-ui.button>

            <!-- Register Link -->
            @if (Route::has('register'))
                <div class="mt-6 text-center text-sm text-secondary-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-medium text-primary-600 hover:text-primary-700 transition-colors">
                        Sign up
                            </a>
                        </div>
                    @endif
                </form>
    </x-ui.card>

    <!-- Footer Text -->
    <p class="mt-8 text-center text-xs text-secondary-500">
        By signing in, you agree to our
        <a href="#" class="text-primary-600 hover:text-primary-700">Terms of Service</a>
        and
        <a href="#" class="text-primary-600 hover:text-primary-700">Privacy Policy</a>
    </p>
</div>
@endsection
