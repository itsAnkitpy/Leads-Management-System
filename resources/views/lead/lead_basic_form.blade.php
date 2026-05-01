<!-- Add Lead Modal -->
<div class="modal fade" id="addLeadModal" tabindex="-1" aria-labelledby="addLeadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="addLeadForm" action="{{ route('lead.create') }}" method="POST" novalidate enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header" style="background-color: #6a7884; color: white;">
                    <h5 class="modal-title" id="addLeadModalLabel">Add Lead</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="leadName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="leadName" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="leadContact" class="form-label">Contact</label>
                                <input type="text" class="form-control" id="leadContact" name="contact" required>
                            </div>
                            <div class="mb-3">
                                <label for="leadEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="leadEmail" name="email" required>
                            </div>
                             <div class="mb-3">
                                <label for="leadStatus" class="form-label">Status</label>
                                <select id="leadStatus" class="form-select form-control" name="status" required>
                                    <option value="" selected>Choose status</option>
                                    @foreach($statusList as $status)
                                        <option value="{{$status->id}}">{{$status->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="leadDesignation" class="form-label">SPOC Designation</label>
                                <input type="text" class="form-control" id="leadDesignation" name="designation">
                            </div>
                            <div class="mb-3">
                                <label for="leadCompanyName" class="form-label">Company Name</label>
                                <input type="text" class="form-control" id="leadCompanyName" name="company_name">
                            </div>
                            <div class="mb-3">
                                <label for="leadCompanyEmail" class="form-label">Company Email</label>
                                <input type="email" class="form-control" id="leadCompanyEmail" name="company_email">
                            </div>
                            <div class="mb-3">
                                <label for="leadCompanyAddress" class="form-label">Company Address</label>
                                <textarea class="form-control" id="leadCompanyAddress" name="company_address" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="leadSource" class="form-label">Lead Source</label>
                        <select id="leadSource" class="form-select form-control" name="lead_source">
                            <option></option>
                            @foreach($leadSources as $source)
                                <option value="{{$source}}">{{$source}}</option>
                            @endforeach
                        </select>
                    </div>

                    @if(session('client_config') && in_array('lead_flavour_form', session('client_config')))
                    <hr>
                    <h5>Flavour Information</h5>
                    
                    <!-- Selected Flavours Display -->
                    <div class="mb-3">
                        <label class="form-label">Selected Flavours</label>
                        <div id="selectedFlavoursContainer" class="selected-flavours-container border rounded p-2 bg-light" style="min-height: 60px; display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-start;">
                            <span class="text-muted" id="flavourPlaceholder">No flavours selected</span>
                        </div>
                    </div>
                    
                    <!-- Flavour Selection Dropdown -->
                    <div class="mb-3">
                        <label for="leadFlavour" class="form-label">Select Flavours</label>
                        <div class="flavour-dropdown-container">
                            <!-- Custom Dropdown Button -->
                            <div class="flavour-dropdown-btn" id="flavourDropdownBtn">
                                <span>Select Flavours</span>
                                <span class="dropdown-arrow">▼</span>
                            </div>
                            <select id="leadFlavour" class="form-select form-control flavour-select" name="flavour_ids[]" multiple="multiple">
                                @foreach($flavourList as $flavour)
                                    <option value="{{$flavour->id}}">{{$flavour->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="otherFlavours" class="form-label">Other Flavours</label>
                        <textarea class="form-control" id="otherFlavours" name="other_flavours" rows="2" placeholder="Enter any other flavours not listed above, separated by commas"></textarea>
                    </div>
                    @endif

                    <hr>
                    <h5>Additional Information</h5>
                     <div class="mb-3">
                        <label for="addLeadNotes" class="form-label">Add Note</label>
                        <textarea class="form-control" id="addLeadNotes" name="notes" rows="3" placeholder="Add any additional notes here"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="addLeadDocument" class="form-label">Upload Document</label>
                        <input type="file" class="form-control" id="addLeadDocument" name="document">
                        <div class="form-text">Supported formats: PDF, JPG, JPEG, PNG (Max: 5MB)</div>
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

<!-- Edit Lead Modal -->
<div class="modal fade" id="editLeadModal" tabindex="-1" aria-labelledby="editLeadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="editLeadForm" method="POST" novalidate enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header" style="background-color: #6a7884; color: white;">
                    <h5 class="modal-title" id="editLeadModalLabel">Edit Lead</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                         <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editLeadName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="editLeadName" name="name" required>
                            </div>
                             <div class="mb-3">
                                <label for="editLeadContact" class="form-label">Contact</label>
                                <input type="text" class="form-control" id="editLeadContact" name="contact" required>
                            </div>
                            <div class="mb-3">
                                <label for="editLeadEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="editLeadEmail" name="email" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editLeadDesignation" class="form-label">Designation</label>
                                <input type="text" class="form-control" id="editLeadDesignation" name="designation">
                            </div>
                            <div class="mb-3">
                                <label for="editLeadCompanyName" class="form-label">Company Name</label>
                                <input type="text" class="form-control" id="editLeadCompanyName" name="company_name">
                            </div>
                            <div class="mb-3">
                                <label for="editLeadCompanyEmail" class="form-label">Company Email</label>
                                <input type="email" class="form-control" id="editLeadCompanyEmail" name="company_email">
                            </div>
                             <div class="mb-3">
                                <label for="editLeadCompanyAddress" class="form-label">Company Address</label>
                                <textarea class="form-control" id="editLeadCompanyAddress" name="company_address" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editLeadSource" class="form-label">Lead Source</label>
                        <select id="editLeadSource" class="form-select form-control" name="lead_source">
                            <option></option>
                            @foreach($leadSources as $source)
                                <option value="{{$source}}">{{$source}}</option>
                            @endforeach
                        </select>
                    </div>

                    @if(session('client_config') && in_array('lead_flavour_form', session('client_config')))
                    <hr>
                    <h5>Flavour Information</h5>
                    
                    <!-- Selected Flavours Display -->
                    <div class="mb-3">
                        <label class="form-label">Selected Flavours</label>
                        <div id="editSelectedFlavoursContainer" class="selected-flavours-container border rounded p-2 bg-light" style="min-height: 60px; display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-start;">
                            <span class="text-muted" id="editFlavourPlaceholder">No flavours selected</span>
                        </div>
                    </div>
                    
                    <!-- Flavour Selection Dropdown -->
                    <div class="mb-3">
                        <label for="editLeadFlavour" class="form-label">Select Flavours</label>
                        <div class="flavour-dropdown-container">
                            <!-- Custom Dropdown Button -->
                            <div class="flavour-dropdown-btn" id="editFlavourDropdownBtn">
                                <span>Select Flavours</span>
                                <span class="dropdown-arrow">▼</span>
                            </div>
                            <select id="editLeadFlavour" class="form-select form-control flavour-select" name="flavour_ids[]" multiple="multiple">
                                 @foreach($flavourList as $flavour)
                                    <option value="{{$flavour->id}}">{{$flavour->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                     <div class="mb-3">
                        <label for="editOtherFlavours" class="form-label">Other Flavours</label>
                        <textarea class="form-control" id="editOtherFlavours" name="other_flavours" rows="2" placeholder="Enter any other flavours not listed above, separated by commas"></textarea>
                    </div>
                    @endif
                    
                    
                    <hr>
                    <h5>Additional Information</h5>
                    <div class="mb-3">
                        <label for="editLeadNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="editLeadNotes" name="notes" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editLeadDocument" class="form-label">Upload New Document</label>
                        <input type="file" class="form-control" id="editLeadDocument" name="document">
                        <div class="form-text">Upload a new file to replace the existing one.</div>
                    </div>
                    <div id="currentDocumentContainer" class="mb-3" style="display: none;">
                        <label class="form-label">Current Document</label>
                        <div>
                            <a id="currentDocumentLink" href="#" target="_blank" class="text-decoration-none">
                                <i class="bi bi-file-earmark-text"></i> 
                                <span id="currentDocumentName"></span>
                            </a>
                        </div>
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