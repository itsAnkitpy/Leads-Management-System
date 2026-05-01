<x-ui.modal name="usermenconfig" title="User Menu Access Configuration" size="2xl">
    <div x-data="userMenuConfigModal()">
        <div x-show="user">
            <div class="mb-4 pb-4 border-b border-secondary-200">
                <h4 class="text-base font-semibold text-secondary-900">Configure Menu Access for: <span x-text="user?.name" class="text-primary-600"></span></h4>
                <p class="text-sm text-secondary-600 mt-1">Select the menus this user can access</p>
            </div>

            <div class="space-y-4 max-h-96 overflow-y-auto">
                <!-- Menus grouped by master -->
                <template x-for="(menuGroup, masterKey) in groupedMenus" :key="masterKey">
                    <div class="border border-secondary-200 rounded-lg p-4">
                        <!-- Master/Group Header -->
                        <div class="mb-3 pb-2 border-b border-secondary-200">
                            <span class="font-semibold text-secondary-900 uppercase text-sm" x-text="masterKey"></span>
                        </div>
                        
                        <!-- Menu Items in this group -->
                        <div class="space-y-2">
                            <template x-for="menu in menuGroup" :key="menu.id">
                                <label class="flex items-center space-x-3 cursor-pointer hover:bg-secondary-50 p-2 rounded">
                                    <input 
                                        type="checkbox" 
                                        :value="menu.id"
                                        x-model="selectedMenuIds"
                                        class="rounded border-secondary-300 text-primary-600 focus:ring-primary-500"
                                    />
                                    <div class="flex-1">
                                        <span class="text-sm font-medium text-secondary-900" x-text="menu.name"></span>
                                        <p class="text-xs text-secondary-500" x-text="menu.path"></p>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>
                </template>
                
                <div x-show="menus.length === 0" class="text-center py-8 text-secondary-500">
                    <p>No menus available</p>
                </div>
            </div>

            <div class="flex justify-between items-center mt-6 pt-6 border-t border-secondary-200">
                <button 
                    @click="selectAll()"
                    type="button"
                    class="text-sm text-primary-600 hover:text-primary-700 font-medium"
                >
                    Select All
                </button>
                <div class="flex space-x-3">
                    <x-ui.button 
                        type="button" 
                        variant="outline" 
                        @click="$dispatch('close-modal-usermenconfig')"
                    >
                        Cancel
                    </x-ui.button>
                    <x-ui.button 
                        type="button" 
                        variant="primary"
                        @click="saveMenuConfig()"
                    >
                        Save Configuration
                    </x-ui.button>
                </div>
            </div>
        </div>

        <div x-show="!user" class="text-center py-8">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto"></div>
            <p class="mt-4 text-secondary-600">Loading menu configuration...</p>
        </div>
    </div>
</x-ui.modal>

@push('scripts')
<script>
function userMenuConfigModal() {
    return {
        user: null,
        menus: [],
        selectedMenuIds: [],
        
        get groupedMenus() {
            // Group menus by master field
            const grouped = {};
            this.menus.forEach(menu => {
                const master = menu.master || 'Other';
                if (!grouped[master]) {
                    grouped[master] = [];
                }
                grouped[master].push(menu);
            });
            return grouped;
        },
        
        init() {
            window.addEventListener('open-user-menu-config', (e) => {
                this.loadUserConfig(e.detail.id, e.detail.menuIds, e.detail.name);
            });
        },
        
        loadUserConfig(userId, menuIds, userName) {
            this.user = { id: userId, name: userName || 'User' };
            this.selectedMenuIds = menuIds || [];
            
            // Fetch all available menus
            fetch('/api/menus', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
                .then(r => {
                    if (!r.ok) {
                        throw new Error(`HTTP error! status: ${r.status}`);
                    }
                    return r.json();
                })
                .then(response => {
                    console.log('Menus API Response:', response); // Debug log
                    
                    // Helper::responseOnSuccess returns: { success: true, data: [...], message: "...", method: "GET" }
                    let menus = [];
                    if (response.data && Array.isArray(response.data)) {
                        menus = response.data;
                    } else if (response.data && response.data.menus) {
                        // If data is grouped by master, flatten it
                        Object.values(response.data.menus).forEach(group => {
                            if (Array.isArray(group)) {
                                menus.push(...group);
                            }
                        });
                    } else if (Array.isArray(response)) {
                        menus = response;
                    }
                    
                    console.log('Parsed menus:', menus); // Debug log
                    this.menus = menus;
                    window.dispatchEvent(new CustomEvent('open-modal-usermenconfig'));
                })
                .catch(error => {
                    console.error('Error loading menus:', error);
                    Swal.fire('Error!', 'Failed to load menus: ' + error.message, 'error');
                });
        },
        
        selectAll() {
            this.selectedMenuIds = this.menus.map(m => m.id);
        },
        
        async saveMenuConfig() {
            if (!this.user || !this.user.id) {
                Swal.fire('Error!', 'Invalid user data', 'error');
                return;
            }

            try {
                // Use FormData to send parameters matching backend expectations
                const formData = new FormData();
                formData.append('userId', this.user.id);
                
                // Send menuIds as array
                this.selectedMenuIds.forEach((menuId, index) => {
                    formData.append(`menuIds[${index}]`, menuId);
                });
                
                const response = await fetch('/save/menu/config', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });
                
                if (!response.ok) {
                    const error = await response.json();
                    throw new Error(error.message || 'Save failed');
                }
                
                const data = await response.json();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Menu configuration saved successfully',
                    timer: 2000,
                    showConfirmButton: false
                });
                
                window.dispatchEvent(new CustomEvent('close-modal-usermenconfig'));
                
            } catch (error) {
                console.error('Error saving menu config:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to save menu configuration: ' + error.message
                });
            }
        }
    };
}
</script>
@endpush

