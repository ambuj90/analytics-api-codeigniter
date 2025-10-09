
<div class="customizer-setting d-none d-md-block">
    <div class="btn-info btn-rounded shadow-lg btn btn-icon btn-lg p-2" data-bs-toggle="offcanvas"
        data-bs-target="#theme-settings-offcanvas" aria-controls="theme-settings-offcanvas">
        <i class='mdi mdi-spin mdi-cog-outline fs-22'></i>
    </div>
</div>

<!-- Theme Settings -->
<div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-settings-offcanvas">
    
    <div class="offcanvas-body p-0">
        <div data-simplebar class="h-100">
           <div class="chat-wrapper d-lg-flex gap-1 mx-n4 mt-n4 p-1">

            <div class="user-chat w-100">

                <div class="chat-content d-lg-flex" style="margin-top: 2rem;">
                    <!-- start chat conversation section -->
                    <div class="w-100">
                        <!-- conversation user -->
                        <div class="position-relative">
                            <div class="p-3 user-chat-topbar">
                                <div class="row align-items-center">
                                    <div class="col-sm-4 col-8">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 d-block d-lg-none me-3">
                                                <a href="javascript: void(0);" class="user-chat-remove fs-18 p-1"><i class="ri-arrow-left-s-line align-bottom"></i></a>
                                            </div>
                                            <div class="flex-grow-1 ">
                                                <div class="d-flex align-items-center">

                                                    <div class="flex-grow-1">
                                                        <h5 class="text-truncate mb-0 fs-16">
                                                            <a class="text-reset username" data-bs-toggle="offcanvas" href="#userProfileCanvasExample"
                                                                aria-controls="userProfileCanvasExample">Ai Assitant</a>
                                                        </h5>
                                                        <p class="text-truncate text-muted fs-14 mb-0 userStatus"><small>Online</small></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-4">
                                        <ul class="list-inline user-chat-nav text-end mb-0">
                                            <li class="list-inline-item m-0">
                                                <div class="dropdown">
                                                    <button class="btn btn-ghost-secondary btn-icon" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" fdprocessedid="thwbhs">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search icon-sm">
                                                            <circle cx="11" cy="11" r="8"></circle>
                                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu p-0 dropdown-menu-end dropdown-menu-lg">
                                                        <div class="p-2">
                                                            <div class="search-box">
                                                                <input type="text" class="form-control bg-light border-light" placeholder="Search here..." onkeyup="searchMessages()" id="searchMessage">
                                                                <i class="ri-search-2-line search-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>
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

                                                <div class="user-chat-scontent">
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
                                    <!-- end chat-conversation-list -->

                                </div>
                            </div>

                            <!-- end chat-conversation -->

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
                                                    <button type="submit" class="btn btn-success chat-send waves-effect waves-light">
                                                        <i class="ri-send-plane-2-fill align-bottom"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    </div>
</div>