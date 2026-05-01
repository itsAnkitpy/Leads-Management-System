<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="addRoleForm" action="<?php echo e(route('roles.create')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="client_id" value="<?php echo e(auth()->user()->client_id); ?>" />
            <div class="modal-content">
                <div class="modal-header" style="background-color: #6a7884; color: white;">
                    <h5 class="modal-title" id="addRoleModalLabel">Add Role</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="roleName" class="form-label">Role Name</label>
                        <input type="text" class="form-control" id="roleName" name="name" required oninput="this.value = this.value.toUpperCase();">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #6a7884; color: white;">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>



<div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editRoleForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-content">
                <div class="modal-header" style="background-color: #6a7884; color: white;">
                    <h5 class="modal-title" id="editRoleModalLabel">Edit Role</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editRoleName" class="form-label">Role Name</label>
                        <input type="text" class="form-control" id="editRoleName" name="name" required oninput="this.value = this.value.toUpperCase();">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #6a7884; color: white;">Update</button>
                </div>
            </div>
        </form>
    </div>
</div><?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/role/role_basic_form.blade.php ENDPATH**/ ?>