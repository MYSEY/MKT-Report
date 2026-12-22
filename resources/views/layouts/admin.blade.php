<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>
            Camma Reports
        </title>
        <meta name="description" content="Dashboard">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no, minimal-ui">
        <!-- Call App Mode on ios devices -->
        <meta name="apple-mobile-web-app-capable" content="yes"/>
        <!-- Remove Tap Highlight on Windows Phone IE -->
        <meta name="msapplication-tap-highlight" content="no">
       
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('/admins/img/favicon/logo.png') }}">

        <!-- base css -->
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/vendors.bundle.css')}}">
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/app.bundle.css')}}">
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/notifications/sweetalert2/sweetalert2.bundle.css')}}">
        <!-- Place favicon.ico in the root directory -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{asset('/admins/img/favicon.ico')}}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{asset('/admins/img/favicon.ico')}}">
        <link rel="mask-icon" href="{{asset('admins/img/favicon/safari-pinned-tab.svg')}}" color="#5bbad5">
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/datagrid/datatables/datatables.bundle.css')}}">
        <link rel="stylesheet" href="{{asset('admins/css/notifications/toastr/toastr.css')}}">
        <link rel="stylesheet" media="screen, print" href="{{asset('/admins/css/formplugins/select2/select2.bundle.css')}}">
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/formplugins/bootstrap-datepicker/bootstrap-datepicker.css')}}">
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/formplugins/summernote/summernote.css')}}">
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/statistics/c3/c3.css')}}">
        <link rel="stylesheet" media="screen, print" href="{{asset('admins/css/formplugins/bootstrap-daterangepicker/bootstrap-daterangepicker.css')}}">
        <style>
            .datepicker thead th.prev, .datepicker thead th.datepicker-switch, .datepicker thead th.next {
                font-weight: 800 !important;
                color: #212223 !important;
            }
        </style>
    </head>
    <body class="mod-bg-1">
        <!-- DOC: script to save and load page settings -->
        <script>
            /**
             *	This script should be placed right after the body tag for fast execution 
             *	Note: the script is written in pure javascript and does not depend on thirdparty library
             **/
            'use strict';

            var classHolder = document.getElementsByTagName("BODY")[0],
                /** 
                 * Load from localstorage
                 **/
                themeSettings = (localStorage.getItem('themeSettings')) ? JSON.parse(localStorage.getItem('themeSettings')) :
                {},
                themeURL = themeSettings.themeURL || '',
                themeOptions = themeSettings.themeOptions || '';
            /** 
             * Load theme options
             **/
            if (themeSettings.themeOptions)
            {
                classHolder.className = themeSettings.themeOptions;
                console.log("%c✔ Theme settings loaded", "color: #148f32");
            }
            else
            {
                console.log("Heads up! Theme settings is empty or does not exist, loading default settings...");
            }
            if (themeSettings.themeURL && !document.getElementById('mytheme'))
            {
                var cssfile = document.createElement('link');
                cssfile.id = 'mytheme';
                cssfile.rel = 'stylesheet';
                cssfile.href = themeURL;
                document.getElementsByTagName('head')[0].appendChild(cssfile);
            }
            /** 
             * Save to localstorage 
             **/
            var saveSettings = function()
            {
                themeSettings.themeOptions = String(classHolder.className).split(/[^\w-]+/).filter(function(item)
                {
                    return /^(nav|header|mod|display)-/i.test(item);
                }).join(' ');
                if (document.getElementById('mytheme'))
                {
                    themeSettings.themeURL = document.getElementById('mytheme').getAttribute("href");
                };
                localStorage.setItem('themeSettings', JSON.stringify(themeSettings));
            }
            /** 
             * Reset settings
             **/
            var resetSettings = function()
            {
                localStorage.setItem("themeSettings", "");
            }

        </script>
        <!-- BEGIN Page Wrapper -->
        <div class="page-wrapper">
            <div class="page-inner">
                <!-- BEGIN Left Aside -->
                <aside class="page-sidebar">
                    <div class="page-logo">
                        <a href="#" class="page-logo-link press-scale-down d-flex align-items-center position-relative" data-toggle="modal" data-target="#modal-shortcut">
                            <img src="{{asset('admins/img/favicon/commalogo1.png')}}" alt="SupportForm WebApp" aria-roledescription="logo" style="width: 90px">
                            <span class="page-logo-text mr-1">Camma MFI</span>
                            <span class="position-absolute text-white opacity-50 small pos-top pos-right mr-2 mt-n2"></span>
                        </a>
                    </div>
                    <!-- BEGIN PRIMARY NAVIGATION -->
                    <nav id="js-primary-nav" class="primary-nav" role="navigation">
                        <div class="nav-filter">
                            <div class="position-relative">
                                <input type="text" id="nav_filter_input" placeholder="Filter menu" class="form-control" tabindex="0">
                                <a href="#" onclick="return false;" class="btn-primary btn-search-close js-waves-off" data-action="toggle" data-class="list-filter-active" data-target=".page-sidebar">
                                    <i class="fal fa-chevron-up"></i>
                                </a>
                            </div>
                        </div>
                        
                        <ul id="js-nav-menu" class="nav-menu">
                            {{-- Dashboard --}}
                            <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                                <a href="{{ url('admin/dashboard') }}" title="Dashboard">
                                    <i class="fal fa-tachometer-alt"></i>
                                    <span class="nav-link-text">Dashboard</span>
                                </a>
                            </li>
                            <li class="active open">
                                <a href="#" title="Pages" data-filter-tags="pages">
                                    <i class="fal fa-calendar-check"></i>
                                    <span class="nav-link-text" data-i18n="nav.pages">CBS Reports</span>
                                </a>
                                <ul>
                                    {{-- *** block loan reports *** --}}
                                    @if(Auth::user()->can('CO Performance View') 
                                        || Auth::user()->can('Loan Detail View')
                                        || Auth::user()->can('Loan Inactive View')
                                        || Auth::user()->can('Loan Disbursement View')
                                        )
                                        <li class="{{ 
                                            Request::is('admin/mkt-report/loan/*') 
                                            || 
                                            Request::is('admin/mkt-report/co-performance') 
                                            || 
                                            Request::is('admin/mkt-report/loan-inactive')
                                            ||
                                            Request::is('admin/mkt-report/loan-disbursement')
                                            || Request::is('admin/mkt-report/credit-underwriting')
                                            || Request::is('admin/mkt-report/cbc-none-equriry')
                                            ? 'active open' : '' 
                                            }}"
                                            >
                                            <a href="javascript:void(0);" title="Loan Reports" data-filter-tags="pages loan">
                                                <span class="nav-link-text" data-i18n="nav.pages_forum">Loan Reports</span>
                                            </a>
                                            <ul>
                                            @if(Auth::user()->can('Loan Detail View'))
                                                    <li class="{{ Request::is('admin/mkt-report/loan/detail') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/loan/detail') }}">
                                                            <span class="nav-link-text">Loan Detail</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('CO Performance View'))
                                                    <li class="{{ Request::is('admin/mkt-report/co-performance') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/co-performance') }}">
                                                            <span class="nav-link-text">CO Performance</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Loan Inactive View'))
                                                    <li class="{{ Request::is('admin/mkt-report/loan-inactive') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/loan-inactive') }}">
                                                            <span class="nav-link-text">Loan Inactive Monitoring</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Loan Disbursement View'))
                                                    <li class="{{ Request::is('admin/mkt-report/loan-disbursement') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/loan-disbursement') }}">
                                                            <span class="nav-link-text">Loan Disbursement</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                <li class="{{ Request::is('admin/mkt-report/credit-underwriting') ? 'active' : '' }}">
                                                    <a href="{{ url('admin/mkt-report/credit-underwriting') }}">
                                                        <span class="nav-link-text">Credit Underwriting Listing</span>
                                                    </a>
                                                </li>
                                                <li class="{{ Request::is('admin/mkt-report/cbc-none-equriry') ? 'active' : '' }}">
                                                    <a href="{{ url('admin/mkt-report/cbc-none-equriry') }}">
                                                        <span class="nav-link-text">CBC None Equriry</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                    @endif
                                    {{-- *** block accounting reports *** --}}
                                    @if(Auth::user()->can('Sale Record View')
                                        || Auth::user()->can('Sale Record Exemption View')
                                        || Auth::user()->can('Sale Record Console View')
                                        || Auth::user()->can('Trial Balance View')
                                        || Auth::user()->can('Veryfy Repayment Agent Report View')
                                        || Auth::user()->can('Penalty in Arrears View')
                                        || Auth::user()->can('MKT DB Table View')
                                        || Auth::user()->can('Journal Detail View')
                                        || Auth::user()->can('Collection Sheet View')
                                        || Auth::user()->can('PD Date View')
                                        || Auth::user()->can('Loan Contract View')
                                        )
                                        <li class="{{
                                            Request::is('admin/mkt-report/sale-record')
                                            ||
                                            Request::is('admin/mkt-report/sale-record-exemption')
                                            ||
                                            Request::is('admin/mkt-report/sale-record-console')
                                            || 
                                            Request::is('admin/mkt-report/trial-balance')
                                            ||
                                            Request::is('admin/mkt-report/veryfy/repayment/agent')
                                            ||
                                            Request::is('admin/mkt-report/veryfy/repayment/agent/monthly')
                                            ||
                                            Request::is('admin/mkt-report/journal-de')
                                            ||
                                            Request::is('admin/mkt-report/gl-balance')
                                            ||
                                            Request::is('admin/mkt-report/gl-detail')
                                            ||
                                            Request::is('admin/mkt-report/penalty-arrears')
                                            ||
                                            Request::is('admin/mkt-report/db-tables')
                                            ||
                                            Request::is('admin/mkt-report/collection-sheet')
                                            ||
                                            Request::is('admin/mkt-report/collection')
                                            ||
                                            Request::is('admin/mkt-report/currency-de')
                                            ||
                                            Request::is('admin/mkt-report/pd-date')
                                            ||
                                            Request::is('admin/mkt-report/loan-contract')
                                            ||
                                            request()->routeIs('mkt.gl.balance', 'mkt.gl.detail')
                                            ? 'active open' : '' 
                                            }}"
                                            >
                                            <a href="javascript:void(0);" title="Accounting Reports" data-filter-tags="pages accounting">
                                                <span class="nav-link-text" data-i18n="nav.pages_forum">Accounting Reports</span>
                                            </a>
                                            <ul> 
                                                @if(Auth::user()->can('MKT DB Table View'))
                                                    <li class="{{ Request::is('admin/mkt-report/db-tables') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/db-tables') }}">
                                                            <span class="nav-link-text">DB Tables</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('GL Balance View'))
                                                    <li class="{{ request()->routeIs('mkt.gl.balance', 'mkt.gl.detail') ? 'active' : '' }}">
                                                        <a href="{{ route('mkt.gl.balance') }}">
                                                            <span class="nav-link-text">GL Balance</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Trial Balance View'))
                                                    <li class="{{ Request::is('admin/mkt-report/trial-balance') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/trial-balance') }}">
                                                            <span class="nav-link-text">Trial Balance</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                 @if(Auth::user()->can('Penalty in Arrears View'))
                                                    <li class="{{ Request::is('admin/mkt-report/penalty-arrears') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/penalty-arrears') }}">
                                                            <span class="nav-link-text">Penalty in Arrears</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Sale Record View'))
                                                    <li class="{{ Request::is('admin/mkt-report/sale-record') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/sale-record') }}">
                                                            <span class="nav-link-text">Sale Record AS</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Sale Record Exemption View'))
                                                    <li class="{{ Request::is('admin/mkt-report/sale-record-exemption') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/sale-record-exemption') }}">
                                                            <span class="nav-link-text">Sale Record Exemption</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Sale Record Console View'))
                                                    <li class="{{ Request::is('admin/mkt-report/sale-record-console') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/sale-record-console') }}">
                                                            <span class="nav-link-text">Sale Record Console</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Veryfy Repayment Agent Report View'))
                                                    <li class="{{ Request::is('admin/mkt-report/veryfy/repayment/agent') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/veryfy/repayment/agent') }}">
                                                            <span class="nav-link-text">Verify Repayment By Agent</span>
                                                        </a>
                                                    </li>
                                                    <li class="{{ Request::is('admin/mkt-report/veryfy/repayment/agent/monthly') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/veryfy/repayment/agent/monthly') }}">
                                                            <span class="nav-link-text">Verify Repayment Agent Monthly</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Journal Detail View'))
                                                    <li class="{{ Request::is('admin/mkt-report/journal-de') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/journal-de') }}">
                                                            <span class="nav-link-text">Journal DE</span>
                                                        </a>
                                                    </li>
                                                @endif

                                                @if(Auth::user()->can('Collection Sheet View'))
                                                    <li class="{{ Request::is('admin/mkt-report/collection-sheet') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/collection-sheet') }}">
                                                            <span class="nav-link-text">Collection Sheet</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Collection View'))
                                                    <li class="{{ Request::is('admin/mkt-report/collection') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/collection') }}">
                                                            <span class="nav-link-text">Collection</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Currency DE View'))
                                                    <li class="{{ Request::is('admin/mkt-report/currency-de') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/currency-de') }}">
                                                            <span class="nav-link-text">Currency DE</span>
                                                        </a>
                                                    </li>
                                                @endif   
                                                @if(Auth::user()->can('PD Date View'))
                                                    <li class="{{ Request::is('admin/mkt-report/pd-date') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/pd-date') }}">
                                                            <span class="nav-link-text">PD Date</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if(Auth::user()->can('Loan Contract View'))
                                                    <li class="{{ Request::is('admin/mkt-report/loan-contract') ? 'active' : '' }}">
                                                        <a href="{{ url('admin/mkt-report/loan-contract') }}">
                                                            <span class="nav-link-text">Loan Contract</span>
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </li>
                                    @endif
                                    {{-- *** block customer reports *** --}}
                                    @if(Auth::user()->can('Customer View'))
                                        <li>
                                            <a href="javascript:void(0);" title="Forum" data-filter-tags="pages forum">
                                                <span class="nav-link-text" data-i18n="nav.pages_forum">Customer Reports</span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="page_forum_list.html" title="List" data-filter-tags="pages forum list">
                                                        <span class="nav-link-text" data-i18n="nav.pages_forum_list">List</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                            <li class="{{ Request::is('admin/mkt-report/*') ? 'active open' : '' }}">
                                <a href="javascript:void(0)" title="Loan Reports">
                                    <i class="fal fa-calendar-check"></i>
                                    <span class="nav-link-text">CBC Reports</span>
                                </a>
                                <ul>
                                    <li class="{{ Request::is('admin/mkt-report/cbc/commercial/account') ? 'active' : '' }}">
                                        <a href="{{ url('admin/mkt-report/cbc/commercial/account') }}">
                                            <span class="nav-link-text">Commercial Account</span>
                                        </a>
                                    </li>
                                    <li class="{{ Request::is('admin/mkt-report/cbc/commercial/owner') ? 'active' : '' }}">
                                        <a href="{{ url('admin/mkt-report/cbc/commercial/owner') }}">
                                            <span class="nav-link-text">Commercial Owner</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @if(Auth::user()->can('Network Employee View') || Auth::user()->can('TMG Report View'))
                                <li class="{{ Request::is('admin/hr-report/*') ? 'active open' : '' }}">
                                    <a href="javascript:void(0)" title="Loan Reports">
                                        <i class="fal fa-calendar-check"></i>
                                        <span class="nav-link-text">HR Reports</span>
                                    </a>
                                    <ul>
                                        @if(Auth::user()->can('Network Employee View'))
                                            <li class="{{ Request::is('admin/hr-report/network-employee') ? 'active' : '' }}">
                                                <a href="{{ url('admin/hr-report/network-employee') }}">
                                                    <span class="nav-link-text">Network Employee</span>
                                                </a>
                                            </li>
                                        @endif
                                            @if(Auth::user()->can('TMG Report View'))
                                            <li class="{{ Request::is('admin/hr-report/tmg') ? 'active' : '' }}">
                                                <a href="{{ url('admin/hr-report/tmg') }}">
                                                    <span class="nav-link-text">TMG Report</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                            {{-- Configurations --}}
                            @if(Auth::user()->can('Interest Income View') 
                                || Auth::user()->can('Position View') 
                                || Auth::user()->can('MKT Table Setup View')
                                )
                                <li class="{{ Request::is('admin/configuration/*') ? 'active open' : '' }}">
                                    <a href="javascript:void(0)" title="Configurations">
                                        <i class="fal fa-cog"></i>
                                        <span class="nav-link-text">Configurations</span>
                                    </a>
                                    <ul>
                                        @if(Auth::user()->can('Interest Income View'))
                                            <li class="{{ Request::is('admin/configuration/interest-income') ? 'active' : '' }}">
                                                <a href="{{ url('admin/configuration/interest-income') }}">
                                                    <span class="nav-link-text">Interest Income </span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(Auth::user()->can('Position View'))
                                            <li class="{{ Request::is('admin/configuration/position') ? 'active' : '' }}">
                                                <a href="{{ url('admin/configuration/position') }}">
                                                    <span class="nav-link-text">Position</span>
                                                </a>
                                            </li>
                                        @endif
                                        <li class="{{ Request::is('admin/configuration/branch-code') ? 'active' : '' }}">
                                            <a href="{{ url('admin/configuration/branch-code') }}">
                                                <span class="nav-link-text">Branch</span>
                                            </a>
                                        </li>
                                        @if(Auth::user()->can('MKT Table Setup View'))
                                            <li class="{{ Request::is('admin/configuration/mkt-table-setup') ? 'active' : '' }}">
                                                <a href="{{ url('admin/configuration/mkt-table-setup') }}">
                                                    <span class="nav-link-text">Setup MKT Table</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif

                            {{-- Setting --}}
                            @if(Auth::user()->can('Role View') || Auth::user()->can('Permission View') || Auth::user()->can('Category View') || Auth::user()->can('User View'))
                                <li class="{{ Request::is('admin/setting/*') ? 'active open' : '' }}">
                                    <a href="javascript:void(0)" title="Setting">
                                        <i class="fal fa-cog"></i>
                                        <span class="nav-link-text">Setting</span>
                                    </a>
                                    <ul>
                                        @if(Auth::user()->can('Role View'))
                                            <li class="{{ Request::is('admin/setting/role') ? 'active' : '' }}">
                                                <a href="{{ url('admin/setting/role') }}">
                                                    <span class="nav-link-text">Role</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(Auth::user()->can('Permission View'))
                                            <li class="{{ Request::is('admin/setting/permission') ? 'active' : '' }}">
                                                <a href="{{ url('admin/setting/permission') }}">
                                                    <span class="nav-link-text">Permission</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(Auth::user()->can('Category View'))
                                            <li class="{{ Request::is('admin/setting/category') ? 'active' : '' }}">
                                                <a href="{{ url('admin/setting/category') }}">
                                                    <span class="nav-link-text">Category</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(Auth::user()->can('User View'))
                                            <li class="{{ Request::is('admin/setting/user') ? 'active' : '' }}">
                                                <a href="{{ url('admin/setting/user') }}">
                                                    <span class="nav-link-text">User</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                        </ul>
                        <div class="filter-message js-filter-message bg-success-600"></div>
                    </nav>
                </aside>

                <!-- END Left Aside -->
                <div class="page-content-wrapper">
                    <!-- BEGIN Page Header -->
                    <header class="page-header" role="banner">
                        <!-- we need this logo when user switches to nav-function-top -->
                        <div class="page-logo">
                            <a href="#" class="page-logo-link press-scale-down d-flex align-items-center position-relative" data-toggle="modal" data-target="#modal-shortcut">
                                <img src="{{asset('admins/img/logo.png')}}" alt="WebApp" aria-roledescription="logo">
                                <span class="page-logo-text mr-1">Admin</span>
                                <span class="position-absolute text-white opacity-50 small pos-top pos-right mr-2 mt-n2"></span>
                                <i class="fal fa-angle-down d-inline-block ml-1 fs-lg color-primary-300"></i>
                            </a>
                        </div>
                        <!-- DOC: nav menu layout change shortcut -->
                        <div class="hidden-md-down dropdown-icon-menu position-relative">
                            <a href="#" class="header-btn btn js-waves-off" data-action="toggle" data-class="nav-function-hidden" title="Hide Navigation">
                                <i class="ni ni-menu"></i>
                            </a>
                            <ul>
                                <li>
                                    <a href="#" class="btn js-waves-off" data-action="toggle" data-class="nav-function-minify" title="Minify Navigation">
                                        <i class="ni ni-minify-nav"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="btn js-waves-off" data-action="toggle" data-class="nav-function-fixed" title="Lock Navigation">
                                        <i class="ni ni-lock-nav"></i>
                                    </a>
                                </li>
                            </ul>
                            @php
                                $data = DB::connection('pgsql')->table('MKT_DATES')->select('ID', 'SystemDate','LastSystemDate')->first();
                            @endphp
                            <strong>System Date:</strong> {{ $data->SystemDate ?? '' }}
                        </div>
                        <!-- DOC: mobile button appears during mobile width -->
                        <div class="hidden-lg-up">
                            <a href="#" class="header-btn btn press-scale-down" data-action="toggle" data-class="mobile-nav-on">
                                <i class="ni ni-menu"></i>
                            </a>
                        </div>
                        <div class="ml-auto d-flex">
                            <!-- activate app search icon (mobile) -->
                            <div class="hidden-sm-up">
                                <a href="#" class="header-icon" data-action="toggle" data-class="mobile-search-on" data-focus="search-field" title="Search">
                                    <i class="fal fa-search"></i>
                                </a>
                            </div>
                            <!-- app settings -->
                            <div class="hidden-md-down">
                                <a href="#" class="header-icon" data-toggle="modal" data-target=".js-modal-settings">
                                    <i class="fal fa-cog"></i>
                                </a>
                            </div>
                            <div>
                                <a href="#" data-toggle="dropdown" title="{{ session('MKT_USER.email') }}" class="header-icon d-flex align-items-center justify-content-center ml-2">
                                    <img src="{{asset('admins/img/demo/avatars/avatar-m.png')}}" class="profile-image rounded-circle" alt="{{Auth::user()->DisplayName}}">
                                </a>
                                <div class="dropdown-menu dropdown-menu-animated dropdown-lg">
                                    <div class="dropdown-header bg-trans-gradient d-flex flex-row py-4 rounded-top">
                                        <div class="d-flex flex-row align-items-center mt-1 mb-1 color-white">
                                            <span class="mr-2">
                                                {{-- @if (session('mkt_user.profile'))
                                                    <img src="{{asset('storage/users/profile/'.session('MKT_USER.profile'))}}" class="profile-image rounded-circle" alt="{{ session('MKT_USER.displayName') }}" style="width: 60px;height: 60px;object-fit: cover;">
                                                @else --}}
                                                    <img src="{{asset('admins/img/demo/avatars/avatar-m.png')}}" class="rounded-circle profile-image" alt="{{ Auth::user()->DisplayName }}">
                                                {{-- @endif --}}
                                            </span>
                                            <div class="info-card-text">
                                                <div class="fs-lg text-truncate text-truncate-lg">{{ Auth::user()->DisplayName }}</div>
                                                <span class="text-truncate text-truncate-md opacity-80">{{ Auth::user()->RoleName }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider m-0"></div>
                                    <a href="#" class="dropdown-item" data-action="app-reset">
                                        <span data-i18n="drpdwn.reset_layout">Reset Layout</span>
                                    </a>
                                    <a href="#" class="dropdown-item" data-toggle="modal" data-target=".js-modal-settings">
                                        <span data-i18n="drpdwn.settings">Settings</span>
                                    </a>
                                    <div class="dropdown-divider m-0"></div>
                                    <a href="#" class="dropdown-item" data-action="app-fullscreen">
                                        <span data-i18n="drpdwn.fullscreen">Fullscreen</span>
                                        <i class="float-right text-muted fw-n">F11</i>
                                    </a>
                                    <div class="dropdown-divider m-0"></div>
                                    <a class="dropdown-item fw-500 pt-3 pb-3" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <span data-i18n="drpdwn.page-logout">Logout</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </header>
                    <!-- END Page Header -->
                    <!-- BEGIN Page Content -->
                    <!-- the #js-page-content id is needed for some plugins to initialize -->
                    <main id="js-page-content" role="main" class="page-content">
                        {{-- <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item">Application Intel</li>
                            <li class="breadcrumb-item active">Dashboard</li>
                            <li class="position-absolute pos-top pos-right d-none d-sm-block"><span class="js-get-date"></span></li>
                        </ol> --}}
                        @yield('content')
                    </main>
                    <!-- this overlay is activated only when mobile menu is triggered -->
                    <div class="page-content-overlay" data-action="toggle" data-class="mobile-nav-on"></div> <!-- END Page Content -->
                    <!-- END Page Footer -->
                
                    <!-- BEGIN Color profile -->
                    <!-- this area is hidden and will not be seen on screens or screen readers -->
                    <!-- we use this only for CSS color refernce for JS stuff -->
                    <p id="js-color-profile" class="d-none">
                        <span class="color-primary-50"></span>
                        <span class="color-primary-100"></span>
                        <span class="color-primary-200"></span>
                        <span class="color-primary-300"></span>
                        <span class="color-primary-400"></span>
                        <span class="color-primary-500"></span>
                        <span class="color-primary-600"></span>
                        <span class="color-primary-700"></span>
                        <span class="color-primary-800"></span>
                        <span class="color-primary-900"></span>
                        <span class="color-info-50"></span>
                        <span class="color-info-100"></span>
                        <span class="color-info-200"></span>
                        <span class="color-info-300"></span>
                        <span class="color-info-400"></span>
                        <span class="color-info-500"></span>
                        <span class="color-info-600"></span>
                        <span class="color-info-700"></span>
                        <span class="color-info-800"></span>
                        <span class="color-info-900"></span>
                        <span class="color-danger-50"></span>
                        <span class="color-danger-100"></span>
                        <span class="color-danger-200"></span>
                        <span class="color-danger-300"></span>
                        <span class="color-danger-400"></span>
                        <span class="color-danger-500"></span>
                        <span class="color-danger-600"></span>
                        <span class="color-danger-700"></span>
                        <span class="color-danger-800"></span>
                        <span class="color-danger-900"></span>
                        <span class="color-warning-50"></span>
                        <span class="color-warning-100"></span>
                        <span class="color-warning-200"></span>
                        <span class="color-warning-300"></span>
                        <span class="color-warning-400"></span>
                        <span class="color-warning-500"></span>
                        <span class="color-warning-600"></span>
                        <span class="color-warning-700"></span>
                        <span class="color-warning-800"></span>
                        <span class="color-warning-900"></span>
                        <span class="color-success-50"></span>
                        <span class="color-success-100"></span>
                        <span class="color-success-200"></span>
                        <span class="color-success-300"></span>
                        <span class="color-success-400"></span>
                        <span class="color-success-500"></span>
                        <span class="color-success-600"></span>
                        <span class="color-success-700"></span>
                        <span class="color-success-800"></span>
                        <span class="color-success-900"></span>
                        <span class="color-fusion-50"></span>
                        <span class="color-fusion-100"></span>
                        <span class="color-fusion-200"></span>
                        <span class="color-fusion-300"></span>
                        <span class="color-fusion-400"></span>
                        <span class="color-fusion-500"></span>
                        <span class="color-fusion-600"></span>
                        <span class="color-fusion-700"></span>
                        <span class="color-fusion-800"></span>
                        <span class="color-fusion-900"></span>
                    </p>
                    <!-- END Color profile -->
                </div>
            </div>
        </div>
        <!-- END Page Wrapper -->
        <!-- BEGIN Quick Menu -->
        <!-- to add more items, please make sure to change the variable '$menu-items: number;' in your _page-components-shortcut.scss -->
        <nav class="shortcut-menu d-none d-sm-block">
            <input type="checkbox" class="menu-open" name="menu-open" id="menu_open" />
            <label for="menu_open" class="menu-open-button ">
                <span class="app-shortcut-icon d-block"></span>
            </label>
            <a href="#" class="menu-item btn" data-toggle="tooltip" data-placement="left" title="Scroll Top">
                <i class="fal fa-arrow-up"></i>
            </a>
        
            <a href="{{ route('logout') }}" class="menu-item btn" data-toggle="tooltip" data-placement="left" title="Logout"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fal fa-sign-out"></i>
            </a>
            <a href="#" class="menu-item btn" data-action="app-fullscreen" data-toggle="tooltip" data-placement="left" title="Full Screen">
                <i class="fal fa-expand"></i>
            </a>
            <a href="#" class="menu-item btn" data-action="app-print" data-toggle="tooltip" data-placement="left" title="Print page">
                <i class="fal fa-print"></i>
            </a>
        </nav>
        <!-- END Quick Menu -->
       
        <!-- BEGIN Page Settings -->
        <div class="modal fade js-modal-settings modal-backdrop-transparent" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-right modal-md">
                <div class="modal-content">
                    <div class="dropdown-header bg-trans-gradient d-flex justify-content-center align-items-center w-100">
                        <h4 class="m-0 text-center color-white">
                            Layout Settings
                            <small class="mb-0 opacity-80">User Interface Settings</small>
                        </h4>
                        <button type="button" class="close text-white position-absolute pos-top pos-right p-2 m-1 mr-2" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><i class="fal fa-times"></i></span>
                        </button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="settings-panel">
                            <div class="mt-4 d-table w-100 px-5">
                                <div class="d-table-cell align-middle">
                                    <h5 class="p-0">
                                        App Layout
                                    </h5>
                                </div>
                            </div>
                            <div class="list" id="fh">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="header-function-fixed"></a>
                                <span class="onoffswitch-title">Fixed Header</span>
                                <span class="onoffswitch-title-desc">header is in a fixed at all times</span>
                            </div>
                            <div class="list" id="nff">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="nav-function-fixed"></a>
                                <span class="onoffswitch-title">Fixed Navigation</span>
                                <span class="onoffswitch-title-desc">left panel is fixed</span>
                            </div>
                            <div class="list" id="nfm">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="nav-function-minify"></a>
                                <span class="onoffswitch-title">Minify Navigation</span>
                                <span class="onoffswitch-title-desc">Skew nav to maximize space</span>
                            </div>
                            <div class="list" id="nfh">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="nav-function-hidden"></a>
                                <span class="onoffswitch-title">Hide Navigation</span>
                                <span class="onoffswitch-title-desc">roll mouse on edge to reveal</span>
                            </div>
                            <div class="list" id="nft">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="nav-function-top"></a>
                                <span class="onoffswitch-title">Top Navigation</span>
                                <span class="onoffswitch-title-desc">Relocate left pane to top</span>
                            </div>
                            <div class="list" id="mmb">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-main-boxed"></a>
                                <span class="onoffswitch-title">Boxed Layout</span>
                                <span class="onoffswitch-title-desc">Encapsulates to a container</span>
                            </div>
                            <div class="expanded">
                                <ul class="">
                                    <li>
                                        <div class="bg-fusion-50" data-action="toggle" data-class="mod-bg-1"></div>
                                    </li>
                                    <li>
                                        <div class="bg-warning-200" data-action="toggle" data-class="mod-bg-2"></div>
                                    </li>
                                    <li>
                                        <div class="bg-primary-200" data-action="toggle" data-class="mod-bg-3"></div>
                                    </li>
                                    <li>
                                        <div class="bg-success-300" data-action="toggle" data-class="mod-bg-4"></div>
                                    </li>
                                </ul>
                                <div class="list" id="mbgf">
                                    <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-fixed-bg"></a>
                                    <span class="onoffswitch-title">Fixed Background</span>
                                </div>
                            </div>
                            <div class="mt-4 d-table w-100 px-5">
                                <div class="d-table-cell align-middle">
                                    <h5 class="p-0">
                                        Mobile Menu
                                    </h5>
                                </div>
                            </div>
                            <div class="list" id="nmp">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="nav-mobile-push"></a>
                                <span class="onoffswitch-title">Push Content</span>
                                <span class="onoffswitch-title-desc">Content pushed on menu reveal</span>
                            </div>
                            <div class="list" id="nmno">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="nav-mobile-no-overlay"></a>
                                <span class="onoffswitch-title">No Overlay</span>
                                <span class="onoffswitch-title-desc">Removes mesh on menu reveal</span>
                            </div>
                            <div class="list" id="sldo">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="nav-mobile-slide-out"></a>
                                <span class="onoffswitch-title">Off-Canvas <sup>(beta)</sup></span>
                                <span class="onoffswitch-title-desc">Content overlaps menu</span>
                            </div>
                            <div class="mt-4 d-table w-100 px-5">
                                <div class="d-table-cell align-middle">
                                    <h5 class="p-0">
                                        Accessibility
                                    </h5>
                                </div>
                            </div>
                            <div class="list" id="mbf">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-bigger-font"></a>
                                <span class="onoffswitch-title">Bigger Content Font</span>
                                <span class="onoffswitch-title-desc">content fonts are bigger for readability</span>
                            </div>
                            <div class="list" id="mhc">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-high-contrast"></a>
                                <span class="onoffswitch-title">High Contrast Text (WCAG 2 AA)</span>
                                <span class="onoffswitch-title-desc">4.5:1 text contrast ratio</span>
                            </div>
                            <div class="list" id="mcb">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-color-blind"></a>
                                <span class="onoffswitch-title">Daltonism <sup>(beta)</sup> </span>
                                <span class="onoffswitch-title-desc">color vision deficiency</span>
                            </div>
                            <div class="list" id="mpc">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-pace-custom"></a>
                                <span class="onoffswitch-title">Preloader Inside</span>
                                <span class="onoffswitch-title-desc">preloader will be inside content</span>
                            </div>
                            <div class="mt-4 d-table w-100 px-5">
                                <div class="d-table-cell align-middle">
                                    <h5 class="p-0">
                                        Global Modifications
                                    </h5>
                                </div>
                            </div>
                            <div class="list" id="mcbg">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-clean-page-bg"></a>
                                <span class="onoffswitch-title">Clean Page Background</span>
                                <span class="onoffswitch-title-desc">adds more whitespace</span>
                            </div>
                            <div class="list" id="mhni">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-hide-nav-icons"></a>
                                <span class="onoffswitch-title">Hide Navigation Icons</span>
                                <span class="onoffswitch-title-desc">invisible navigation icons</span>
                            </div>
                            <div class="list" id="dan">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-disable-animation"></a>
                                <span class="onoffswitch-title">Disable CSS Animation</span>
                                <span class="onoffswitch-title-desc">Disables CSS based animations</span>
                            </div>
                            <div class="list" id="mhic">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-hide-info-card"></a>
                                <span class="onoffswitch-title">Hide Info Card</span>
                                <span class="onoffswitch-title-desc">Hides info card from left panel</span>
                            </div>
                            <div class="list" id="mlph">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-lean-subheader"></a>
                                <span class="onoffswitch-title">Lean Subheader</span>
                                <span class="onoffswitch-title-desc">distinguished page header</span>
                            </div>
                            <div class="list" id="mnl">
                                <a href="#" onclick="return false;" class="btn btn-switch" data-action="toggle" data-class="mod-nav-link"></a>
                                <span class="onoffswitch-title">Hierarchical Navigation</span>
                                <span class="onoffswitch-title-desc">Clear breakdown of nav links</span>
                            </div>
                            <div class="list mt-1">
                                <span class="onoffswitch-title">Global Font Size <small>(RESETS ON REFRESH)</small> </span>
                                <div class="btn-group btn-group-sm btn-group-toggle my-2" data-toggle="buttons">
                                    <label class="btn btn-default btn-sm" data-action="toggle-swap" data-class="root-text-sm" data-target="html">
                                        <input type="radio" name="changeFrontSize"> SM
                                    </label>
                                    <label class="btn btn-default btn-sm" data-action="toggle-swap" data-class="root-text" data-target="html">
                                        <input type="radio" name="changeFrontSize" checked=""> MD
                                    </label>
                                    <label class="btn btn-default btn-sm" data-action="toggle-swap" data-class="root-text-lg" data-target="html">
                                        <input type="radio" name="changeFrontSize"> LG
                                    </label>
                                    <label class="btn btn-default btn-sm" data-action="toggle-swap" data-class="root-text-xl" data-target="html">
                                        <input type="radio" name="changeFrontSize"> XL
                                    </label>
                                </div>
                                <span class="onoffswitch-title-desc d-block mb-0">Change <strong>root</strong> font size to effect rem
                                    values</span>
                            </div>
                            <hr class="mb-0 mt-4">
                            
                            <div class="mt-2 d-table w-100 pl-5 pr-3">
                                <div class="d-table-cell align-middle">
                                    <h5 class="p-0">
                                        Theme colors
                                    </h5>
                                </div>
                            </div>
                            <div class="expanded theme-colors pl-5 pr-3">
                                <ul class="m-0">
                                    <li>
                                        <a href="#" id="myapp-0" data-action="theme-update" data-themesave data-theme="" data-toggle="tooltip" data-placement="top" title="Wisteria (base css)" data-original-title="Wisteria (base css)"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-1" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-1.css')}}" data-toggle="tooltip" data-placement="top" title="Tapestry" data-original-title="Tapestry"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-2" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-2.css')}}" data-toggle="tooltip" data-placement="top" title="Atlantis" data-original-title="Atlantis"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-3" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-3.css')}}" data-toggle="tooltip" data-placement="top" title="Indigo" data-original-title="Indigo"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-4" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-4.css')}}" data-toggle="tooltip" data-placement="top" title="Dodger Blue" data-original-title="Dodger Blue"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-5" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-5.css')}}" data-toggle="tooltip" data-placement="top" title="Tradewind" data-original-title="Tradewind"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-6" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-6.css')}}" data-toggle="tooltip" data-placement="top" title="Cranberry" data-original-title="Cranberry"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-7" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-7.css')}}" data-toggle="tooltip" data-placement="top" title="Oslo Gray" data-original-title="Oslo Gray"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-8" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-8.css')}}" data-toggle="tooltip" data-placement="top" title="Chetwode Blue" data-original-title="Chetwode Blue"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-9" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-9.css')}}" data-toggle="tooltip" data-placement="top" title="Apricot" data-original-title="Apricot"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-10" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-10.css')}}" data-toggle="tooltip" data-placement="top" title="Blue Smoke" data-original-title="Blue Smoke"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-11" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-11.css')}}" data-toggle="tooltip" data-placement="top" title="Green Smoke" data-original-title="Green Smoke"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-12" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-12.css')}}" data-toggle="tooltip" data-placement="top" title="Wild Blue Yonder" data-original-title="Wild Blue Yonder"></a>
                                    </li>
                                    <li>
                                        <a href="#" id="myapp-13" data-action="theme-update" data-themesave data-theme="{{asset('admins/css/themes/cust-theme-13.css')}}" data-toggle="tooltip" data-placement="top" title="Emerald" data-original-title="Emerald"></a>
                                    </li>
                                </ul>
                            </div>
                            <hr class="mb-0 mt-4">
                            <div class="pl-5 pr-3 py-3 bg-faded">
                                <div class="row no-gutters">
                                    <div class="col-6 pr-1">
                                        <a href="#" class="btn btn-outline-danger fw-500 btn-block" data-action="app-reset">Reset Settings</a>
                                    </div>
                                    <div class="col-6 pl-1">
                                        <a href="#" class="btn btn-danger fw-500 btn-block" data-action="factory-reset">Factory Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div> <span id="saving"></span>
                    </div>
                </div>
            </div>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        <!-- END Page Settings -->
        <script src="{{asset('admins/js/vendors.bundle.js')}}"></script>
        <script src="{{asset('admins/js/app.bundle.js')}}"></script>
        <script src="{{asset('admins/js/notifications/sweetalert2/sweetalert2.bundle.js')}}"></script>
        <script type="text/javascript">
            /* Activate smart panels */
            $('#js-page-content').smartPanel();
        </script>


        <!-- The order of scripts is irrelevant. Please check out the plugin pages for more details about these plugins below: -->
        <script src="{{asset('admins/js/statistics/peity/peity.bundle.js')}}"></script>
        <script src="{{asset('admins/js/statistics/flot/flot.bundle.js')}}"></script>
        <script src="{{asset('admins/js/statistics/easypiechart/easypiechart.bundle.js')}}"></script>
        <script src="{{asset('admins/js/datagrid/datatables/datatables.bundle.js')}}"></script>
        <script src="{{asset('admins/js/notifications/toastr/toastr.js')}}"></script>

        <script src="{{asset('admins/js/formplugins/select2/select2.bundle.js')}}"></script>
        <script src="{{asset('admins/js/formplugins/bootstrap-datepicker/bootstrap-datepicker.js')}}"></script>
        <script src="{{asset('admins/js/datagrid/datatables/datatables.export.js')}}"></script>
        <script src="{{asset('admins/js/dependency/moment/moment.js')}}"></script>
        <script src="{{asset('admins/js/formplugins/summernote/summernote.js')}}"></script>
        <script src="{{asset('admins/js/statistics/d3/d3.js')}}"></script>
        <!-- c3 charts : MIT license -->
        <script src="{{asset('admins/js/statistics/c3/c3.js')}}"></script>
        <script src="{{asset('admins/js/statistics/demo-data/demo-c3.js')}}"></script>

        <script src="{{asset('admins/js/formplugins/bootstrap-daterangepicker/bootstrap-daterangepicker.js')}}"></script>
        <script src="{{asset('admins/js/pusher/service-pusher.js')}}"></script>
        <script src="{{asset('admins/js/export_xlsx.bundle.js')}}"></script>
        {!! Toastr::message() !!}

        @yield('script')

        <script>
            $(function() {
                (function()
                {   
                    'use strict';
                    window.addEventListener('load', function()
                    {
                        // Fetch all the forms we want to apply custom Bootstrap validation styles to
                        var forms = document.getElementsByClassName('needs-validation');
                        // Loop over them and prevent submission
                        var validation = Array.prototype.filter.call(forms, function(form)
                        {
                            form.addEventListener('submit', function(event)
                            {
                                if (form.checkValidity() === false)
                                {
                                    event.preventDefault();
                                    event.stopPropagation();
                                }
                                form.classList.add('was-validated');
                            }, false);
                        });
                    }, false);
                    var controls = {
                        leftArrow: '<i class="fal fa-angle-left" style="font-size: 1.25rem"></i>',
                        rightArrow: '<i class="fal fa-angle-right" style="font-size: 1.25rem"></i>'
                    }
                    // minimum setup
                    $('.datepicker').datepicker(
                    {
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: controls,
                        format: "dd-mm-yyyy"
                    });
                    $('.formatDatepicker').datepicker(
                    {
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: controls,
                        format: "yyyy-mm-dd"
                    });
                    $('.JournalDatepicker').datepicker(
                    {
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: controls,
                        format: "dd-mm-yyyy"
                    });


                    $('.select2').select2();

                        $(".select2-placeholder-multiple").select2(
                        {
                            placeholder: "Select status"
                        });
                        $(".js-hide-search").select2(
                        {
                            minimumResultsForSearch: 1 / 0
                        });
                        $(".js-max-length").select2(
                        {
                            maximumSelectionLength: 2,
                            placeholder: "Select maximum 2 items"
                        });
                        $(".select2-placeholder").select2(
                        {
                            placeholder: "Select a state",
                            allowClear: true
                        });

                        $(".js-select2-icons").select2(
                        {
                            minimumResultsForSearch: 1 / 0,
                            templateResult: icon,
                            templateSelection: icon,
                            escapeMarkup: function(elm)
                            {
                                return elm
                            }
                        });

                        function icon(elm)
                        {
                            elm.element;
                            return elm.id ? "<i class='" + $(elm.element).data("icon") + " mr-2'></i>" + elm.text : elm.text
                        }

                        $(".js-data-example-ajax").select2(
                        {
                            ajax:
                            {
                                url: "https://api.github.com/search/repositories",
                                dataType: 'json',
                                delay: 250,
                                data: function(params)
                                {
                                    return {
                                        q: params.term, // search term
                                        page: params.page
                                    };
                                },
                                processResults: function(data, params)
                                {
                                    // parse the results into the format expected by Select2
                                    // since we are using custom formatting functions we do not need to
                                    // alter the remote JSON data, except to indicate that infinite
                                    // scrolling can be used
                                    params.page = params.page || 1;

                                    return {
                                        results: data.items,
                                        pagination:
                                        {
                                            more: (params.page * 30) < data.total_count
                                        }
                                    };
                                },
                                cache: true
                            },
                            placeholder: 'Search for a repository',
                            escapeMarkup: function(markup)
                            {
                                return markup;
                            }, // let our custom formatter work
                            minimumInputLength: 1,
                            templateResult: formatRepo,
                            templateSelection: formatRepoSelection
                        });

                        function formatRepo(repo)
                        {
                            if (repo.loading)
                            {
                                return repo.text;
                            }

                            var markup = "<div class='select2-result-repository clearfix d-flex'>" +
                                "<div class='select2-result-repository__avatar mr-2'><img src='" + repo.owner.avatar_url + "' class='width-2 height-2 mt-1 rounded' /></div>" +
                                "<div class='select2-result-repository__meta'>" +
                                "<div class='select2-result-repository__title fs-lg fw-500'>" + repo.full_name + "</div>";

                            if (repo.description)
                            {
                                markup += "<div class='select2-result-repository__description fs-xs opacity-80 mb-1'>" + repo.description + "</div>";
                            }

                            markup += "<div class='select2-result-repository__statistics d-flex fs-sm'>" +
                                "<div class='select2-result-repository__forks mr-2'><i class='fal fa-lightbulb'></i> " + repo.forks_count + " Forks</div>" +
                                "<div class='select2-result-repository__stargazers mr-2'><i class='fal fa-star'></i> " + repo.stargazers_count + " Stars</div>" +
                                "<div class='select2-result-repository__watchers mr-2'><i class='fal fa-eye'></i> " + repo.watchers_count + " Watchers</div>" +
                                "</div>" +
                                "</div></div>";

                            return markup;
                        }

                        function formatRepoSelection(repo)
                        {
                            return repo.full_name || repo.text;
                        }
                        
                })();
            })
        </script>
    </body>
</html>
