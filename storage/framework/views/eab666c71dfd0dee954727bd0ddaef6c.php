<header class="bg-white border-b border-secondary-200 h-16 flex items-center px-6 shadow-sm z-30">
    <div class="flex items-center justify-between w-full">
        <!-- Left Side: Mobile Menu Toggle -->
        <div class="flex items-center">
            <button
                @click="$store.sidebar.mobileOpen = true"
                class="md:hidden p-2 text-secondary-600 hover:bg-secondary-50 rounded-lg transition-colors"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Right Side: Client Selector & User Menu -->
        <div class="flex items-center space-x-4 ml-auto">
            <!-- Client Selector (for super admin) -->
            <?php if(auth()->user()->role_id == 1): ?>
                <div x-data="clientSelector()" class="relative">
                    <input type="hidden" id="clientIdAtHeader" value="<?php echo e(auth()->user()->id); ?>"/>
                    <select
                        x-model="selectedClient"
                        @change="handleClientChange($event.target.value)"
                        class="form-input text-sm py-2 pr-10"
                    >
                        <option value="" disabled selected>Choose Client</option>
                        <template x-for="client in clients" :key="client.code">
                            <option :value="client.code" x-text="client.name"></option>
                        </template>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Divider -->
            <div class="hidden sm:block h-6 w-px bg-secondary-300"></div>

            <!-- User Dropdown -->
            <?php if (isset($component)) { $__componentOriginaleea726fa4f84deb9f7684b50bdd6328c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleea726fa4f84deb9f7684b50bdd6328c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.dropdown','data' => ['align' => 'right','width' => '56']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'right','width' => '56']); ?>
                 <?php $__env->slot('trigger', null, []); ?> 
                    <button class="flex items-center space-x-2 text-secondary-700 hover:text-secondary-900 transition-colors">
                        <div class="flex items-center space-x-2">
                            <div class="hidden lg:block text-right">
                                <p class="text-sm font-medium"><?php echo e(auth()->user()->name); ?></p>
                                <p class="text-xs text-secondary-500"><?php echo e(auth()->user()->email); ?></p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                                <span class="text-primary-700 font-semibold text-sm">
                                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

                                </span>
                            </div>
                        </div>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                 <?php $__env->endSlot(); ?>

                <!-- Dropdown Content -->
                <div class="py-1">
                    <div class="px-4 py-3 border-b border-secondary-200">
                        <p class="text-sm font-medium text-secondary-900"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-xs text-secondary-500"><?php echo e(auth()->user()->email); ?></p>
                    </div>
                    
                    <?php if (isset($component)) { $__componentOriginalbac3423f24c62a1b80ce31a377ac7b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.dropdown-link','data' => ['href' => '#','class' => 'lg:hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => '#','class' => 'lg:hidden']); ?>
                         <?php $__env->slot('icon', null, []); ?> 
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                         <?php $__env->endSlot(); ?>
                        Profile
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66)): ?>
<?php $attributes = $__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66; ?>
<?php unset($__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbac3423f24c62a1b80ce31a377ac7b66)): ?>
<?php $component = $__componentOriginalbac3423f24c62a1b80ce31a377ac7b66; ?>
<?php unset($__componentOriginalbac3423f24c62a1b80ce31a377ac7b66); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginalbac3423f24c62a1b80ce31a377ac7b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.dropdown-link','data' => ['href' => '#','class' => 'lg:hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => '#','class' => 'lg:hidden']); ?>
                         <?php $__env->slot('icon', null, []); ?> 
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                         <?php $__env->endSlot(); ?>
                        Settings
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66)): ?>
<?php $attributes = $__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66; ?>
<?php unset($__attributesOriginalbac3423f24c62a1b80ce31a377ac7b66); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbac3423f24c62a1b80ce31a377ac7b66)): ?>
<?php $component = $__componentOriginalbac3423f24c62a1b80ce31a377ac7b66; ?>
<?php unset($__componentOriginalbac3423f24c62a1b80ce31a377ac7b66); ?>
<?php endif; ?>

                    <div class="border-t border-secondary-200"></div>

                    <button
                        @click="$dispatch('open-modal-logout')"
                        class="w-full flex items-center px-4 py-2 text-sm text-danger-600 hover:bg-danger-50 transition-colors"
                    >
                        <span class="mr-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                        </span>
                        Logout
                    </button>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaleea726fa4f84deb9f7684b50bdd6328c)): ?>
<?php $attributes = $__attributesOriginaleea726fa4f84deb9f7684b50bdd6328c; ?>
<?php unset($__attributesOriginaleea726fa4f84deb9f7684b50bdd6328c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaleea726fa4f84deb9f7684b50bdd6328c)): ?>
<?php $component = $__componentOriginaleea726fa4f84deb9f7684b50bdd6328c; ?>
<?php unset($__componentOriginaleea726fa4f84deb9f7684b50bdd6328c); ?>
<?php endif; ?>
        </div>
    </div>
</header>

<?php $__env->startPush('scripts'); ?>
<script>
function clientSelector() {
    return {
        clients: [],
        selectedClient: localStorage.getItem('selectedClientCode') || '',
        
        async init() {
            const clientId = document.getElementById('clientIdAtHeader')?.value;
            if (!clientId) return;
            
            try {
                const response = await fetch(`/client/list`);
                const data = await response.json();
                this.clients = data.data || [];
                
                // Auto-select if we have a saved selection
                if (this.selectedClient) {
                    this.handleClientChange(this.selectedClient);
                }
            } catch (error) {
                console.error("Error fetching clients:", error);
            }
        },
        
        async handleClientChange(clientCode) {
            if (!clientCode) return;
            
            // Store the previous client code for comparison
            const previousClientCode = localStorage.getItem('selectedClientCode');
            
            // Don't reload if switching to the same client
            if (previousClientCode === clientCode) {
                return;
            }
            
            // Show loading state
            window.dispatchEvent(new CustomEvent('show-notification', {
                detail: { message: 'Switching client...', type: 'info' }
            }));
            
            try {
                const response = await fetch(`/switch/client?client_code=${clientCode}`, {
                    method: 'GET',
                    credentials: 'include',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (!data.success) {
                    throw new Error(data.message || 'Failed to switch client');
                }
                
                // Update localStorage with the CLIENT CODE (e.g., "hitaylms", "printpack")
                // NOT the database name (e.g., "modernleadcheck_691470c6eb974")
                // This ensures the dropdown shows the correct selection after page reload
                localStorage.setItem('selectedClientCode', clientCode);
                
                // **CRITICAL: Dispatch client-switched event for all components to listen**
                window.dispatchEvent(new CustomEvent('client-switched', {
                    detail: { 
                        clientCode: clientCode,
                        previousClientCode: previousClientCode,
                        timestamp: Date.now()
                    }
                }));
                
                // Show success notification
                window.dispatchEvent(new CustomEvent('show-notification', {
                    detail: { message: 'Client switched successfully', type: 'success' }
                }));
                
                console.log(`✅ Client switched: ${previousClientCode} → ${clientCode}`);
            } catch (error) {
                console.error("Error switching client:", error);
                
                // Revert selection on error
                this.selectedClient = previousClientCode || '';
                
                window.dispatchEvent(new CustomEvent('show-notification', {
                    detail: { message: 'Error switching client: ' + error.message, type: 'error' }
                }));
            }
        }
    };
}
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/layouts/navbar.blade.php ENDPATH**/ ?>