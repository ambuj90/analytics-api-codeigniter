<div class="modal fade" id="profileModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <?php
        $session = \Config\Services::session();
        ?>
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Profile Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal-profile"></button>

            </div>
            <div class="alert alert-{{type12}} alert-dismissible" role="alert">
                <div class="alert-text">{{msg1}}</div>

            </div>
            <form action="#">
                <div class="modal-body">

                    <input type="hidden" id="user_id" value="<?php echo $session->get('ldata')['user_id']; ?>" />
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div>
                                <label for="image" class="form-label">Image</label>
                                <input type="file" id="image" class="form-control" required />
                            </div>
                        </div>
                        <!--end col-->
                        <div class="col-lg-6">
                            <div>
                                <label for="name" class="form-label">First Name</label>
                                <input type="text" id="fname" class="form-control" placeholder="Enter First Name" value="<?php echo $session->get('ldata')['fname']; ?>" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="name" class="form-label">Last Name</label>
                                <input type="text" id="lname" class="form-control" placeholder="Enter Last Name" value="<?php echo $session->get('ldata')['lname']; ?>" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" class="form-control" placeholder="Enter Email" value="<?php echo $session->get('ldata')['email']; ?>" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="mobile" class="form-label">Mobile</label>
                                <input type="text" id="mobile" class="form-control" placeholder="Enter Mobile" value="<?php echo $session->get('ldata')['mobile']; ?>" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="pincode" class="form-label">Pincode</label>
                                <input type="text" id="pincode" class="form-control" placeholder="Enter Pincode" value="<?php echo $session->get('ldata')['pincode']; ?>" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="country" class="form-label">Country</label>
                                <input type="text" id="country" class="form-control" placeholder="Enter Country" value="<?php echo $session->get('ldata')['country']; ?>" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="state" class="form-label">State</label>
                                <input type="text" id="state" class="form-control" placeholder="Enter State" value="<?php echo $session->get('ldata')['state']; ?>" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="city" class="form-label">City</label>
                                <input type="text" id="city" class="form-control" placeholder="Enter City" value="<?php echo $session->get('ldata')['city']; ?>" required />
                            </div>
                        </div>

                    </div>
                    <!--end row-->

                </div>
                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>

                        <button type="button" class="btn btn-success" ng-click="pro_update_now()">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--end modal-->