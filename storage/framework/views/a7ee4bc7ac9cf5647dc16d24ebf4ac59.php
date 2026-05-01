<?php $__env->startSection('title', 'Clients Management'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="clientsPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Clients Management</h1>
            <p class="text-sm text-secondary-600">Manage tenant clients and their configurations</p>
        </div>
        <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['variant' => 'primary','@click' => '$dispatch(\'open-modal-addclient\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'primary','@click' => '$dispatch(\'open-modal-addclient\')']); ?>
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Client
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
            <h3 class="text-lg font-semibold text-secondary-900">All Clients</h3>
         <?php $__env->endSlot(); ?>

        <div class="overflow-x-auto">
            <table id="clientsTable" class="table">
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
                <tbody></tbody>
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

    <?php echo $__env->make('masters.client.modals.add-client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('masters.client.modals.edit-client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('masters.client.modals.client-form-config', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('masters.user.modals.user-menu-config', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function clientsPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#clientsTable').DataTable({
        processing: true,
        serverSide: true,
                ajax: "<?php echo e(route('clients.data')); ?>",
        columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'phone' },
                    { data: 'role' },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
            });
        }
    };
}

// Edit Client Function
function editClient(clientJson) {
    try {
        const client = JSON.parse(clientJson);
        window.dispatchEvent(new CustomEvent('open-edit-client', { detail: client }));
    } catch (error) {
        console.error('Error parsing client data:', error);
        Swal.fire('Error!', 'Failed to load client data.', 'error');
    }
}

// Open Client Config (User Menu Access)
function openClientConfig(userConfigJson) {
    try {
        const userConfig = JSON.parse(userConfigJson);
        // Open modal - user name will be fetched by the modal if needed
        window.dispatchEvent(new CustomEvent('open-user-menu-config', { 
            detail: {
                id: userConfig.id,
                name: 'User ' + userConfig.id, // Temporary name, can be improved later
                menuIds: userConfig.menuIds || []
            }
        }));
    } catch (error) {
        console.error('Error parsing user config:', error);
        Swal.fire('Error!', 'Failed to load user configuration', 'error');
        }
}

// Client Config (Form Configuration)
function clientConfig(clientId) {
    try {
        window.dispatchEvent(new CustomEvent('open-client-form-config', { 
            detail: { clientId: clientId }
        }));
    } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error!', 'Failed to open form configuration', 'error');
            }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/client/index.blade.php ENDPATH**/ ?>