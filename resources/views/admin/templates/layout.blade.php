<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="enable" data-theme="default" data-theme-colors="default">

<head>

    <meta charset="utf-8" />
    <title>{{$page_heading}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('/')}}admin_assets/assets/images/favicon.ico">

    <!-- plugin css -->
    <link href="{{asset('/')}}admin_assets/assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />

    <!-- Layout config Js -->
    <script src="{{asset('/')}}admin_assets/assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="{{asset('/')}}admin_assets/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{asset('/')}}admin_assets/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{asset('/')}}admin_assets/assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{asset('/')}}admin_assets/assets/css/custom.min.css" rel="stylesheet" type="text/css" />

    <link href="{{asset('/')}}admin_assets/assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <!-- custom them Css-->
    <link href="{{asset('/')}}admin_assets/assets/css/custom-theme.css" rel="stylesheet" type="text/css" />

    @yield('head')

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar" class="header-main">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="#" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{asset('/')}}admin_assets/assets/images/cabby-icon.png" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{asset('/')}}admin_assets/assets/images/logo-dark.png" alt="" height="17">
                                </span>
                            </a>

                            <a href="#" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{asset('/')}}admin_assets/assets/images/cabby-logo-yellow.png" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{asset('/')}}admin_assets/assets/images/cabby-logo-yellow.png" alt="" height="17">
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger material-shadow-none" id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>

                        <!-- App Search-->
                        <form class="app-search d-none d-md-block">
                            <div class="position-relative">
                                <input type="text" class="form-control" placeholder="Search..." autocomplete="off" id="search-options" value="">
                                <span class="mdi mdi-magnify search-widget-icon"></span>
                                <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none" id="search-close-options"></span>
                            </div>
                            <div class="dropdown-menu dropdown-menu-lg" id="search-dropdown">
                                <div data-simplebar style="max-height: 320px;">
                                    <!-- item-->
                                    <div class="dropdown-header">
                                        <h6 class="text-overflow text-muted mb-0 text-uppercase">Recent Searches</h6>
                                    </div>

                                    <div class="dropdown-item bg-transparent text-wrap">
                                        <a href="#" class="btn btn-soft-secondary btn-sm rounded-pill">how to setup <i class="mdi mdi-magnify ms-1"></i></a>
                                        <a href="#" class="btn btn-soft-secondary btn-sm rounded-pill">buttons <i class="mdi mdi-magnify ms-1"></i></a>
                                    </div>
                                    <!-- item-->
                                    <div class="dropdown-header mt-2">
                                        <h6 class="text-overflow text-muted mb-1 text-uppercase">Pages</h6>
                                    </div>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-bubble-chart-line align-middle fs-18 text-muted me-2"></i>
                                        <span>Analytics Dashboard</span>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-lifebuoy-line align-middle fs-18 text-muted me-2"></i>
                                        <span>Help Center</span>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-user-settings-line align-middle fs-18 text-muted me-2"></i>
                                        <span>My account settings</span>
                                    </a>

                                    <!-- item-->
                                    <div class="dropdown-header mt-2">
                                        <h6 class="text-overflow text-muted mb-2 text-uppercase">Members</h6>
                                    </div>

                                    <div class="notification-list">
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-2.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-grow-1">
                                                    <h6 class="m-0">Angela Bernier</h6>
                                                    <span class="fs-11 mb-0 text-muted">Manager</span>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-3.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-grow-1">
                                                    <h6 class="m-0">David Grasso</h6>
                                                    <span class="fs-11 mb-0 text-muted">Web Designer</span>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-5.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-grow-1">
                                                    <h6 class="m-0">Mike Bunch</h6>
                                                    <span class="fs-11 mb-0 text-muted">React Developer</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="text-center pt-3 pb-1">
                                    <a href="#" class="btn btn-primary btn-sm">View All Results <i class="ri-arrow-right-line ms-1"></i></a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex align-items-center">

                        <div class="dropdown d-md-none topbar-head-dropdown header-item">
                            <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle" id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-search fs-22"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-search-dropdown">
                                <form class="p-3">
                                    <div class="form-group m-0">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                                            <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>


                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle" data-toggle="fullscreen">
                                <i class='bx bx-fullscreen fs-22'></i>
                            </button>
                        </div>

                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode">
                                <i class='bx bx-moon fs-22'></i>
                            </button>
                        </div>

                        <div class="dropdown topbar-head-dropdown ms-1 header-item d-none" id="notificationDropdown">
                            <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                                <i class='bx bx-bell fs-22'></i>
                                <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">3<span class="visually-hidden">unread messages</span></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown">

                                <div class="dropdown-head bg-primary bg-pattern rounded-top">
                                    <div class="p-3">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h6 class="m-0 fs-16 fw-semibold text-white"> Notifications </h6>
                                            </div>
                                            <div class="col-auto dropdown-tabs">
                                                <span class="badge bg-light text-body fs-13"> 4 New</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="px-2 pt-2">
                                        <ul class="nav nav-tabs dropdown-tabs nav-tabs-custom" data-dropdown-tabs="true" id="notificationItemsTab" role="tablist">
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link active" data-bs-toggle="tab" href="#all-noti-tab" role="tab" aria-selected="true">
                                                    All (4)
                                                </a>
                                            </li>
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link" data-bs-toggle="tab" href="#messages-tab" role="tab" aria-selected="false">
                                                    Messages
                                                </a>
                                            </li>
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link" data-bs-toggle="tab" href="#alerts-tab" role="tab" aria-selected="false">
                                                    Alerts
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>

                                <div class="tab-content position-relative" id="notificationItemsTabContent">
                                    <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab" role="tabpanel">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0">
                                                        <span class="avatar-title bg-info-subtle text-info rounded-circle fs-16">
                                                            <i class="bx bx-badge-check"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-2 lh-base">Your <b>Elite</b> author Graphic
                                                                Optimization <span class="text-secondary">reward</span> is
                                                                ready!
                                                            </h6>
                                                        </a>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> Just 30 sec ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="all-notification-check01">
                                                            <label class="form-check-label" for="all-notification-check01"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-2.jpg" class="me-3 rounded-circle avatar-xs flex-shrink-0" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Angela Bernier</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Answered to your comment on the cash flow forecast's
                                                                graph 🔔.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 48 min ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="all-notification-check02">
                                                            <label class="form-check-label" for="all-notification-check02"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0">
                                                        <span class="avatar-title bg-danger-subtle text-danger rounded-circle fs-16">
                                                            <i class='bx bx-message-square-dots'></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-2 fs-13 lh-base">You have received <b class="text-success">20</b> new messages in the conversation
                                                            </h6>
                                                        </a>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 2 hrs ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="all-notification-check03">
                                                            <label class="form-check-label" for="all-notification-check03"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-8.jpg" class="me-3 rounded-circle avatar-xs flex-shrink-0" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Maureen Gibson</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 4 hrs ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="all-notification-check04">
                                                            <label class="form-check-label" for="all-notification-check04"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="my-3 text-center view-all">
                                                <button type="button" class="btn btn-soft-success waves-effect waves-light">View
                                                    All Notifications <i class="ri-arrow-right-line align-middle"></i></button>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="tab-pane fade py-2 ps-2" id="messages-tab" role="tabpanel" aria-labelledby="messages-tab">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-3.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">James Lemire</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 30 min ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="messages-notification-check01">
                                                            <label class="form-check-label" for="messages-notification-check01"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-2.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Angela Bernier</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Answered to your comment on the cash flow forecast's
                                                                graph 🔔.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 2 hrs ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="messages-notification-check02">
                                                            <label class="form-check-label" for="messages-notification-check02"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-6.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Kenneth Brown</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Mentionned you in his comment on 📃 invoice #12501.
                                                            </p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 10 hrs ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="messages-notification-check03">
                                                            <label class="form-check-label" for="messages-notification-check03"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{asset('/')}}admin_assets/assets/images/users/avatar-8.jpg" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Maureen Gibson</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 3 days ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="messages-notification-check04">
                                                            <label class="form-check-label" for="messages-notification-check04"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="my-3 text-center view-all">
                                                <button type="button" class="btn btn-soft-success waves-effect waves-light">View
                                                    All Messages <i class="ri-arrow-right-line align-middle"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade p-4" id="alerts-tab" role="tabpanel" aria-labelledby="alerts-tab"></div>

                                    <div class="notification-actions" id="notification-actions">
                                        <div class="d-flex text-muted justify-content-center">
                                            Select <div id="select-content" class="text-body fw-semibold px-1">0</div> Result <button type="button" class="btn btn-link link-danger p-0 ms-3" data-bs-toggle="modal" data-bs-target="#removeNotificationModal">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user" src="{{asset('/')}}admin_assets/assets/images/users/user-dummy-img.jpg" alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">Admin</span>
                                        {{--<span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Admin</span>--}}
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome Admin!</h6>
                                {{--<a class="dropdown-item" href="#"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Profile</span></a>--}}
                                <a class="dropdown-item" href="#"><i class="mdi mdi-map-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Live Map</span></a>
                                <a class="dropdown-item" href="#"><i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Live Chat</span></a>
                                <a class="dropdown-item" href="#"><i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Feedbacks</span></a>
                                <div class="dropdown-divider"></div>
                                {{--<a class="dropdown-item" href="#"><i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a>--}}
                                <a class="dropdown-item" href="#"><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>
                                <!-- <a class="dropdown-item" href="#"><i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Lock screen</span></a> -->
                                <a class="dropdown-item" href="{{ route("admin.logout") }}"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

<!-- removeNotificationModal -->
<div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
            </div>
            <div class="modal-body">
                <div class="mt-2 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                        <h4>Are you sure ?</h4>
                        <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                    </div>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!</button>
                </div>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{asset('/')}}admin_assets/assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{asset('/')}}admin_assets/assets/images/logo-dark.png" alt="" height="17">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{asset('/')}}admin_assets/assets/images/cabby-icon.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{asset('/')}}admin_assets/assets/images/cabby-logo-yellow.png" alt="" height="40">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div class="dropdown sidebar-user m-1 rounded">
                <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-flex align-items-center gap-2">
                        <img class="rounded header-profile-user" src="{{asset('/')}}admin_assets/assets/images/users/avatar-1.jpg" alt="Header Avatar">
                        <span class="text-start">
                            <span class="d-block fw-medium sidebar-user-name-text">Anna Adame</span>
                            <span class="d-block fs-14 sidebar-user-name-sub-text"><i class="ri ri-circle-fill fs-10 text-success align-baseline"></i> <span class="align-middle">Online</span></span>
                        </span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <h6 class="dropdown-header">Welcome Anna!</h6>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Profile</span></a>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Messages</span></a>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Taskboard</span></a>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Help</span></a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a>
                    <a class="dropdown-item" href="#"><span class="badge bg-success-subtle text-success mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Lock screen</span></a>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
                </div>
            </div>
            <div id="scrollbar">
                <div class="container-fluid">


                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        @can('dashboard')
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" role="button" aria-expanded="false">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                            </a>
                        </li>
                        @endcan
                        @can('livemap')
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{route('admin.live_map')}}" role="button" aria-expanded="false">
                                <i class="ri-treasure-map-line"></i> <span data-key="t-dashboards">Live Map</span>
                            </a>
                        </li>
                        @endcan

                        @if(auth()->user()->can('rides') || auth()->user()->can('rides-all') || auth()->user()->can('rides-active') || auth()->user()->can('rides-completed') || auth()->user()->can('rides-canceled') || auth()->user()->can('rides-ongoing'))
                            <li class="nav-item">
                                <a class="nav-link menu-link" href="#Rides" data-bs-toggle="collapse" role="button" aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.rides.all', 'admin.rides.active', 'admin.rides.completed', 'admin.rides.ongoing', 'admin.rides.cancelled']) ? 'true' : 'false' }}" aria-controls="sidebarApps">
                                    <i class="ri-steering-2-line"></i> <span data-key="t-apps">Rides</span>
                                </a>
                                <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.rides.all', 'admin.rides.active', 'admin.rides.completed', 'admin.rides.ongoing', 'admin.rides.cancelled']) ? 'show' : '' }}" id="Rides">
                                    <ul class="nav nav-sm flex-column">
                                        @can('rides')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.rides.all') }}" class="nav-link {{ Route::currentRouteName() == 'admin.rides.all' ? 'active' : '' }}" data-key="t-chat"> All Rides </a>
                                            </li>
                                        @endcan

                                        @can('rides-active')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.rides.active') }}" class="nav-link {{ Route::currentRouteName() == 'admin.rides.active' ? 'active' : '' }}" data-key="t-chat"> Active Rides </a>
                                            </li>
                                        @endcan

                                        @can('rides-completed')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.rides.completed') }}" class="nav-link {{ Route::currentRouteName() == 'admin.rides.completed' ? 'active' : '' }}" data-key="t-chat"> Completed Rides </a>
                                        </li>
                                            @endcan
                                            @can('rides-ongoing')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.rides.ongoing') }}" class="nav-link {{ Route::currentRouteName() == 'admin.rides.ongoing' ? 'active' : '' }}" data-key="t-chat"> Ongoing Rides </a>
                                        </li>
                                            @endcan
                                            @can('rides-canceled')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.rides.cancelled') }}" class="nav-link {{ Route::currentRouteName() == 'admin.rides.cancelled' ? 'active' : '' }}" data-key="t-chat"> Cancelled Rides </a>
                                        </li>
                                            @endcan
                                        {{-- Uncomment the line below if needed --}}
                                        {{-- <li class="nav-item">
                                            <a href="create-ride.html" class="nav-link" data-key="t-chat"> Add New Ride </a>
                                        </li> --}}
                                    </ul>
                                </div>
                            </li>
                        @endif


                        @if(auth()->user()->can('customers') || auth()->user()->can('customers-create') || auth()->user()->can('customers-edit'))
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#Customers"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.customers', 'admin.customers.create', 'admin.customers.edit']) ? 'true' : 'false' }}"
                                   aria-controls="sidebarApps">
                                    <i class="ri-user-line"></i> <span data-key="t-apps">Customers</span>
                                </a>
                                <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.customers', 'admin.customers.create', 'admin.customers.edit']) ? 'show' : '' }}" id="Customers">
                                    <ul class="nav nav-sm flex-column">
                                        @can('customers')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.customers') }}"
                                                   class="nav-link {{ Route::currentRouteName() == 'admin.customers' ? 'active' : '' }}"
                                                   data-key="t-chat">
                                                    All Customers
                                                </a>
                                            </li>
                                        @endcan
                                        @can('customers-create')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.customers.create') }}"
                                                   class="nav-link {{ Route::currentRouteName() == 'admin.customers.create' ? 'active' : '' }}"
                                                   data-key="t-chat">
                                                    Create New Customer
                                                </a>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </li>
                        @endif

                        @if(auth()->user()->can('drivers') || auth()->user()->can('drivers-create') || auth()->user()->can('drivers-edit'))
                        <!-- Drivers Menu -->
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                               href="#Drivers"
                               data-bs-toggle="collapse"
                               role="button"
                               aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.drivers', 'admin.drivers.create', 'admin.drivers.edit']) ? 'true' : 'false' }}"
                               aria-controls="sidebarApps">
                                <i class="ri-shield-user-line"></i> <span data-key="t-apps">Drivers</span>
                            </a>
                            <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.drivers', 'admin.drivers.create', 'admin.drivers.edit']) ? 'show' : '' }}" id="Drivers">
                                <ul class="nav nav-sm flex-column">
                                    @can('drivers')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.drivers') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.drivers' ? 'active' : '' }}"
                                               data-key="t-chat"> All Drivers </a>
                                        </li>
                                    @endcan
                                    @can('drivers-create')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.drivers.create') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.drivers.create' ? 'active' : '' }}"
                                               data-key="t-chat"> Create New Driver </a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endif

                        @if(auth()->user()->can('companies') || auth()->user()->can('companies-create') || auth()->user()->can('companies-edit'))
                        <!-- Limousine Companies Menu -->
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                               href="#Limousine"
                               data-bs-toggle="collapse"
                               role="button"
                               aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.companies', 'admin.companies.create', 'admin.companies.edit']) ? 'true' : 'false' }}"
                               aria-controls="sidebarApps">
                                <i class="ri-building-line"></i> <span data-key="t-apps">Limousine Companies</span>
                            </a>
                            <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.companies', 'admin.companies.create', 'admin.companies.edit']) ? 'show' : '' }}" id="Limousine">
                                <ul class="nav nav-sm flex-column">
                                    @can('companies')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.companies') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.companies' ? 'active' : '' }}"
                                               data-key="t-chat"> All Limousine Companies </a>
                                        </li>
                                    @endcan
                                    @can('companies-create')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.companies.create') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.companies.create' ? 'active' : '' }}"
                                               data-key="t-chat"> Create New Limousine </a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endcan


                        <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-pages">Application</span></li>
                        @if(auth()->user()->can('vehicle-types') || auth()->user()->can('vehicle-types-create') || auth()->user()->can('vehicle-types-edit') || auth()->user()->can('vehicle-makes') || auth()->user()->can('vehicle-makes-create') || auth()->user()->can('vehicle-makes-edit') || auth()->user()->can('vehicle-models') || auth()->user()->can('vehicle-models-create') || auth()->user()->can('vehicle-models-edit'))
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                               href="#Types"
                               data-bs-toggle="collapse"
                               role="button"
                               aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.vehicle_types', 'admin.vehicle_makes', 'admin.vehicle_models', 'admin.vehicle_types.create','admin.vehicle_types.edit', 'admin.vehicle_makes.create', 'admin.vehicle_models.create','admin.vehicle_makes.create', 'admin.vehicle_makes.edit']) ? 'true' : 'false' }}"
                               aria-controls="sidebarPages">
                                <i class="ri-taxi-line"></i> <span data-key="t-pages">Vehicle Types</span>
                            </a>
                            <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.vehicle_types', 'admin.vehicle_makes', 'admin.vehicle_models',  'admin.vehicle_types.create', 'admin.vehicle_types.edit', 'admin.vehicle_makes.create', 'admin.vehicle_makes.edit', 'admin.vehicle_models.create', 'admin.vehicle_models.edit']) ? 'show' : '' }}" id="Types">
                                <ul class="nav nav-sm flex-column">
                                    @can('vehicle-types')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.vehicle_types') }}"
                                               class="nav-link {{ in_array(Route::currentRouteName(), ['admin.vehicle_types', 'admin.vehicle_types.create', 'admin.vehicle_types.edit']) ? 'active' : '' }}"
                                               data-key="t-starter"> Vehicle Type </a>
                                        </li>
                                    @endcan
                                    @can('vehicle-makes')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.vehicle_makes') }}"
                                               class="nav-link {{ in_array(Route::currentRouteName(), ['admin.vehicle_makes', 'admin.vehicle_makes.create', 'admin.vehicle_makes.edit']) ? 'active' : '' }}"
                                               data-key="t-starter"> Vehicle Make</a>
                                        </li>
                                    @endcan
                                    @can('vehicle-models')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.vehicle_models') }}"
                                               class="nav-link {{ in_array(Route::currentRouteName(), ['admin.vehicle_models', 'admin.vehicle_models.create', 'admin.vehicle_models.edit']) ? 'active' : '' }}"
                                               data-key="t-starter"> Vehicle Model</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endif

                        @if(auth()->user()->can('rates'))
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#Fare"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.rates', 'admin.rates.create', 'admin.rates.edit','admin.polygon_map', 'admin.polygon_map.create', 'admin.polygon_map.edit']) ? 'true' : 'false' }}"
                                   aria-controls="sidebarPages">
                                    <i class="ri-money-dollar-circle-line"></i> <span data-key="t-pages">Rates</span>
                                </a>
                                <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.rates', 'admin.rates.create', 'admin.rates.edit','admin.polygon_map', 'admin.polygon_map.create', 'admin.polygon_map.edit']) ? 'show' : '' }}" id="Fare">
                                    <ul class="nav nav-sm flex-column">
                                        @can('rates')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.rates') }}"
                                               class="nav-link {{ in_array(Route::currentRouteName(), ['admin.rates', 'admin.rates.create', 'admin.rates.edit']) ? 'active' : '' }}"
                                               data-key="t-starter"> Base Fare </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('admin.polygon_map') }}"
                                               class="nav-link {{ in_array(Route::currentRouteName(), ['admin.polygon_map', 'admin.polygon_map.create', 'admin.polygon_map.edit']) ? 'active' : '' }}"
                                               data-key="t-starter"> Fare On Map </a>
                                        </li>
                                            @endcan
                                    </ul>
                                </div>
                            </li>
                        @endif



                        @if(auth()->user()->can('location-suggestions'))
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#location_suggestions"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.location_suggestions', 'admin.location_suggestions.create', 'admin.location_suggestions.edit']) ? 'true' : 'false' }}"
                                   aria-controls="sidebarPages">
                                    <i class="ri-road-map-fill"></i> <span data-key="t-pages">Location Suggestions</span>
                                </a>
                                <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.location_suggestions', 'admin.location_suggestions.create', 'admin.location_suggestions.edit']) ? 'show' : '' }}" id="location_suggestions">
                                    <ul class="nav nav-sm flex-column">
                                        @can('location-suggestions')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.location_suggestions') }}"
                                                   class="nav-link {{ in_array(Route::currentRouteName(), ['admin.location_suggestions', 'admin.location_suggestions.create', 'admin.location_suggestions.edit']) ? 'active' : '' }}"
                                                   data-key="t-starter"> Location Suggestions </a>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </li>
                        @endif

                        @if(auth()->user()->can("feedbacks") || auth()->user()->can("feedbacks-customer") || auth()->user()->can("feedbacks-driver") || auth()->user()->can("feedbacks-cabby"))

                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#Feedbacks"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="{{ Route::currentRouteName() == 'admin.feedbacks.customer' || Route::currentRouteName() == 'admin.feedbacks.driver' || Route::currentRouteName() == 'admin.feedbacks.cabby' ? 'true' : 'false' }}"
                                   aria-controls="sidebarLanding">
                                    <i class="ri-feedback-line"></i> <span data-key="t-landing">Feedbacks</span>
                                </a>
                                <div class="collapse menu-dropdown {{ Route::currentRouteName() == 'admin.feedbacks.customer' || Route::currentRouteName() == 'admin.feedbacks.driver' || Route::currentRouteName() == 'admin.feedbacks.cabby' ? 'show' : '' }}" id="Feedbacks">
                                    <ul class="nav nav-sm flex-column">
                                        @can('feedbacks-customer')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.feedbacks.customer') }}"
                                                   class="nav-link {{ Route::currentRouteName() == 'admin.feedbacks.customer' ? 'active' : '' }}"
                                                   data-key="t-one-page"> Customer Feedbacks </a>
                                            </li>
                                        @endcan
                                        @can('feedbacks-driver')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.feedbacks.driver') }}"
                                                   class="nav-link {{ Route::currentRouteName() == 'admin.feedbacks.driver' ? 'active' : '' }}"
                                                   data-key="t-nft-landing"> Driver Feedbacks </a>
                                            </li>
                                        @endcan
                                        @can('feedbacks-cabby')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.feedbacks.cabby') }}"
                                                   class="nav-link {{ Route::currentRouteName() == 'admin.feedbacks.cabby' ? 'active' : '' }}"
                                                   data-key="t-job"> Cabby Feedbacks </a>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </li>
                        @endif

                        @can('livechat')
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#" role="button">
                                <i class="ri-message-3-line"></i> <span data-key="t-landing">Live Chat</span>
                            </a>
                        </li>
                        @endcan

                        @if(auth()->user()->can("discounts") || auth()->user()->can("discounts-create") || auth()->user()->can("discounts-edit"))
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#Discounts"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.discounts', 'admin.discounts.create', 'admin.discounts.edit']) ? 'true' : 'false' }}"
                                   aria-controls="sidebarLanding">
                                    <i class="ri-feedback-line"></i> <span data-key="t-landing">Discounts</span>
                                </a>
                                <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.discounts', 'admin.discounts.create', 'admin.discounts.edit']) ? 'show' : '' }}" id="Discounts">
                                    <ul class="nav nav-sm flex-column">
                                        @can("discounts")
                                        <li class="nav-item">
                                            <a href="{{ route('admin.discounts') }}"
                                               class="nav-link {{ in_array(Route::currentRouteName(), ['admin.discounts', 'admin.discounts.edit']) ? 'active' : '' }}"
                                               data-key="t-one-page"> General Discounts </a>
                                        </li>
                                        @endcan
                                        @can("discounts-create")
                                        <li class="nav-item">
                                            <a href="{{ route('admin.discounts.create') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.discounts.create' ? 'active' : '' }}"
                                               data-key="t-job"> Create New Discounts </a>
                                        </li>
                                            @endcan
                                    </ul>
                                </div>
                            </li>
                        @endif


                        <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-components">Customer Service</span></li>

                        @if(auth()->user()->can("tasks") || auth()->user()->can("tasks-create") || auth()->user()->can("tasks-edit"))
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                               href="#Tasks"
                               data-bs-toggle="collapse"
                               role="button"
                               aria-expanded="false"
                               aria-controls="sidebarAdvanceUI">
                                <i class="ri-list-check-3"></i> <span data-key="t-advance-ui">Tasks</span>
                            </a>
                            <div class="collapse menu-dropdown " id="Tasks">
                                <ul class="nav nav-sm flex-column">
                                    @can("tasks")
                                    <li class="nav-item">
                                        <a href="#"
                                           class="nav-link"
                                           data-key="t-sweet-alerts">All Tasks</a>
                                    </li>
                                    @endcan
                                    @can("tasks-create")
                                    <li class="nav-item">
                                        <a href="#"
                                           class="nav-link"
                                           data-key="t-nestable-list">Create A Task</a>
                                    </li>
                                        @endcan
                                </ul>
                            </div>
                        </li>
                        @endif

                        @if(auth()->user()->can("complaints") || auth()->user()->can("complaints-from-customer") || auth()->user()->can("complaints-from-driver"))
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                               href="#Complaints"
                               data-bs-toggle="collapse"
                               role="button"
                               aria-expanded="{{ Route::currentRouteName() == 'admin.complaints.driver' || Route::currentRouteName() == 'admin.complaints.customer' ? 'true' : 'false' }}"
                               aria-controls="sidebarAdvanceUI">
                                <i class="ri-sticky-note-line"></i> <span data-key="t-advance-ui">Complaints</span>
                            </a>
                            <div class="collapse menu-dropdown {{ Route::currentRouteName() == 'admin.complaints.driver' || Route::currentRouteName() == 'admin.complaints.customer' ? 'show' : '' }}" id="Complaints">
                                <ul class="nav nav-sm flex-column">
                                    @can('complaints-from-customer')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.complaints.driver') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.complaints.driver' ? 'active' : '' }}"
                                               data-key="t-sweet-alerts">From Drivers</a>
                                        </li>
                                    @endcan
                                    @can('complaints-from-driver')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.complaints.customer') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.complaints.customer' ? 'active' : '' }}"
                                               data-key="t-nestable-list">From Customers</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endif


                        <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-components">Others</span></li>
                        @if(auth()->user()->can("accounts-driver") || auth()->user()->can("accounts-customer") || auth()->user()->can("payment-history"))
                            <li class="nav-item">
                                <a class="nav-link menu-link"
                                   href="#Accounts"
                                   data-bs-toggle="collapse"
                                   role="button"
                                   aria-expanded="{{ Route::currentRouteName() == 'admin.accounts' || Route::currentRouteName() == 'admin.accounts.customers' || Route::currentRouteName() == 'admin.accounts.drivers' || Route::currentRouteName() == 'admin.accounts.payment.history' ? 'true' : 'false' }}"
                                   aria-controls="sidebarAdvanceUI">
                                    <i class="ri-currency-line"></i> <span data-key="t-advance-ui">Accounts</span>
                                </a>
                                <div class="collapse menu-dropdown {{ Route::currentRouteName() == 'admin.accounts' || Route::currentRouteName() == 'admin.accounts.customers' || Route::currentRouteName() == 'admin.accounts.drivers' || Route::currentRouteName() == 'admin.accounts.payment.history' ? 'show' : '' }}" id="Accounts">
                                    <ul class="nav nav-sm flex-column">
                                        {{--<li class="nav-item">
                                            <a href="{{ route('admin.accounts') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.accounts' ? 'active' : '' }}"
                                               data-key="t-sweet-alerts">Overview Accounts</a>
                                        </li>--}}
                                        @can('accounts-customer')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.accounts.customers') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.accounts.customers' ? 'active' : '' }}"
                                               data-key="t-nestable-list">Customer Accounts</a>
                                        </li>
                                        @endcan
                                        @can('accounts-driver')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.accounts.drivers') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.accounts.drivers' ? 'active' : '' }}"
                                               data-key="t-nestable-list">Driver Accounts</a>
                                        </li>
                                        @endcan
                                        @can('payment-history')
                                            <li class="nav-item">
                                                <a href="{{ route("admin.accounts.payment.history") }}"
                                                   class="nav-link {{ Route::currentRouteName() == 'admin.accounts.payment.history' ? 'active' : '' }}"
                                                   data-key="t-nestable-list">Payment History</a>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </li>
                        @endif


                        @if(auth()->user()->can('reports') || auth()->user()->can('reports-driver') || auth()->user()->can("reports-customer") || auth()->user()->can("reports-rides") || auth()->user()->can("reports-companies"))
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                               href="#Reports"
                               data-bs-toggle="collapse"
                               role="button"
                               aria-expanded="{{ Route::currentRouteName() == 'admin.reports.drivers' || Route::currentRouteName() == 'admin.reports.customers' || Route::currentRouteName() == 'admin.reports.rides' || Route::currentRouteName() == 'admin.reports.companies' ? 'true' : 'false' }}"
                               aria-controls="sidebarAdvanceUI">
                                <i class="ri-file-chart-line"></i> <span data-key="t-advance-ui">Reports</span>
                            </a>
                            <div class="collapse menu-dropdown {{ Route::currentRouteName() == 'admin.reports.drivers' || Route::currentRouteName() == 'admin.reports.customers' || Route::currentRouteName() == 'admin.reports.rides' || Route::currentRouteName() == 'admin.reports.companies' ? 'show' : '' }}" id="Reports">
                                <ul class="nav nav-sm flex-column">
                                    @can('reports-driver')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.reports.drivers') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.reports.drivers' ? 'active' : '' }}"
                                               data-key="t-sweet-alerts">Driver Reports</a>
                                        </li>
                                    @endcan
                                    @can('reports-customer')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.reports.customers') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.reports.customers' ? 'active' : '' }}"
                                               data-key="t-nestable-list">Customer Reports</a>
                                        </li>
                                    @endcan
                                    @can('reports-rides')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.reports.rides') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.reports.rides' ? 'active' : '' }}"
                                               data-key="t-nestable-list">Ride Reports</a>
                                        </li>
                                    @endcan
                                    @can('reports-companies')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.reports.companies') }}"
                                               class="nav-link {{ Route::currentRouteName() == 'admin.reports.companies' ? 'active' : '' }}"
                                               data-key="t-nestable-list">Limousine Reports</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endif


                        @if(auth()->user()->can("cabby-pages-about-us") || auth()->user()->can("cabby-pages-terms-and-conditions") || auth()->user()->can("cabby-pages-privacy-policy") || auth()->user()->can("cabby-pages-contact-details") || auth()->user()->can("cabby-pages-faqs") || auth()->user()->can("cabby-pages-emergency-assistance") || auth()->user()->can("cabby-pages-report-safety-issues") || auth()->user()->can("cabby-pages-share-my-trip") || auth()->user()->can("cabby-pages-safety-center") || auth()->user()->can("cabby-pages"))
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                               href="#website-1"
                               data-bs-toggle="collapse"
                               role="button"
                               aria-expanded="{{ Route::currentRouteName() == 'admin.pages.show' && in_array(request()->route('identifier'), ['about-us', 'terms-and-conditions', 'privacy-policy', 'contact-details', 'faqs', 'emergency-assistance', 'report-safety-issues', 'share-my-trip', 'safety-center']) ? 'true' : 'false' }}"
                               aria-controls="sidebarAdvanceUI">
                                <i class="custom-cabby-icon"></i> <span data-key="t-advance-ui">Cabby</span>
                            </a>
                            <div class="collapse menu-dropdown {{ Route::currentRouteName() == 'admin.pages.show' && in_array(request()->route('identifier'), ['about-us', 'terms-and-conditions', 'privacy-policy', 'contact-details', 'faqs', 'emergency-assistance', 'report-safety-issues', 'share-my-trip', 'safety-center']) ? 'show' : '' }}" id="website-1">
                                <ul class="nav nav-sm flex-column">
                                    @can('cabby-pages-about-us')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.pages.show', ['identifier'=>'about-us']) }}"
                                               class="nav-link {{ request()->route('identifier') == 'about-us' ? 'active' : '' }}"
                                               data-key="t-sweet-alerts">About Us</a>
                                        </li>
                                    @endcan
                                    @can('cabby-pages-terms-and-conditions')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.pages.show', ['identifier'=>'terms-and-conditions']) }}"
                                               class="nav-link {{ request()->route('identifier') == 'terms-and-conditions' ? 'active' : '' }}"
                                               data-key="t-nestable-list">Terms and Conditions</a>
                                        </li>
                                    @endcan
                                        @can('cabby-pages-privacy-policy')
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pages.show', ['identifier'=>'privacy-policy']) }}"
                                           class="nav-link {{ request()->route('identifier') == 'privacy-policy' ? 'active' : '' }}"
                                           data-key="t-nestable-list">Privacy Policy</a>
                                    </li>
                                        @endcan
                                        @can('cabby-pages-contact-details')
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pages.show', ['identifier'=>'contact-details']) }}"
                                           class="nav-link {{ request()->route('identifier') == 'contact-details' ? 'active' : '' }}"
                                           data-key="t-nestable-list">Contact Details</a>
                                    </li>
                                        @endcan
                                        @can('cabby-pages-faqs')
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pages.show', ['identifier'=>'faqs']) }}"
                                           class="nav-link {{ request()->route('identifier') == 'faqs' ? 'active' : '' }}"
                                           data-key="t-nestable-list">FAQs</a>
                                    </li>
                                        @endcan
                                        @can('cabby-pages-emergency-assistance')

                                    <li class="nav-item">
                                        <a href="{{ route('admin.pages.show', ['identifier'=>'emergency-assistance']) }}"
                                           class="nav-link {{ request()->route('identifier') == 'emergency-assistance' ? 'active' : '' }}"
                                           data-key="t-nestable-list">Emergency Assistance</a>
                                    </li>
                                        @endcan
                                        @can('cabby-pages-report-safety-issues')
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pages.show', ['identifier'=>'report-safety-issues']) }}"
                                           class="nav-link {{ request()->route('identifier') == 'report-safety-issues' ? 'active' : '' }}"
                                           data-key="t-nestable-list">Report Safety Issues</a>
                                    </li>
                                        @endcan
                                        @can('cabby-pages-share-my-trip')
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pages.show', ['identifier'=>'share-my-trip']) }}"
                                           class="nav-link {{ request()->route('identifier') == 'share-my-trip' ? 'active' : '' }}"
                                           data-key="t-nestable-list">Share My Trip</a>
                                    </li>
                                        @endcan
                                        @can('cabby-pages-safety-center')
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pages.show', ['identifier'=>'safety-center']) }}"
                                           class="nav-link {{ request()->route('identifier') == 'safety-center' ? 'active' : '' }}"
                                           data-key="t-nestable-list">Safety Center</a>
                                    </li>
                                            @endcan
                                </ul>
                            </div>
                        </li>
                        @endif
                        @if(auth()->user()->can("roles") || auth()->user()->can("users") || auth()->user()->can("roles-create") || auth()->user()->can("users-create") || auth()->user()->can("roles-edit") || auth()->user()->can("users-edit"))

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#Settings" data-bs-toggle="collapse" role="button" aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.roles', 'admin.roles.edit', 'admin.roles.create', 'admin.users', 'admin.create', 'admin.edit']) ? 'true' : 'false' }}" aria-controls="sidebarAdvanceUI">
                                <i class="ri-settings-2-line"></i> <span data-key="t-advance-ui">Settings</span>
                            </a>
                            <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.roles', 'admin.roles.edit', 'admin.roles.create', 'admin.users', 'admin.create', 'admin.edit']) ? 'show' : '' }}" id="Settings">
                                <ul class="nav nav-sm flex-column">
                                    @can("users")
                                    <li class="nav-item">
                                        <a href="{{ route('admin.users') }}" class="nav-link {{ in_array( Route::currentRouteName(), ['admin.users', 'admin.create', 'admin.edit']) ? 'active' : '' }}" data-key="t-sweet-alerts">Users</a>
                                    </li>
                                    @endcan
                                    @can("roles")
                                    <li class="nav-item">
                                        <a href="{{ route("admin.roles") }}" class="nav-link {{ in_array( Route::currentRouteName(), ['admin.roles', 'admin.roles.edit', 'admin.roles.create']) ? 'active' : '' }}" data-key="t-nestable-list">Role</a>
                                    </li>
                                        @endcan
                                    {{--<li class="nav-item">
                                        <a href="#" class="nav-link" data-key="t-nestable-list">Role Module</a>
                                    </li>--}}
                                </ul>
                            </div>
                        </li>
                            @endif
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                                <h4 class="mb-sm-0">{{$page_heading}}</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Cabby</a></li>
                                        <li class="breadcrumb-item active">{{$page_heading}}</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    @yield('content')
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © Cabby.
                        </div>
                        <!-- <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by Themesbrand
                            </div>
                        </div> -->
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{asset('/')}}admin_assets/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/libs/node-waves/waves.min.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/libs/feather-icons/feather.min.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/js/plugins.js"></script>

    <!-- apexcharts -->
    <script src="{{asset('/')}}admin_assets/assets/libs/apexcharts/apexcharts.min.js"></script>

    <!-- Vector map-->
    <script src="{{asset('/')}}admin_assets/assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/libs/jsvectormap/maps/world-merc.js"></script>

    <!-- Dashboard init -->
    <script src="{{asset('/')}}admin_assets/assets/js/pages/dashboard-crm.init.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/js/pages/dashboard-analytics.init.js"></script>

    <!-- prismjs plugin -->
    <script src="{{asset('/')}}admin_assets/assets/libs/prismjs/prism.js"></script>

    <!-- google maps api -->
    <script src="https://maps.google.com/maps/api/js?key={{ config('global.google_map_key') }}&libraries=places"></script>

    <!-- gmaps plugins -->
    <script src="{{asset('/')}}admin_assets/assets/libs/gmaps/gmaps.min.js"></script>

    <!-- gmaps init -->
    <script src="{{asset('/')}}admin_assets/assets/js/pages/gmaps.init.js"></script>

    <script src="{{asset('/')}}admin_assets/assets/js/jquery.min.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/js/jquery.validate.min.js"></script>
    <script src="{{asset('/')}}admin_assets/assets/js/additional-methods.min.js"></script>
    <!-- App js -->
    <script src="{{asset('/')}}admin_assets/assets/js/app.js"></script>
    <script src="{{ asset('admin_assets/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{asset('/')}}js/WebApp.js"></script>
    <script type="text/javascript">
        WebApp.init({
            site_url: '{{ url('') }}', // Replace with your actual site URL
            base_url: '/', // Optional: Root relative path
            site_name: '' // Optional
        });
    </script>

    @yield('script')
</body>

</html>
