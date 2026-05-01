<!-- Desktop Sidebar -->
<aside
    x-data="sidebarManager()"
    x-init="init()"
    :class="isCollapsed ? 'w-20' : 'w-64'"
    class="bg-gradient-to-b from-secondary-900 to-secondary-800 text-white transition-all duration-300 ease-in-out flex-shrink-0 hidden lg:flex flex-col shadow-2xl relative z-30"
>
    <!-- Logo Section -->
    <div class="flex items-center h-16 px-0 border-b border-secondary-700/50 relative">
        <a href="/home" :class="isCollapsed ? 'justify-center w-full' : 'justify-start'" class="flex items-center transition-all duration-300 w-full">
            <img 
                src="<?php echo e(asset('images/icon.png')); ?>" 
                alt="Icon" 
                class="h-8 w-8 flex-shrink-0 transition-transform duration-300 hover:scale-110"
            >
            <img
                x-show="!isCollapsed"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-x-4"
                x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-x-0"
                x-transition:leave-end="opacity-0 -translate-x-4"
                src="<?php echo e(asset('images/lc.png')); ?>" 
                alt="Lead Check"
                class="h-8 w-auto ml-0.5 object-contain"
            >
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 scrollbar-thin scrollbar-thumb-secondary-700 scrollbar-track-transparent">
        <!-- Dashboard Link -->
        <div x-data="{ tooltip: false }" class="relative mb-2">
            <a
                href="/home"
                @mouseenter="tooltip = isCollapsed"
                @mouseleave="tooltip = false"
                class="group flex items-center px-3 py-3 rounded-lg font-medium transition-all duration-200 relative overflow-hidden <?php echo e(request()->is('home') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/50' : 'text-secondary-300 hover:bg-secondary-700/50 hover:text-white'); ?>"
            >
                <!-- Active Indicator -->
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary-400 <?php echo e(request()->is('home') ? 'opacity-100' : 'opacity-0'); ?> group-hover:opacity-100 transition-opacity rounded-r"></div>
                
                <svg class="w-5 h-5 flex-shrink-0 ml-2 transition-transform duration-200 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span 
                    x-show="!isCollapsed" 
                    x-transition:enter="transition ease-out duration-200 delay-100"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="ml-3 truncate"
                >
                    Dashboard
                </span>
            </a>
            
            <!-- Tooltip -->
            <div 
                x-show="tooltip"
                x-transition
                class="absolute left-full ml-2 top-1/2 -translate-y-1/2 px-3 py-2 bg-secondary-900 text-white text-sm rounded-lg shadow-xl whitespace-nowrap z-50 pointer-events-none"
            >
                Dashboard
                <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-secondary-900"></div>
            </div>
        </div>

        <div class="border-t border-secondary-700/50 my-3"></div>

        <!-- Dynamic Menu Container -->
        <div id="dynamicMenuContainer"></div>
    </nav>

    <!-- Sidebar Toggle Button -->
    <div class="border-t border-secondary-700/50 p-3">
        <button
            @click="toggleSidebar()"
            class="w-full flex items-center justify-center p-3 rounded-lg text-secondary-300 hover:bg-secondary-700/50 hover:text-white transition-all duration-200 group"
            :title="isCollapsed ? 'Expand Sidebar' : 'Collapse Sidebar'"
        >
            <svg 
                :class="{ 'rotate-180': isCollapsed }"
                class="w-5 h-5 transition-transform duration-300" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
            </svg>
            <span 
                x-show="!isCollapsed"
                x-transition
                class="ml-2 text-sm"
            >
                Collapse
            </span>
        </button>
    </div>
</aside>

<!-- Mobile Sidebar Overlay -->
<div
    x-show="$store.sidebar.mobileOpen"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="$store.sidebar.mobileOpen = false"
    class="fixed inset-0 bg-secondary-900/80 backdrop-blur-sm z-40 lg:hidden"
    style="display: none;"
></div>

<!-- Mobile Sidebar -->
<aside
    x-show="$store.sidebar.mobileOpen"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200 transform"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed inset-y-0 left-0 w-72 bg-gradient-to-b from-secondary-900 to-secondary-800 text-white z-50 lg:hidden flex flex-col shadow-2xl"
    style="display: none;"
>
    <!-- Mobile Header -->
    <div class="flex items-center justify-between h-16 px-4 border-b border-secondary-700/50">
        <div class="flex items-center space-x-3">
            <img src="<?php echo e(asset('images/icon.png')); ?>" alt="Icon" class="h-8 w-8">
            <img src="<?php echo e(asset('images/lc.png')); ?>" alt="Lead Check" class="h-8">
        </div>
        <button
            @click="$store.sidebar.mobileOpen = false"
            class="p-2 rounded-lg text-secondary-300 hover:bg-secondary-700/50 hover:text-white transition-colors"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Mobile Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3">
        <!-- Dashboard Link -->
        <a
            href="/home"
            class="group flex items-center px-3 py-3 mb-2 rounded-lg font-medium transition-all duration-200 <?php echo e(request()->is('home') ? 'bg-primary-600 text-white shadow-lg' : 'text-secondary-300 hover:bg-secondary-700/50 hover:text-white'); ?>"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="ml-3">Dashboard</span>
        </a>

        <div class="border-t border-secondary-700/50 my-3"></div>

        <!-- Dynamic Menu Container (Mobile) -->
        <div id="dynamicMenuContainerMobile"></div>
    </nav>
</aside>

<?php $__env->startPush('scripts'); ?>
<script>
// Sidebar Manager Component
function sidebarManager() {
    return {
        isCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
        menus: [],
        
        init() {
            this.loadDynamicMenu();
        },
        
        toggleSidebar() {
            this.isCollapsed = !this.isCollapsed;
            localStorage.setItem('sidebarCollapsed', this.isCollapsed);
        },
        
        async loadDynamicMenu() {
            try {
                const response = await fetch('/user/menu');
                const data = await response.json();
                
                if (!data || !data.data) {
                    console.error("Invalid menu data", data);
                    return;
                }
                
                this.menus = data.data;
                this.renderMenus();
            } catch (error) {
                console.error("Error loading menu:", error);
            }
        },
        
        renderMenus() {
            const currentPath = window.location.pathname;
            
            // Render for both desktop and mobile
            ['dynamicMenuContainer', 'dynamicMenuContainerMobile'].forEach(containerId => {
                const container = document.getElementById(containerId);
                if (!container) return;
                
                const isMobile = containerId.includes('Mobile');
                let html = '';
                
                Object.entries(this.menus).forEach(([masterKey, items], index) => {
                    if (!Array.isArray(items) || items.length === 0) return;
                    
                    const hasActiveChild = items.some(item => item.path === currentPath);
                    const menuIcon = this.getMenuIcon(masterKey);
                    const menuTitle = masterKey.charAt(0).toUpperCase() + masterKey.slice(1);
                    
                    html += this.createMenuSection(
                        masterKey,
                        menuTitle,
                        menuIcon,
                        items,
                        hasActiveChild,
                        currentPath,
                        isMobile
                    );
                });
                
                container.innerHTML = html;
                
                // Initialize Alpine.js for the new content
                if (window.Alpine) {
                    Alpine.initTree(container);
                }
            });
        },
        
        createMenuSection(key, title, icon, items, hasActiveChild, currentPath, isMobile) {
            return `
                <div x-data="{ 
                    open: ${hasActiveChild}, 
                    tooltip: false 
                }" class="mb-2">
                    <!-- Parent Menu Button -->
                    <button
                        @click="open = !open"
                        ${!isMobile ? '@mouseenter="tooltip = isCollapsed" @mouseleave="tooltip = false"' : ''}
                        class="group w-full flex items-center justify-between px-3 py-3 rounded-lg font-medium transition-all duration-200 text-secondary-300 hover:bg-secondary-700/50 hover:text-white relative"
                    >
                        <div class="flex items-center min-w-0 flex-1">
                            ${icon}
                            <span 
                                ${!isMobile ? 'x-show="!isCollapsed"' : ''}
                                ${!isMobile ? 'x-transition:enter="transition ease-out duration-200 delay-100"' : ''}
                                ${!isMobile ? 'x-transition:enter-start="opacity-0"' : ''}
                                ${!isMobile ? 'x-transition:enter-end="opacity-100"' : ''}
                                class="ml-3 truncate"
                            >
                                ${title}
                            </span>
                        </div>
                        <svg
                            :class="{ 'rotate-180': open }"
                            ${!isMobile ? 'x-show="!isCollapsed"' : ''}
                            class="w-4 h-4 flex-shrink-0 transition-transform duration-200"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    ${!isMobile ? `
                    <!-- Tooltip for Collapsed State -->
                    <div 
                        x-show="tooltip"
                        x-transition
                        class="absolute left-full ml-2 top-0 px-3 py-2 bg-secondary-900 text-white text-sm rounded-lg shadow-xl whitespace-nowrap z-50 pointer-events-none"
                    >
                        ${title}
                        <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-secondary-900"></div>
                    </div>
                    ` : ''}
                    
                    <!-- Submenu Items -->
                    <div
                        x-show="open"
                        x-collapse
                        class="mt-1 space-y-1"
                    >
                        ${items.map(item => this.createMenuItem(item, currentPath, isMobile)).join('')}
                    </div>
                </div>
            `;
        },
        
        createMenuItem(item, currentPath, isMobile) {
            const isActive = item.path === currentPath;
            
            return `
                <a
                    href="${item.path}"
                    class="group flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 ${
                        isMobile ? 'ml-8' : 'ml-9'
                    } ${
                        isActive 
                            ? 'bg-primary-600/20 text-primary-300 font-medium' 
                            : 'text-secondary-400 hover:bg-secondary-700/30 hover:text-white'
                    }"
                >
                    <span class="w-1.5 h-1.5 rounded-full bg-current flex-shrink-0 mr-3 ${
                        isActive ? 'ring-2 ring-primary-300 ring-offset-2 ring-offset-secondary-800' : ''
                    }"></span>
                    <span 
                        ${!isMobile ? 'x-show="!isCollapsed"' : ''}
                        class="truncate text-sm"
                    >
                        ${item.name}
                    </span>
                </a>
            `;
        },
        
        getMenuIcon(menuKey) {
            const icons = {
                'master': `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>`,
                'operation': `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>`,
                'reports': `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>`,
            };
            
            return icons[menuKey.toLowerCase()] || `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
            </svg>`;
        }
    };
}

// Initialize Alpine Store for mobile sidebar
document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        mobileOpen: false
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>