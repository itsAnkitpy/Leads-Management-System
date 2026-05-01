<?php $__env->startSection('title', 'Users Management'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="usersPage()">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Users Management</h1>
            <p class="text-sm text-secondary-600">Manage system users and their permissions</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['variant' => 'primary','@click' => '$dispatch(\'open-modal-adduser\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'primary','@click' => '$dispatch(\'open-modal-adduser\')']); ?>
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add User
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
    </div>
</div>

    <!-- Data Table Card -->
    <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
         <?php $__env->slot('header', null, []); ?> 
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-secondary-900">All Users</h3>
                <div class="flex items-center space-x-2">
                        <input
                        type="text"
                        x-model="search"
                        @input.debounce.500ms="loadUsers()"
                        placeholder="Search users..."
                        class="form-input text-sm"
                    />
                </div>
            </div>
         <?php $__env->endSlot(); ?>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table id="usersTable" class="table">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTables will populate this -->
                </tbody>
            </table>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>

    <!-- Add User Modal -->
    <?php echo $__env->make('masters.user.modals.add-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Edit User Modal -->
    <?php echo $__env->make('masters.user.modals.edit-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- User Menu Config Modal -->
    <?php echo $__env->make('masters.user.modals.user-menu-config', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function usersPage() {
    return {
        search: '',
        dataTable: null,

        init() {
            this.initDataTable();
        },

        initDataTable() {
            this.dataTable = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
                ajax: {
                    url: "<?php echo e(route('users.dataTable')); ?>",
                    data: (d) => {
                        d.search_value = this.search;
                        return d;
                    }
                },
        columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name', orderable: false },
                    { data: 'email', orderable: false },
                    { data: 'phone', orderable: false },
                    { data: 'role', orderable: false },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25,
                responsive: true
            });
        },

        loadUsers() {
            if (this.dataTable) {
                this.dataTable.ajax.reload();
        }
        },

        deleteUser(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/master/users/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json'
        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        Swal.fire('Deleted!', 'User has been deleted.', 'success');
                        this.loadUsers();
                    })
                    .catch(error => {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
    });
                }
            });
        }
    };
}

function deleteUser(id) {
    Alpine.$data(document.querySelector('[x-data]')).deleteUser(id);
}

// Edit User - Populate modal with user data
function editUser(userJson) {
    try {
        const user = JSON.parse(userJson);

        // Dispatch event to open edit modal with user data
        window.dispatchEvent(new CustomEvent('open-modal-edituser', {
            detail: { user: user }
        }));
    } catch (error) {
        console.error('Error parsing user data:', error);
        Swal.fire('Error!', 'Failed to load user data.', 'error');
}
}

// Open User Config - User Menu Access
function openUserConfig(userConfigJson) {
    try {
        const userConfig = JSON.parse(userConfigJson);
        window.dispatchEvent(new CustomEvent('open-user-menu-config', { 
            detail: {
                id: userConfig.id,
                menuIds: userConfig.menuIds || []
            }
        }));
    } catch (error) {
        console.error('Error parsing user config:', error);
        Swal.fire('Error!', 'Failed to load user configuration', 'error');
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/user/index.blade.php ENDPATH**/ ?>