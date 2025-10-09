<div class="modal fade" id="planModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width:60%;">
        <div class="modal-content">

            <div class="modal-body">
                <div class="row justify-content-center mt-5">
                    <div class="col-lg-12">
                        <div class="text-center mb-4 pb-2">
                            <h4 class="fw-bold fs-22">Choose the plan that's right for you</h4>
                            <p class="text-muted mb-4 fs-15">Simple pricing. No hidden fees. Advanced features for you business.</p>
                        </div>
                    </div><!--end col-->
                </div>
                <div class="row justify-content-center" id="patmode45" style="display:none;">
                   
                            <div class="hstack gap-2 justify-content-center d-print-none mt-4">

                                <a class="btn btn-light"  href="<?php echo base_url(); ?>stripe/redirectToPaymentGateway?rtype=mem&amount={{amt45}}&curr={{curr45}}">
                                    <img src="<?php echo base_url(); ?>assets/images/stripe.png" style="width:2rem; height:2rem;" />
                                </a>
                                <a class="btn btn-light" href="<?php echo base_url(); ?>paypal/redirectToPaymentGateway?rtype=mem&amount={{amt45}}&curr={{curr45}}">
                                    <img src="<?php echo base_url(); ?>assets/images/paypal.png" style="width:2rem; height:2rem;" />
                                </a>
                                <a class="btn btn-light" href="<?php echo base_url(); ?>razorpay/redirectToPaymentGateway?rtype=mem&amount={{amt45}}&curr={{curr45}}">
                                    <img src="<?php echo base_url(); ?>assets/images/razor.png" id="rzp-button1" style="width:2rem; height:2rem;" />
                                </a>
                            </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-12">
                        <div class="row">
                            <div class="col-lg-4" ng-repeat="rec in mem_plans">
                                <div class="card pricing-box">
                                    <div class="card-body p-4 m-2">
                                        <div ng-if="$index===1" class="ribbon-two ribbon-two-danger"><span>Popular</span></div>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="mb-1 fw-bold">{{rec.plan_title}}</h5>
                                                <p class="text-muted mb-0">For {{rec.plan_duration}} Days</p>
                                            </div>
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light rounded-circle text-primary">
                                                    <i class="ri-book-mark-line fs-20"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pt-4">
                                            <h2><sup><small>{{get_curr(rec.plan_curr)}}</small></sup>{{rec.plan_price}} <span class="fs-14 text-muted">/{{rec.plan_type}}</span></h2>
                                        </div>
                                        <hr class="my-4 text-muted">
                                        <div>
                                            <ul class="list-unstyled text-muted vstack gap-3">
                                            <li>
                                                    <div class="d-flex">
                                                        <div class="flex-shrink-0 text-success me-1">
                                                            <i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            Clients: {{rec.plan_client}}
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="d-flex">
                                                        <div class="flex-shrink-0 text-success me-1">
                                                            <i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            Invoices: {{rec.plan_inv}}
                                                        </div>
                                                    </div>
                                                </li>
                                                <li ng-repeat="rec1 in rec.frt">
                                                    <div class="d-flex">
                                                        <div class="flex-shrink-0 text-success me-1">
                                                            <i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            {{rec1}}
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                            <div class="mt-4">
                                                <a href="javascript:void(0);" ng-if="$index!=1 && (rec.plan_title != user_dt.user_plan_name || user_dt.mem1==='0 Days')" ng-click="purchase_plan(rec.plan_id,rec.plan_curr)" class="btn btn-soft-success w-100 waves-effect waves-light">Choose</a>
                                                <a href="javascript:void(0);" ng-if="$index===1 && (rec.plan_title != user_dt.user_plan_name || user_dt.mem1==='0 Days')" ng-click="purchase_plan(rec.plan_id,rec.plan_curr)" class="btn btn-success w-100 waves-effect waves-light">Choose</a>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div><!--end col-->

                        </div><!--end row-->

                    </div><!--end col-->
                </div>
            </div>

        </div>
    </div>
</div>