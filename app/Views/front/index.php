<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="light" data-sidebar-size="lg">

<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Analytcly AI</title>

    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/fav.png">
    <script src="<?php echo base_url() . 'assets' ?>/js/angular.min.js"></script>
    <script src="<?php echo base_url() . 'assets' ?>/js/angular-route.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/layout.js"></script>
    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">

    <script>
        <?php include('apis/master_data.php'); ?>
    </script>
    <style>
        .user-chat1 {
            background: url("../images/chat-bg-pattern.png");
            transition: all 0.4s;
            position: relative;
            background-color: var(--vz-body-bg);
        }

        /* MOBILE FIX: Always visible */
        @media (max-width: 991.98px) {
            .user-chat1 {
                position: fixed;
                left: 0;
                top: 3px;
                width: 100%;
                height: calc(100% - 3px);
                transform: translateX(0);
                /* Always visible */
                z-index: 99;
                padding-top: 70px;
                visibility: visible;
                /* Ensure it's visible */
            }
        }

        /* CHAT CONTENT */
        .user-chat1 .chat-content {
            position: relative;
        }

        /* Hide welcome section when chat content is shown (optional) */
        .user-chat1.user-chat1-show .chat-welcome-section {
            display: none;
        }

        @media (min-width: 992px) {
            .user-chat1.user-chat1-show .chat-content {
                display: flex !important;
            }
        }

        /* TOPBAR */
        .user-chat1-topbar {
            border-bottom: 1px solid transparent;
            background-color: var(--vz-card-bg);
        }

        @media (max-width: 991.98px) {
            .user-chat1-topbar {
                position: fixed;
                left: 0;
                right: 0;
                top: 0;
                z-index: 1;
            }
        }

        /* NAV BUTTONS */
        .user-chat1-nav .nav-btn {
            height: 40px;
            width: 40px;
            line-height: 40px;
            box-shadow: none;
            padding: 0;
            font-size: 20px;
            color: #343a40;
        }

        @media (max-width: 575.98px) {
            .user-chat1-nav {
                display: flex;
                justify-content: flex-end;
            }
        }

        /* Ensure charts resize */
        .apex-charts,
        #users-by-country {
            width: 100% !important;
            max-width: 100%;
            height: auto;
        }

        /* Responsive fix for main-content margins */
        .main-content {
            margin-left: 0 !important;
            padding-left: 1rem;
            padding-right: 1rem;
        }



        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            text-align: center;
            justify-content: center;
            z-index: 9999;
        }

        /* Spinner style */
        .loader-icon {
            font-size: 60px;
            background-color: white;
            opacity: 1;
            border-radius: 50%;
            position: fixed;
            top: 45%;
            left: 47%;
            align-items: center;
            text-align: center;
            height: 5.5rem;
            width: 5.5rem;
            color: #1ee0ac;
            /* custom color */
        }

        .fixed-box {
            position: fixed;
            bottom: 1rem;
            right: 2rem;
            z-index: 9999;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
    </style>
    <?php
    $border_tmp = "1.5rem";
    ?>
</head>

<body class="twocolumn-panel" id="main_body" ng-app="crmApp456" ng-controller="chatCon" ng-init="get_user_dt()">

    <input type="hidden" id="web_id" value="<?php echo $web_id; ?>" />
    <input type="hidden" id="user_id" value="<?php echo $user_id; ?>" />
    <div class="main-content" style="margin-left: 1rem!important;" ng-init="get_user_dt1()">

        <div class="page-content" style="padding-top: 2rem!important;" ng-init="get_user_dt2();">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-16 mb-1">Good Morning, {{user_dt.name}}!</h4>
                                <p class="text-muted mb-0">Here's what's happening with your website.</p>
                            </div>
                            <div class="mt-3 mt-lg-0">
                                <form action="javascript:void(0);">
                                    <div class="row g-3 mb-0 align-items-center">
                                        <div class="col-sm-auto">
                                            <div class="d-flex justify-content-sm-end gap-2">
                                                <select id="my_web" ng-model="my_web" ng-change="set_web()" class="form-control w-md">
                                                    <option ng-repeat="rec in records" ng-if="rec.web_id===web_dt.web_id" value="{{rec.web_id}}" selected>{{rec.web_link}}</option>
                                                    <option ng-repeat="rec in records" ng-if="rec.web_id!=web_dt.web_id" value="{{rec.web_id}}">{{rec.web_link}}</option>
                                                </select>
                                                <select id="filter_val" ng-model="filter_val" ng-change="set_val1()" class="form-control w-md">
                                                    <option value="today">Today</option>
                                                    <option value="last_7_days">Last 7 Days</option>
                                                    <option value="last_month" selected>Last 30 Days</option>
                                                    <option value="last_12_months">Last 12 Months</option>
                                                    <option value="custom">Custom Range</option>
                                                </select>
                                                <div ng-if="fval==='custom'" class="search-box ms-2">
                                                    <input type="date" id="from" class="form-control">
                                                </div>
                                                <div ng-if="fval==='custom'" class="search-box ms-2">
                                                    <input type="date" id="to" class="form-control">
                                                </div>
                                                <a href="javascript:void(0)" ng-click="search_now()" class="btn btn-success" style="background-color: #1ee0ac; border-color: #1ee0ac;">
                                                    Search
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div><!-- end card header -->
                    </div>
                    <div class="col-12" style="margin-top: 1rem;">
                        <div class="row">
                            <div class="col-12">
                                <div class="card" style="border-radius:<?php echo $border_tmp; ?>;">
                                    <div class="card-header border-0 align-items-center d-flex" style="border-radius:<?php echo $border_tmp; ?>;">
                                        <h4 class="card-title mb-0 flex-grow-1">{{web_dt.web_link}}</h4>
                                    </div>
                                    <div class="card-header p-0 border-0 bg-soft-light">
                                        <div class="row g-0 text-center">
                                            <div class="col-6 col-sm-6 col-md-2 col-lg-2 col-xl-2" ng-repeat="rec in titles">
                                                <div class="p-3 border border-dashed border-start-0">
                                                    <h6 class="mb-1"><span class="counter-value"
                                                            data-target="7585">{{rec.key}}</span></h6>
                                                    <p class="text-muted mb-0">{{rec.value}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- end card header -->

                                    <div class="card-body p-0 pb-2">
                                        <div class="w-100">
                                            <div id="customer_impression_charts"
                                                data-colors='["--vz-success", "--vz-info", "--vz-danger"]'
                                                class="apex-charts" dir="ltr"></div>
                                        </div>
                                    </div><!-- end card body -->
                                    <br ng-if="total>1">
                                    <div ng-if="total>1" class="row g-0 text-center text-sm-start align-items-center mb-4"
                                        style="margin-left: 2rem; margin-right: 2rem;">
                                        <div class="col-sm-6">
                                            <div>
                                                <p class="mb-sm-0 text-muted">Showing <span class="fw-semibold">{{(page_no2*graph_limit)+1}}</span> to <span class="fw-semibold">{{((page_no2*graph_limit)+graph_limit)}}</span> of <span class="fw-semibold text-decoration-underline">{{ total }}</span> Pages</p>
                                            </div>
                                        </div>
                                        <!-- end col -->
                                        <div class="col-sm-6">
                                            <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">

                                                <!-- Previous -->
                                                <li class="page-item" ng-class="{disabled: page_no2 === 0}">
                                                    <a href="javascript:void(0)" ng-click="page_no2 > 0 && setPageNo(page_no2-1)" class="page-link">Previous</a>
                                                </li>

                                                <!-- Previous Page Number (if exists) -->
                                                <li class="page-item" ng-if="page_no2 > 0">
                                                    <a href="javascript:void(0)" ng-click="setPageNo(page_no2-1)" class="page-link">{{page_no2}}</a>
                                                </li>

                                                <!-- Current Page -->
                                                <li class="page-item active">
                                                    <a href="javascript:void(0)" class="page-link">{{page_no2 + 1}}</a>
                                                </li>

                                                <!-- Next Page Number (if exists) -->
                                                <li class="page-item" ng-if="page_no2 + 1 < total">
                                                    <a href="javascript:void(0)" ng-click="setPageNo(page_no2+1)" class="page-link">{{page_no2 + 2}}</a>
                                                </li>

                                                <!-- Next Button -->
                                                <li class="page-item" ng-class="{disabled: page_no2 + 1 >= total}">
                                                    <a href="javascript:void(0)" ng-click="page_no2 + 1 < total && setPageNo(page_no2+1)" class="page-link">Next</a>
                                                </li>

                                            </ul>
                                        </div>

                                    </div>
                                </div><!-- end card -->
                            </div><!-- end col -->

                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="card card-height-100" style="border-radius:<?php echo $border_tmp; ?>;">
                                    <div class="card-header align-items-center d-flex" style="border-radius:<?php echo $border_tmp; ?>;">
                                        <h4 class="card-title mb-0 flex-grow-1">Users By Country</h4>

                                    </div><!-- end card header -->

                                    <!-- card body -->
                                    <div class="card-body">

                                        <div id="users-by-country" data-colors='["--vz-light"]' class="text-center"
                                            style="height: 252px"></div>

                                        <div class="px-2 py-2 mt-1" ng-repeat="rec in countries1">
                                            <p class="mb-1">{{countryNames[rec.country].name}} <span class="float-end">{{rec.visitors}}</span></p>
                                            <div class="progress mt-2" style="height: 6px;">
                                                <div class="progress-bar progress-bar-striped {{get_clr_country($index)}}"
                                                    role="progressbar" style="width: {{get_bper3(rec)}}%" aria-valuenow="{{get_bper3(rec)}}"
                                                    aria-valuemin="0" aria-valuemax="{{get_bper3(rec)}}">
                                                </div>
                                            </div>
                                        </div>
                                        <br ng-if="total1>1">
                                        <div ng-if="total1>1" class="row g-0 text-center text-sm-start align-items-center mb-4"
                                            style="margin-left: 2rem; margin-right: 2rem;">
                                            <div class="col-sm-6">
                                                <div>
                                                    <p class="mb-sm-0 text-muted">Showing <span class="fw-semibold">{{(page_no3*graph_limit1)+1}}</span> to <span class="fw-semibold">{{((page_no3*graph_limit1)+graph_limit1)}}</span> of <span class="fw-semibold text-decoration-underline">{{ total1 }}</span> Pages</p>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                            <div class="col-sm-6">
                                                <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">

                                                    <!-- Previous -->
                                                    <li class="page-item" ng-class="{disabled: page_no3 === 0}">
                                                        <a href="javascript:void(0)" ng-click="page_no3 > 0 && setPageNo1(page_no3-1)" class="page-link">Previous</a>
                                                    </li>

                                                    <!-- Previous Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no3 > 0">
                                                        <a href="javascript:void(0)" ng-click="setPageNo1(page_no3-1)" class="page-link">{{page_no3}}</a>
                                                    </li>

                                                    <!-- Current Page -->
                                                    <li class="page-item active">
                                                        <a href="javascript:void(0)" class="page-link">{{page_no3 + 1}}</a>
                                                    </li>

                                                    <!-- Next Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no3 + 1 < total1">
                                                        <a href="javascript:void(0)" ng-click="setPageNo1(page_no3+1)" class="page-link">{{page_no3 + 2}}</a>
                                                    </li>

                                                    <!-- Next Button -->
                                                    <li class="page-item" ng-class="{disabled: page_no3 + 1 >= total1}">
                                                        <a href="javascript:void(0)" ng-click="page_no3 + 1 < total1 && setPageNo1(page_no3+1)" class="page-link">Next</a>
                                                    </li>

                                                </ul>
                                            </div>

                                        </div>

                                    </div>
                                    <!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->

                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="card card-height-100" style="border-radius:<?php echo $border_tmp; ?>;">
                                    <div class="card-header align-items-center d-flex" style="border-radius:<?php echo $border_tmp; ?>;">
                                        <h4 class="card-title mb-0 flex-grow-1">Users by Device</h4>

                                    </div><!-- end card header -->
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-6">
                                                <h6 class="text-muted text-uppercase fw-semibold text-truncate fs-12 mb-3">
                                                    Total Devices</h6>
                                                <h4 class="fs- mb-0">{{tdevices}}</h4>
                                                <p class="mb-0 mt-2 text-muted">
                                                    View more details
                                                </p>
                                            </div><!-- end col -->
                                            <div class="col-6">
                                                <div class="text-center">
                                                    <img src="<?php echo base_url(); ?>assets/images/illustrator-1.png" class="img-fluid" alt="">
                                                </div>
                                            </div><!-- end col -->
                                        </div><!-- end row -->
                                        <div class="mt-3 pt-2">
                                            <div class="progress progress-lg rounded-pill">
                                                <div class="progress-bar {{get_clr_country(rec)}}"
                                                    ng-repeat="rec in devices1"
                                                    role="progressbar" style="width: {{get_bper(rec)}}%"
                                                    aria-valuenow="{{get_bper(rec)}}" aria-valuemin="0" aria-valuemax="100"></div>

                                            </div>
                                        </div><!-- end -->

                                        <div class="mt-3 pt-2">
                                            <div class="d-flex mb-2" ng-repeat="rec in devices2">
                                                <div class="flex-grow-1">
                                                    <p class="text-truncate text-muted fs-14 mb-0">
                                                        <i
                                                            class="mdi mdi-circle align-middle {{get_clr_country1(rec)}} me-2"></i>{{rec.browser}}
                                                    </p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <p class="mb-0">{{get_bper(rec)}}</p>
                                                </div>
                                            </div><!-- end -->

                                        </div><!-- end -->

                                        <br ng-if="total2>1">
                                        <div ng-if="total2>1" class="row g-0 text-center text-sm-start align-items-center mb-4"
                                            style="margin-left: 2rem; margin-right: 2rem;">
                                            <div class="col-sm-6">
                                                <div>
                                                    <p class="mb-sm-0 text-muted">Showing <span class="fw-semibold">{{(page_no4*graph_limit2)+1}}</span> to <span class="fw-semibold">{{((page_no4*graph_limit2)+graph_limit2)}}</span> of <span class="fw-semibold text-decoration-underline">{{ total2 }}</span> Pages</p>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                            <div class="col-sm-6">
                                                <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">

                                                    <!-- Previous -->
                                                    <li class="page-item" ng-class="{disabled: page_no4 === 0}">
                                                        <a href="javascript:void(0)" ng-click="page_no4 > 0 && setPageNo2(page_no4-1)" class="page-link">Previous</a>
                                                    </li>

                                                    <!-- Previous Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no4 > 0">
                                                        <a href="javascript:void(0)" ng-click="setPageNo2(page_no4-1)" class="page-link">{{page_no4}}</a>
                                                    </li>

                                                    <!-- Current Page -->
                                                    <li class="page-item active">
                                                        <a href="javascript:void(0)" class="page-link">{{page_no4 + 1}}</a>
                                                    </li>

                                                    <!-- Next Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no4 + 1 < total2">
                                                        <a href="javascript:void(0)" ng-click="setPageNo2(page_no4+1)" class="page-link">{{page_no4 + 2}}</a>
                                                    </li>

                                                    <!-- Next Button -->
                                                    <li class="page-item" ng-class="{disabled: page_no4 + 1 >= total2}">
                                                        <a href="javascript:void(0)" ng-click="page_no4 + 1 < total2 && setPageNo2(page_no4+1)" class="page-link">Next</a>
                                                    </li>

                                                </ul>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->

                        </div> <!-- end row-->

                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="card card-height-100" style="border-radius:<?php echo $border_tmp; ?>;">
                                    <div class="card-header align-items-center d-flex" style="border-radius:<?php echo $border_tmp; ?>;">
                                        <h4 class="card-title mb-0 flex-grow-1">Top Sources</h4>
                                    </div><!-- end card header -->
                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table class="table align-middle table-borderless table-centered table-nowrap mb-0">
                                                <thead class="text-muted table-light">
                                                    <tr>
                                                        <th scope="col" style="width: 62;">Active Source</th>
                                                        <th scope="col">Visitors</th>
                                                        <th scope="col">Percentage</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="rec in top_sources">
                                                        <td>
                                                            <a href="javascript:void(0);">{{rec.source}}</a>
                                                        </td>
                                                        <td>{{rec.visitors}}</td>
                                                        <td>{{get_bper1(rec)}}</td>
                                                    </tr><!-- end -->
                                                </tbody><!-- end tbody -->
                                            </table><!-- end table -->
                                        </div><!-- end -->
                                         <br ng-if="total3>1">
                                        <div ng-if="total3>1" class="row g-0 text-center text-sm-start align-items-center mb-4"
                                            style="margin-left: 2rem; margin-right: 2rem;">
                                            <div class="col-sm-6">
                                                <div>
                                                    <p class="mb-sm-0 text-muted">Showing <span class="fw-semibold">{{(page_no5*graph_limit3)+1}}</span> to <span class="fw-semibold">{{((page_no5*graph_limit3)+graph_limit3)}}</span> of <span class="fw-semibold text-decoration-underline">{{ total3 }}</span> Pages</p>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                            <div class="col-sm-6">
                                                <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">

                                                    <!-- Previous -->
                                                    <li class="page-item" ng-class="{disabled: page_no5 === 0}">
                                                        <a href="javascript:void(0)" ng-click="page_no5 > 0 && setPageNo3(page_no5-1)" class="page-link">Previous</a>
                                                    </li>

                                                    <!-- Previous Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no5 > 0">
                                                        <a href="javascript:void(0)" ng-click="setPageNo3(page_no5-1)" class="page-link">{{page_no5}}</a>
                                                    </li>

                                                    <!-- Current Page -->
                                                    <li class="page-item active">
                                                        <a href="javascript:void(0)" class="page-link">{{page_no5 + 1}}</a>
                                                    </li>

                                                    <!-- Next Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no5 + 1 < total3">
                                                        <a href="javascript:void(0)" ng-click="setPageNo3(page_no5+1)" class="page-link">{{page_no5 + 2}}</a>
                                                    </li>

                                                    <!-- Next Button -->
                                                    <li class="page-item" ng-class="{disabled: page_no5 + 1 >= total3}">
                                                        <a href="javascript:void(0)" ng-click="page_no5 + 1 < total3 && setPageNo3(page_no5+1)" class="page-link">Next</a>
                                                    </li>

                                                </ul>
                                            </div>

                                        </div>
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="card card-height-100" style="border-radius:<?php echo $border_tmp; ?>;">
                                    <div class="card-header align-items-center d-flex" style="border-radius:<?php echo $border_tmp; ?>;">
                                        <h4 class="card-title mb-0 flex-grow-1">Top Pages</h4>

                                    </div><!-- end card header -->
                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table class="table align-middle table-borderless table-centered table-nowrap mb-0">
                                                <thead class="text-muted table-light">
                                                    <tr>
                                                        <th scope="col" style="width: 62;">Active Page</th>
                                                        <th scope="col">Visitors</th>
                                                        <th scope="col">Percentage</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="rec in top_pages" ng-if="$index<5">
                                                        <td>
                                                            <a href="javascript:void(0);">{{rec.page}}</a>
                                                        </td>
                                                        <td>{{rec.visitors}}</td>
                                                        <td>{{get_bper2(rec)}}</td>
                                                    </tr><!-- end -->
                                                </tbody><!-- end tbody -->
                                            </table><!-- end table -->
                                        </div><!-- end -->
                                         <br ng-if="total4>1">
                                        <div ng-if="total4>1" class="row g-0 text-center text-sm-start align-items-center mb-4"
                                            style="margin-left: 2rem; margin-right: 2rem;">
                                            <div class="col-sm-6">
                                                <div>
                                                    <p class="mb-sm-0 text-muted">Showing <span class="fw-semibold">{{(page_no6*graph_limit4)+1}}</span> to <span class="fw-semibold">{{((page_no6*graph_limit4)+graph_limit4)}}</span> of <span class="fw-semibold text-decoration-underline">{{ total4 }}</span> Pages</p>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                            <div class="col-sm-6">
                                                <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">

                                                    <!-- Previous -->
                                                    <li class="page-item" ng-class="{disabled: page_no6 === 0}">
                                                        <a href="javascript:void(0)" ng-click="page_no6 > 0 && setPageNo4(page_no6-1)" class="page-link">Previous</a>
                                                    </li>

                                                    <!-- Previous Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no6 > 0">
                                                        <a href="javascript:void(0)" ng-click="setPageNo4(page_no6-1)" class="page-link">{{page_no6}}</a>
                                                    </li>

                                                    <!-- Current Page -->
                                                    <li class="page-item active">
                                                        <a href="javascript:void(0)" class="page-link">{{page_no6 + 1}}</a>
                                                    </li>

                                                    <!-- Next Page Number (if exists) -->
                                                    <li class="page-item" ng-if="page_no6 + 1 < total4">
                                                        <a href="javascript:void(0)" ng-click="setPageNo4(page_no6+1)" class="page-link">{{page_no6 + 2}}</a>
                                                    </li>

                                                    <!-- Next Button -->
                                                    <li class="page-item" ng-class="{disabled: page_no6 + 1 >= total4}">
                                                        <a href="javascript:void(0)" ng-click="page_no6 + 1 < total4 && setPageNo4(page_no6+1)" class="page-link">Next</a>
                                                    </li>

                                                </ul>
                                            </div>

                                        </div>
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div>
                        </div><!-- end row -->
                    </div>

                </div>

            </div>
            <!-- container-fluid -->
        </div>
        <div ng-if="isChat===1" class="chat-wrapper d-lg-flex gap-1 mx-n4 mt-n4 p-1 fixed-box"
            style="<?php if ($isMobile) {
                        echo "width: 100%;";
                    } else {
                        echo "width: 30%;";
                    } ?>">

            <div class="user-chat1 w-100">

                <div class="chat-content d-lg-flex">
                    <!-- start chat conversation section -->
                    <div class="w-100">
                        <!-- conversation user -->
                        <div class="position-relative">
                            <div class="p-3 user-chat1-topbar" style="background-color: #1ee0ac; color:#fff; border-radius: 1rem;">
                                <div class="row align-items-center">
                                    <div class="col-sm-4 col-8">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 d-block d-lg-none me-3">
                                                <a href="javascript: void(0);" class="user-chat1-remove fs-18 p-1"><i class="ri-arrow-left-s-line align-bottom"></i></a>
                                            </div>
                                            <div class="flex-grow-1 ">
                                                <div class="d-flex align-items-center">

                                                    <div class="flex-grow-1">
                                                        <h5 class="text-truncate mb-0 fs-16">
                                                            <a class="text-reset username" data-bs-toggle="offcanvas" href="#userProfileCanvasExample"
                                                                aria-controls="userProfileCanvasExample" style="color:#fff!important;">Ai Assitant</a>
                                                        </h5>
                                                        <p class="text-truncate text-muted fs-14 mb-0 userStatus" style="color:#fff!important;"><small>Online</small></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-4">
                                        <ul class="list-inline user-chat1-nav text-end mb-0">
                                            <li class="list-inline-item m-0">
                                                <div class="dropdown" style="color:#fff!important;">
                                                    <button ng-click="open_chat()" class="btn btn-ghost-light btn-icon" type="button">
                                                        <!-- Remix Icon Close Button -->
                                                        <i class="ri-close-line" style="font-size: 24px; color: currentColor;"></i>

                                                    </button>

                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <!-- end chat user head -->

                            <div class="position-relative">
                                <div class="chat-conversation p-3 p-lg-4 " id="my_msg_45" data-simplebar>
                                    <ul class="list-unstyled chat-conversation-list">
                                        <li class="chat-list {{getCtype(rec)}}" ng-repeat="rec in msgs">
                                            <div class="conversation-list">

                                                <div class="user-chat1-scontent">
                                                    <div class="ctext-wrap">
                                                        <div class="ctext-wrap-content">
                                                            <p class="mb-0 ctext-content"
                                                                ng-if="check_msg(rec.msg_txt)===0">{{rec.msg_txt}}</p>
                                                            <p class="mb-0 ctext-content"
                                                                ng-if="check_msg(rec.msg_txt)===1" ng-bind-html="trustHtml(rec.msg_txt)"></p>
                                                        </div>

                                                    </div>
                                                    <div class="conversation-name">
                                                        <small class="text-muted time">{{getDur(rec.msg_datetime)}}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="chat-input-section p-3 p-lg-4">

                                <form ng-submit="send_msg()">
                                    <div class="row g-0 align-items-center">

                                        <div class="col">
                                            <div class="chat-input-feedback">
                                                Please Enter a Message
                                            </div>
                                            <input type="text"
                                                class="form-control chat-input bg-light border-light" id="msg_box" placeholder="Type your message..." autocomplete="off">
                                        </div>
                                        <div class="col-auto">
                                            <div class="chat-input-links ms-2">
                                                <div class="links-list-item">
                                                    <button type="submit"
                                                        class="btn btn-success chat-send waves-effect waves-light"
                                                        style="background-color: #1ee0ac; border-color: #1ee0ac;">
                                                        <i class="ri-send-plane-2-fill align-bottom"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>

                            <div class="replyCard">
                                <div class="card mb-0">
                                    <div class="card-body py-3">
                                        <div class="replymessage-block mb-0 d-flex align-items-start">
                                            <div class="flex-grow-1">
                                                <h5 class="conversation-name"></h5>
                                                <p class="mb-0"></p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button type="button" id="close_toggle" class="btn btn-sm btn-link mt-n2 me-n3 fs-18">
                                                    <i class="bx bx-x align-middle"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->
    <div class="customizer-setting" id="chatBt456" ng-click="open_chat()" style="display: none;">
        <div class="btn-info btn-rounded shadow-lg btn btn-icon btn-lg p-2" style="background-color: #1ee0ac; border-color: #1ee0ac;">
            <i class='mdi mdi-chat fs-22'></i>
        </div>

    </div>

    <div class="loader-overlay" id="myPreloader123" style="display:none;">
        <i class="mdi mdi-loading mdi-spin loader-icon"></i>
    </div>


    <script>
        <?php include('apis/other.js'); ?>
    </script>
    <!-- JAVASCRIPT -->
    <script src="<?php echo base_url(); ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/node-waves/waves.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/feather-icons/feather.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/plugins.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/jsvectormap/maps/world-merc.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/apexcharts/apexcharts.min.js"></script>

</body>


</html>