<?php $__env->startSection('title', 'Flavours Management'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="flavoursPage()">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 mb-1">Flavours Management</h1>
            <p class="text-sm text-secondary-600">Manage product flavours and variants</p>
        </div>
        <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['variant' => 'primary','@click' => '$dispatch(\'open-modal-addflavour\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'primary','@click' => '$dispatch(\'open-modal-addflavour\')']); ?>
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Flavour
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
            <h3 class="text-lg font-semibold text-secondary-900">All Flavours</h3>
         <?php $__env->endSlot(); ?>

        <div class="overflow-x-auto">
            <table id="flavoursTable" class="table">
            <thead>
                <tr>
                        <th>Sr No</th>
                        <th>Name</th>
                        <th>Code</th>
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

    <?php echo $__env->make('masters.flavour.modals.add-flavour', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('masters.flavour.modals.edit-flavour', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Global reference to DataTable for easy access
let flavoursDataTable = null;

function flavoursPage() {
    return {
        dataTable: null,
        init() {
            this.dataTable = $('#flavoursTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "<?php echo e(route('flavour.dataTable')); ?>",
                columns: [
                    { data: 'sr', orderable: false, searchable: false },
                    { data: 'name' },
                    { data: 'code' },
                    { data: 'action', orderable: false, searchable: false }
                ],
                pageLength: 25
            });
            
            // Store globally for easy access
            flavoursDataTable = this.dataTable;
        }
    };
}

// Edit Flavour - Populate modal with flavour data
function editFlavour(flavourJson) {
    try {
        const flavour = JSON.parse(flavourJson);
        window.dispatchEvent(new CustomEvent('open-edit-flavour', { detail: flavour }));
    } catch (error) {
        console.error('Error parsing flavour data:', error);
        Swal.fire('Error!', 'Failed to load flavour data.', 'error');
    }
}

// Helper function to reload DataTable
function reloadFlavoursTable() {
    if (flavoursDataTable) {
        flavoursDataTable.ajax.reload(null, false); // false = don't reset pagination
    } else {
        // Fallback: try to get from Alpine component
        const flavoursPage = Alpine.$data(document.querySelector('[x-data*="flavoursPage"]'));
        if (flavoursPage && flavoursPage.dataTable) {
            flavoursPage.dataTable.ajax.reload(null, false);
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/flavour/index.blade.php ENDPATH**/ ?>