<!-- Add Flavour Modal -->
<div class="modal fade" id="addFlavourModal" tabindex="-1" aria-labelledby="addFlavourModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="addFlavourForm" action="{{ route('flavour.create') }}" method="POST" novalidate>
            @csrf
            <div class="modal-content">
                <div class="modal-header" style="background-color: #6a7884; color: white;">
                    <h5 class="modal-title" id="addFlavourModalLabel">Add Flavour</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="flavourName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="flavourName" name="name" required>
                        <div class="invalid-feedback">Name is required.</div>
                    </div>

                    <div class="mb-3">
                        <label for="flavourCode" class="form-label">Code</label>
                        <input type="text" class="form-control" id="flavourCode" name="code">
                        <div class="invalid-feedback">Code is required.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="flavourDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="flavourDescription" name="description" rows="3"></textarea>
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

<!-- Edit Flavour Modal -->
<div class="modal fade" id="editFlavourModal" tabindex="-1" aria-labelledby="editFlavourModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editFlavourForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header" style="background-color: #6a7884; color: white;">
                    <h5 class="modal-title" id="editFlavourModalLabel">Edit Flavour</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editFlavourName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="editFlavourName" name="name" required>
                        <div class="invalid-feedback">Name is required.</div>
                    </div>

                    <div class="mb-3">
                        <label for="editFlavourCode" class="form-label">Code</label>
                        <input type="text" class="form-control" id="editFlavourCode" name="code">
                        <div class="invalid-feedback">Code is required.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editFlavourDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editFlavourDescription" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #6a7884; color: white;">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
