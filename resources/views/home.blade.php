@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div x-data="dashboard()">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-secondary-900 mb-2">
            Welcome back, {{ auth()->user()->name }}! 👋
        </h1>
        <p class="text-secondary-600">Here's what's happening with your leads today.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Leads -->
        <x-ui.card class="hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600 mb-1">Total Leads</p>
                    <h3 class="text-3xl font-bold text-secondary-900" x-text="stats.totalLeads">0</h3>
                    <p class="text-xs text-success-600 mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        <span x-show="stats.totalLeads > 0">+12% from last month</span>
                    </p>
                </div>
                <div class="p-3 bg-primary-100 rounded-full">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </x-ui.card>

        <!-- New Leads -->
        <x-ui.card class="hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600 mb-1">New Leads</p>
                    <h3 class="text-3xl font-bold text-secondary-900" x-text="stats.newLeads">0</h3>
                    <p class="text-xs text-secondary-500 mt-2">Today</p>
                </div>
                <div class="p-3 bg-success-100 rounded-full">
                    <svg class="w-8 h-8 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
            </div>
        </x-ui.card>

        <!-- Active Leads -->
        <x-ui.card class="hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600 mb-1">Active Leads</p>
                    <h3 class="text-3xl font-bold text-secondary-900" x-text="stats.activeLeads">0</h3>
                    <p class="text-xs text-warning-600 mt-2">In progress</p>
                </div>
                <div class="p-3 bg-warning-100 rounded-full">
                    <svg class="w-8 h-8 text-warning-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>
        </x-ui.card>

        <!-- Converted -->
        <x-ui.card class="hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600 mb-1">Converted</p>
                    <h3 class="text-3xl font-bold text-secondary-900" x-text="stats.convertedLeads">0</h3>
                    <p class="text-xs text-success-600 mt-2">This month</p>
                </div>
                <div class="p-3 bg-success-100 rounded-full">
                    <svg class="w-8 h-8 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </x-ui.card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Quick Actions -->
        <x-ui.card class="lg:col-span-1">
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-secondary-900">Quick Actions</h3>
            </x-slot>

            <div class="space-y-3">
                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-primary-50 transition-colors group">
                    <div class="p-2 bg-primary-100 rounded-lg group-hover:bg-primary-200 transition-colors">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-secondary-700 group-hover:text-primary-700">Add New Lead</span>
                </a>

                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-secondary-50 transition-colors group">
                    <div class="p-2 bg-secondary-100 rounded-lg group-hover:bg-secondary-200 transition-colors">
                        <svg class="w-5 h-5 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-secondary-700 group-hover:text-secondary-900">View All Leads</span>
                </a>

                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-secondary-50 transition-colors group">
                    <div class="p-2 bg-secondary-100 rounded-lg group-hover:bg-secondary-200 transition-colors">
                        <svg class="w-5 h-5 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-secondary-700 group-hover:text-secondary-900">View Reports</span>
                </a>

                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-secondary-50 transition-colors group">
                    <div class="p-2 bg-secondary-100 rounded-lg group-hover:bg-secondary-200 transition-colors">
                        <svg class="w-5 h-5 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-secondary-700 group-hover:text-secondary-900">Settings</span>
                </a>
            </div>
        </x-ui.card>

        <!-- Recent Activity -->
        <x-ui.card class="lg:col-span-2">
            <x-slot name="header">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-secondary-900">Recent Activity</h3>
                    <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View All</a>
                </div>
            </x-slot>

            <div class="space-y-4" x-show="!loading">
                <template x-if="recentActivity.length === 0">
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-secondary-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-secondary-500">No recent activity yet</p>
                        <p class="text-sm text-secondary-400 mt-1">Start by adding your first lead!</p>
                    </div>
                </template>

                <template x-for="activity in recentActivity" :key="activity.id">
                    <div class="flex items-start p-3 rounded-lg hover:bg-secondary-50 transition-colors">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                                <span class="text-primary-700 font-semibold text-sm" x-text="activity.initials"></span>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm text-secondary-900" x-html="activity.message"></p>
                            <p class="text-xs text-secondary-500 mt-1" x-text="activity.time"></p>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="loading" class="py-8">
                <x-ui.loading text="Loading activity..." />
            </div>
        </x-ui.card>
    </div>

    <!-- Status Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-ui.card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-secondary-900">Lead Status Distribution</h3>
            </x-slot>

            <div class="space-y-4">
                <template x-for="status in statusDistribution" :key="status.name">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-secondary-700" x-text="status.name"></span>
                            <span class="text-sm font-semibold text-secondary-900" x-text="status.count"></span>
                        </div>
                        <div class="w-full bg-secondary-200 rounded-full h-2">
                            <div 
                                class="h-2 rounded-full transition-all duration-500"
                                :class="status.color"
                                :style="`width: ${status.percentage}%`"
                            ></div>
                        </div>
                    </div>
                </template>
            </div>
        </x-ui.card>

        <x-ui.card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-secondary-900">System Information</h3>
            </x-slot>

            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-secondary-100">
                    <span class="text-sm text-secondary-600">User Role</span>
                    <x-ui.badge type="primary">{{ auth()->user()->role->name ?? 'User' }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-secondary-100">
                    <span class="text-sm text-secondary-600">Email</span>
                    <span class="text-sm font-medium text-secondary-900">{{ auth()->user()->email }}</span>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-secondary-100">
                    <span class="text-sm text-secondary-600">Last Login</span>
                    <span class="text-sm font-medium text-secondary-900">{{ now()->format('M d, Y h:i A') }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-sm text-secondary-600">Account Status</span>
                    <x-ui.badge type="success">Active</x-ui.badge>
                </div>
            </div>
        </x-ui.card>
    </div>
</div>

@push('scripts')
<script>
function dashboard() {
    return {
        loading: false,
        stats: {
            totalLeads: 0,
            newLeads: 0,
            activeLeads: 0,
            convertedLeads: 0
        },
        recentActivity: [],
        statusDistribution: [],

        async init() {
            await this.loadStats();
            this.generateMockActivity();
            this.generateMockStatusDistribution();
        },

        async loadStats() {
            // This would fetch real data from your API
            // For now, using mock data
            this.stats = {
                totalLeads: 247,
                newLeads: 12,
                activeLeads: 45,
                convertedLeads: 28
            };
        },

        generateMockActivity() {
            // Mock data - replace with real API call
            this.recentActivity = [
                {
                    id: 1,
                    initials: 'JD',
                    message: '<strong>John Doe</strong> added a new lead',
                    time: '5 minutes ago'
                },
                {
                    id: 2,
                    initials: 'SM',
                    message: '<strong>Sarah Miller</strong> updated lead status to "Contacted"',
                    time: '1 hour ago'
                },
                {
                    id: 3,
                    initials: 'RJ',
                    message: '<strong>Robert Johnson</strong> converted a lead',
                    time: '2 hours ago'
                }
            ];
        },

        generateMockStatusDistribution() {
            // Mock data - replace with real API call
            this.statusDistribution = [
                { name: 'New', count: 45, percentage: 35, color: 'bg-primary-500' },
                { name: 'Contacted', count: 32, percentage: 25, color: 'bg-warning-500' },
                { name: 'Qualified', count: 28, percentage: 22, color: 'bg-success-500' },
                { name: 'Converted', count: 23, percentage: 18, color: 'bg-success-600' }
            ];
        }
    };
}
</script>
@endpush
@endsection
