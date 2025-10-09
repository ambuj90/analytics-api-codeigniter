<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/feather/feather.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/typicons/typicons.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/js/select.dataTables.min.css">
    <link rel="stylesheet" href="https://demo.bootstrapdash.com/star-admin-2-pro/themes/vertical-default-light/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="<?php echo base_url() . 'assets' ?>/js/angular.min.js"></script>
    <script src="<?php echo base_url() . 'assets' ?>/js/angular-route.min.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/vertical-layout-light/style.css">
    <script>
        <?php include('apis/master_data.php'); ?>
    </script>
    <style>
        .chatbox {
            position: fixed;
            border-radius: .5rem;
            bottom: 1rem;
            right: 1rem;
            width: 22rem;
            height: 30rem;
            z-index: 10000;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            background: #fff;
        }


        .chatbox-header {
            background: #1F3BB3;
            border-radius: .5rem;
            color: #fff;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
        }

        .chatbox-header .ai-icon {
            background: #fff;
            border-radius: 50%;
            color: #1F3BB3;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
            font-weight: bold;
            margin-right: 10px;
        }

        .chatbox-header .ai-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chatbox-header .close-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
        }

        .chatbox-body {
            flex: 1;
            display: flex;
            flex-direction: column-reverse;
            /* messages start from bottom */
            overflow-y: auto;
            padding: 12px;
            background: #f9f9f9;
        }

        .message {
            padding: 8px 12px;
            border-radius: 12px;
            margin-top: 10px;
            max-width: 80%;
            font-size: 14px;
            word-wrap: break-word;
        }

        .incoming {
            background: #e5e5e5;
            color: #000;
            align-self: flex-start;
        }

        .outgoing {
            background: #1F3BB3;
            color: #fff;
            align-self: flex-end;
        }

        .timestamp {
            display: block;
            font-size: 10px;
            opacity: 0.6;
            margin-top: 3px;
        }

        .chatbox-footer {
            border-top: 1px solid #ddd;
            display: flex;
            align-items: center;
            padding: 8px;
        }

        .chatbox-footer input {
            border: none;
            outline: none;
            flex: 1;
            padding: 8px;
            font-size: 14px;
        }

        .chatbox-footer button {
            border: none;
            background: none;
            color: #1F3BB3;
            font-size: 18px;
            margin-left: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body class="with-welcome-text" id="main_body" ng-app="crmApp456" ng-controller="chatCon" ng-init="get_user_dt()">
    <input type="hidden" id="web_id" value="<?php echo $web_id; ?>" />
    <input type="hidden" id="user_id" value="<?php echo $user_id; ?>" />
    <div class="container-scroller" ng-init="get_user_dt1()">
        <div class="container-fluid" ng-init="get_user_dt2()">
            <!-- page-body-wrapper -->
            <div class="">
                <!-- main-panel -->
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="home-tab">
                                <div class="d-sm-flex align-items-center justify-content-between">
                                    <div>
                                        <h5>Hello!! {{user_dt.name}}</h5>
                                    </div>
                                    <div>
                                        <div class="align-items-center" style="display: flex;">
                                            <select id="my_web" ng-model="my_web" ng-change="set_web()" class="form-control">
                                                <option ng-repeat="rec in records" ng-if="rec.web_id===web_dt.web_id" value="{{rec.web_id}}" selected>{{rec.web_link}}</option>
                                                <option ng-repeat="rec in records" ng-if="rec.web_id!=web_dt.web_id" value="{{rec.web_id}}">{{rec.web_link}}</option>
                                            </select>
                                            &nbsp;&nbsp;&nbsp;&nbsp;
                                            <select id="filter_val" ng-model="filter_val" ng-change="set_val1()" class="form-control w-md">
                                                <option value="today">Today</option>
                                                <option value="last_7_days">Last 7 Days</option>
                                                <option value="last_month" selected>Last 30 Days</option>
                                                <option value="last_12_months">Last 12 Months</option>
                                                <option value="custom">Custom Range</option>
                                            </select>
                                            &nbsp;&nbsp;
                                            <div ng-if="fval==='custom'" class="" style="margin-right: .5rem;">
                                                <input type="date" id="from" class="form-control">
                                            </div>
                                            <div ng-if="fval==='custom'" class="" style="margin-right: .5rem;">
                                                <input type="date" id="to" class="form-control">
                                            </div>
                                            <button href="javascript:void(0)" class="btn btn-primary text-white" style="height: 2.7rem; width: 5rem; margin-top:.7rem;"> Search</button>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="tab-content tab-content-basic">
                                    <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="statistics-details d-flex align-items-center justify-content-between">
                                                    <div ng-repeat="rec in titles">
                                                        <p class="statistics-title">{{rec.key}}</p>
                                                        <h3 class="rate-percentage">{{rec.value}}</h3>
                                                        <!-- <p class="text-danger d-flex"><i class="mdi mdi-menu-down"></i><span>-0.5%</span></p> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 d-flex flex-column">
                                                <div class="row flex-grow">
                                                    <div class="col-12 col-lg-4 col-lg-12 grid-margin stretch-card">
                                                        <div class="card card-rounded">
                                                            <div class="card-body">
                                                                <div class="d-sm-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <h4 class="card-title card-title-dash">Your Website Progress</h4>
                                                                        <h5 class="card-subtitle card-subtitle-dash">
                                                                            Track, measure, and visualize your website growth and performance effectively.
                                                                        </h5>
                                                                    </div>
                                                                    <div id="performanceLine-legend"></div>
                                                                </div>
                                                                <div class="chartjs-wrapper mt-4">
                                                                    <canvas id="performanceLine" width=""></canvas>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row flex-grow">
                                            <div class="col-8 grid-margin stretch-card">
                                                <div class="card card-rounded table-darkBGImg">
                                                    <div class="card-body">
                                                        <div class="col-sm-8">
                                                            <h3 class="text-white upgrade-info mb-0">
                                                                Enhance your <span class="fw-bold">Campaign</span> for better outreach
                                                            </h3>
                                                            <a href="#" class="btn btn-info upgrade-btn">Upgrade Account!</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 d-flex flex-column">
                                                <div class="row flex-grow">
                                                    <div class="col-md-6 col-lg-12 grid-margin stretch-card">
                                                        <div class="card bg-primary card-rounded">
                                                            <div class="card-body pb-0">
                                                                <h4 class="card-title card-title-dash text-white mb-4">Total Visitors</h4>
                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <p class="status-summary-ight-white mb-1">Realtime Visitors</p>
                                                                        <h2 class="text-info">{{report_dt.realtime_visitors}}</h2>
                                                                    </div>
                                                                    <div class="col-sm-8">
                                                                        <div class="status-summary-chart-wrapper pb-4">
                                                                            <canvas id="status-summary"></canvas>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-lg-12 grid-margin stretch-card">
                                                        <div class="card card-rounded">
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <div class="d-flex justify-content-between align-items-center mb-2 mb-sm-0">
                                                                            <div class="circle-progress-width">
                                                                                <div id="totalVisitors" class="progressbar-js-circle pr-2"></div>
                                                                            </div>
                                                                            <div>
                                                                                <p class="text-small mb-2">Total Sources</p>
                                                                                <h4 class="mb-0 fw-bold">{{tsources}}</h4>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div class="circle-progress-width">
                                                                                <div id="visitperday" class="progressbar-js-circle pr-2"></div>
                                                                            </div>
                                                                            <div>
                                                                                <p class="text-small mb-2">Total Pages</p>
                                                                                <h4 class="mb-0 fw-bold">{{tpages}}</h4>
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

                                        <div class="row">
                                            <div class="col-lg-8 d-flex flex-column">
                                                <div class="row flex-grow">
                                                    <div class="col-12 grid-margin stretch-card">
                                                        <div class="card card-rounded">
                                                            <div class="card-body">
                                                                <div class="d-sm-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <h4 class="card-title card-title-dash">Sources Report</h4>
                                                                        <p class="card-subtitle card-subtitle-dash">
                                                                            Displays detailed insights about the origin of your website traffic.
                                                                        </p>
                                                                    </div>

                                                                </div>
                                                                <div class="d-sm-flex align-items-center mt-1 justify-content-between">
                                                                    <div class="d-sm-flex align-items-center mt-4 justify-content-between">

                                                                        <h4 class="me-2">Total Sources</h4>
                                                                        <h2 class="me-2 fw-bold">{{tcountries}}</h2>
                                                                    </div>
                                                                    <div class="me-3">
                                                                        <div id="marketingOverview-legend"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="chartjs-bar-wrapper mt-3">
                                                                    <canvas id="marketingOverview"></canvas>
                                                                </div>
                                                                <hr>
                                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                                    <h4 class="card-title card-title-dash">Source</h4>
                                                                    <p class="mb-0">Visitors</p>
                                                                </div>
                                                                <ul class="bullet-line-list">
                                                                    <li ng-repeat="rec in top_sources">
                                                                        <div class="d-flex justify-content-between">
                                                                            <div><span class="text-light-green">{{rec.source}}</div>
                                                                            <p>{{rec.visitors}}</p>
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                                <hr>
                                                                <div class="dataTables_paginate paging_simple_numbers" id="order-listing_paginate" style="margin-left: 75%;">
                                                                    <ul class="pagination">
                                                                        <li class="paginate_button page-item previous disabled" id="order-listing_previous">
                                                                            <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                tabindex="-1"
                                                                                v-if="page_no5>0" ng-click="setPageNo3(page_no5-1)"
                                                                                class="page-link">Previous</a>
                                                                        </li>
                                                                        <li class="paginate_button page-item active">
                                                                            <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                tabindex="-1" class="page-link" href="javascript:void(0)">{{ (page_no5+1) }}</a>
                                                                        </li>
                                                                        <li class="paginate_button page-item next disabled" id="order-listing_next">
                                                                            <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                tabindex="-1" class="page-link" href="javascript:void(0)" ng-click="setPageNo3(page_no5+1)">Next</a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-lg-4 d-flex flex-column">

                                                <div class="row flex-grow">
                                                    <div class="col-12 grid-margin stretch-card">
                                                        <div class="card card-rounded">
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                                                            <h4 class="card-title card-title-dash">Users by Device</h4>
                                                                        </div>
                                                                        <div>
                                                                            <canvas class="my-auto" id="doughnutChart"></canvas>
                                                                        </div>
                                                                        <div id="doughnutChart-legend" class="mt-5 text-center"></div>
                                                                        <hr>
                                                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                                                            <h4 class="card-title card-title-dash">Device</h4>
                                                                            <p class="mb-0">Visitors</p>
                                                                        </div>
                                                                        <ul class="bullet-line-list">
                                                                            <li ng-repeat="rec in devices2">
                                                                                <div class="d-flex justify-content-between">
                                                                                    <div><span class="text-light-green">{{rec.browser}}</div>
                                                                                    <p>{{rec.visitors}}</p>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                        <hr>
                                                                        <div class="dataTables_paginate paging_simple_numbers"
                                                                            id="order-listing_paginate" style="margin-left: 50%;">
                                                                            <ul class="pagination">
                                                                                <li class="paginate_button page-item previous disabled" id="order-listing_previous">
                                                                                    <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                        tabindex="-1"
                                                                                        v-if="page_no4>0" ng-click="setPageNo2(page_no4-1)"
                                                                                        class="page-link">Previous</a>
                                                                                </li>
                                                                                <li class="paginate_button page-item active">
                                                                                    <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                        tabindex="-1" class="page-link" href="javascript:void(0)">{{ (page_no4+1) }}</a>
                                                                                </li>
                                                                                <li class="paginate_button page-item next disabled" id="order-listing_next">
                                                                                    <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                        tabindex="-1" class="page-link" href="javascript:void(0)" ng-click="setPageNo2(page_no4+1)">Next</a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-8 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h4 class="card-title">Users by Country</h4>
                                                        <div class="google-chart-container">
                                                            <div id="regions-chart" class="google-charts"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 grid-margin stretch-card">
                                                <div class="row flex-grow">
                                                    <div class="col-12 grid-margin stretch-card">
                                                        <div class="card card-rounded">
                                                            <div class="card-body">
                                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                                    <h4 class="card-title card-title-dash">Top Pages</h4>
                                                                    <p class="mb-0">Visits</p>
                                                                </div>
                                                                <ul class="bullet-line-list">
                                                                    <li ng-repeat="rec in top_pages">
                                                                        <div class="d-flex justify-content-between">
                                                                            <div><span class="text-light-green">{{rec.page}}</div>
                                                                            <p>{{rec.visitors}}</p>
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                                <hr>
                                                                <div class="dataTables_paginate paging_simple_numbers" id="order-listing_paginate" style="margin-left: 50%;">
                                                                    <ul class="pagination">
                                                                        <li class="paginate_button page-item previous disabled" id="order-listing_previous">
                                                                            <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                tabindex="-1"
                                                                                v-if="page_no6>0" ng-click="setPageNo4(page_no6-1)"
                                                                                class="page-link">Previous</a>
                                                                        </li>
                                                                        <li class="paginate_button page-item active">
                                                                            <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                tabindex="-1" class="page-link" href="javascript:void(0)">{{ (page_no6+1) }}</a>
                                                                        </li>
                                                                        <li class="paginate_button page-item next disabled" id="order-listing_next">
                                                                            <a aria-controls="order-listing" aria-disabled="true" role="link" data-dt-idx="next"
                                                                                tabindex="-1" class="page-link" href="javascript:void(0)" ng-click="setPageNo4(page_no6+1)">Next</a>
                                                                        </li>
                                                                    </ul>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="chatbox" ng-if="isChat===1">
        <!-- Header -->
        <div class="chatbox-header">
            <div class="ai-info">
                <div class="ai-icon">AI</div>
                AI Assistant
            </div>
            <button class="close-btn" ng-click="open_chat()">
                &times;
            </button>
        </div>
        <!-- Body -->
        <div class="chatbox-body d-flex flex-column" id="my_msg_45">
            <div class="message {{getCtype(rec)}}" ng-repeat="rec in msgs">
                <p  ng-if="check_msg(rec.msg_txt)===0">{{rec.msg_txt}}</p>
                <p  ng-if="check_msg(rec.msg_txt)===1" ng-bind-html="trustHtml(rec.msg_txt)"></p>
                <span class="timestamp">
                    {{getDur(rec.msg_datetime)}}
                </span>
            </div>
        </div>
        <!-- Footer -->
        <form ng-submit="send_msg()" class="chatbox-footer">
            <input 
                type="text" 
                id="msg_box"
                placeholder="Write your message here..."
                autocomplete="off">
            <button type="submit"><i class="fas fa-paper-plane"></i></button>
        </form>
    </div>
    <div class="customizer-setting" id="chatBt456" ng-click="open_chat()" style="display: none;"></div>
    <script>
        <?php include('apis/other.js'); ?>
    </script>
    <script src="<?php echo base_url(); ?>assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/chart.js/chart.umd.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/progressbar.js/progressbar.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/off-canvas.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/hoverable-collapse.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/template.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/settings.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/todolist.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/jquery.cookie.js" type="text/javascript"></script>


</body>

</html>