<div class="modal fade" id="chPassModel" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close" id="close-modal"></button>
            </div>
            <form action="#">
                <div class="modal-body">

                    <input type="hidden" id="protocol" value="smtp" />
                    <input type="hidden" id="mail_type" value="html" />
                    <div class="row g-3">
                        <div class="col-lg-12">
                            <div>
                                <label for="old_pass"
                                    class="form-label">Old Password</label>
                                <input type="password" id="old_pass"
                                    class="form-control"
                                    placeholder="Enter Password" required />
                            </div>
                        </div>
                        <!--end col-->
                        <div class="col-lg-12">
                            <div>
                                <label for="new_pass"
                                    class="form-label">New Password</label>
                                <input type="password" id="new_pass"
                                    class="form-control"
                                    placeholder="Enter Password" required />
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div>
                                <label for="new_pass1"
                                    class="form-label">Re-Enter New Password</label>
                                <input type="password" id="new_pass1"
                                    class="form-control"
                                    placeholder="Enter Password" required />
                            </div>
                        </div>

                    </div>
                    <!--end row-->

                </div>
                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Close</button>

                        <button type="button" class="btn btn-success"
                            id="edit-btn" ng-click="update_pass()">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--end modal-->