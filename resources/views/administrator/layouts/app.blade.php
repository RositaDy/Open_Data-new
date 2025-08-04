<!DOCTYPE html>
<!--[if IE 8]>			<html class="ie ie8"> <![endif]-->
<!--[if IE 9]>			<html class="ie ie9"> <![endif]-->
<!--[if gt IE 9]><!-->	<html><!--<![endif]-->

<!-- Specific Page Data -->

<!-- End of Data -->

<head>
    <meta charset="utf-8" />
    <title>{{ $this_menu->nama_menu }} | Satudata Kota Surabaya</title>

    <meta name="description"
        content="Portal resmi data terbuka milik Pemkot Kota Surabaya yang berisikan data-data dari Perangkat Daerah di lingkungan Pemkot Kota Surabaya guna memenuhi kebutuhan masyarakat untuk akses data dan informasi yang akurat dan akuntabel dengan cepat.">
    <meta name="keywords"
        content="surabaya,satu,data,surabayasatudata,satudatasurabaya, satudatakotasurabaya, kota surabaya, data kota surabaya, data surabaya, dataset, infografik, analisis data, open data surabaya, satu data, satu data surabaya, satu data kota surabaya, satudata kota surabaya, data statistik, download data, data ekonomi, data kemiskinan, data kependudukan, data lingkungan hidup, data pariwisata, data kebudayaan, data pemerintah, data pendidikan, data sosial">

    <meta name="author" content="maduradev.com">

    <!-- Set the viewport width to device width for mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    
    <!-- Fav and touch icons -->
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="img/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="img/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="img/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="img/ico/apple-touch-icon-57-precomposed.png">
    <link rel="shortcut icon" href="{{ asset('images/satudata.ico') }}">
    
    
    <!-- CSS -->
       
    <!-- Bootstrap & FontAwesome & Entypo CSS -->
    <link href="{{ asset('bo/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/css/font-entypo.css') }}" rel="stylesheet" type="text/css">    

    <!-- Fonts CSS -->
    <link href="{{ asset('bo/css/fonts.css') }}"  rel="stylesheet" type="text/css">
               
    <!-- Plugin CSS -->
    <link href="{{ asset('bo/plugins/jquery-ui/jquery-ui.custom.min.css') }}" rel="stylesheet" type="text/css">    
    <link href="{{ asset('bo/plugins/prettyPhoto-plugin/css/prettyPhoto.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/plugins/isotope/css/isotope.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/plugins/pnotify/css/jquery.pnotify.css') }}" media="screen') }}" rel="stylesheet" type="text/css">    
	<link href="{{ asset('bo/plugins/google-code-prettify/prettify.css') }}" rel="stylesheet" type="text/css">

    <link href="{{ asset('bo/plugins/mCustomScrollbar/jquery.mCustomScrollbar.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/plugins/tagsInput/jquery.tagsinput.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/plugins/bootstrap-switch/bootstrap-switch.css') }}" rel="stylesheet" type="text/css">    
    <link href="{{ asset('bo/plugins/daterangepicker/daterangepicker-bs3.css') }}" rel="stylesheet" type="text/css">    
    <link href="{{ asset('bo/plugins/bootstrap-timepicker/bootstrap-timepicker.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/plugins/colorpicker/css/colorpicker.css') }}" rel="stylesheet" type="text/css">            

	<!-- Specific CSS -->
	<link href="{{ asset('bo/plugins/introjs/css/introjs.min.css') }}" rel="stylesheet" type="text/css">    
     
    <!-- Theme CSS -->
    <link href="{{ asset('bo/css/theme.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('bo/css/chrome.css') }}" rel="stylesheet" type="text/chrome">
    
    <!-- Responsive CSS -->
    <link href="{{ asset('bo/css/theme-responsive.min.css') }}" rel="stylesheet" type="text/css">

    <!-- for specific page in style css -->
    @yield('datatables-css')
    
    <!-- Custom CSS -->
    <link href="{{ asset('bo/custom/custom.css') }}" rel="stylesheet" type="text/css">

    <!-- Head SCRIPTS -->
    <script type="text/javascript" src="{{ asset('bo/js/modernizr.js') }}"></script>
    <script type="text/javascript" src="{{ asset('bo/js/mobile-detect.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('bo/js/mobile-detect-modernizr.js') }}"></script>

</head>

<body id="dashboard" class="full-layout nav-right-hide nav-right-start-hide nav-top-fixed responsive clearfix" data-smooth-scrolling="1">
    <div class="vd_body">

        @include('administrator.layouts.header')
         
        <div class="content">
            <div class="container">
                <div class="vd_navbar vd_nav-width vd_navbar-tabs-menu vd_navbar-left">
                    <div class="navbar-menu clearfix">
                        <div class="vd_panel-menu hidden-xs">
                            <span data-original-title="Expand All" data-toggle="tooltip" data-placement="bottom" data-action="expand-all" class="menu" data-intro="
                                        <strong>Expand Button</strong>
                                        <br/>To expand all menu on left navigation menu." data-step=4>
                                <i class="fa fa-sort-amount-asc"></i>
                            </span>
                        </div>
                        <h3 class="menu-title hide-nav-medium hide-nav-small">Administrator</h3>
                        <div class="vd_menu">
                            @include('administrator.layouts.menu')
                        </div>
                    </div>
                    <div class="navbar-spacing clearfix"></div>
                    <div class="vd_menu vd_navbar-bottom-widget">
                        <ul>
                            <li>
                                <a href="pages-logout.html">
                                    <span class="menu-icon">
                                        <i class="fa fa-sign-out"></i>
                                    </span>
                                    <span class="menu-text">Logout</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="vd_navbar vd_nav-width vd_navbar-chat vd_bg-black-80 vd_navbar-right">
                    <div class="navbar-tabs-menu clearfix">
                        <span class="expand-menu" data-action="expand-navbar-tabs-menu">
                            <span class="menu-icon menu-icon-left">
                                <i class="fa fa-ellipsis-h"></i>
                                <span class="badge vd_bg-red"> 20 </span>
                            </span>
                            <span class="menu-icon menu-icon-right">
                                <i class="fa fa-ellipsis-h"></i>
                                <span class="badge vd_bg-red"> 20 </span>
                            </span>
                        </span>
                        <div class="menu-container">
                            <div class="navbar-search-wrapper">
                                <div class="navbar-search vd_bg-black-30">
                                    <span class="append-icon">
                                        <i class="fa fa-search"></i>
                                    </span>
                                    <input type="text" placeholder="Search" class="vd_menu-search-text no-bg no-bd vd_white width-70" name="search">
                                    <div class="pull-right search-config">
                                        <a data-toggle="dropdown" href="javascript:void(0);" class="dropdown-toggle">
                                            <span class="prepend-icon vd_grey">
                                                <i class="fa fa-cog"></i>
                                            </span>
                                        </a>
                                        <ul role="menu" class="dropdown-menu">
                                            <li>
                                                <a href="#">Action</a>
                                            </li>
                                            <li>
                                                <a href="#">Another action</a>
                                            </li>
                                            <li>
                                                <a href="#">Something else here</a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <a href="#">Separated link</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="navbar-menu clearfix">
                        <div class="content-list content-image content-chat">
                            <ul class="list-wrapper no-bd-btm pd-lr-10">
                                <li class="group-heading vd_bg-black-20">FAVORITE</li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Jessylin <div class="menu-info">
                                                <span class="menu-date">Administrator </span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="badge status vd_bg-green">&nbsp;</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar-2.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Rodney Mc.Cardo <div class="menu-info">
                                                <span class="menu-date">Designer </span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="badge status vd_bg-grey">&nbsp;</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar-3.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Theresia Minoque <div class="menu-info">
                                                <span class="menu-date">Engineering </span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="badge status vd_bg-green">&nbsp;</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="group-heading vd_bg-black-20">FRIENDS</li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar-4.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Greg Grog <div class="menu-info">
                                                <span class="menu-date">Developer </span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="badge status vd_bg-grey">&nbsp;</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar-5.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Stefanie Imburgh <div class="menu-info">
                                                <span class="menu-date">Dancer</span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="vd_grey font-sm">
                                                <i class="fa fa-mobile"></i>
                                            </span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar-6.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Matt Demon <div class="menu-info">
                                                <span class="menu-date">Musician </span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="vd_grey font-sm">
                                                <i class="fa fa-mobile"></i>
                                            </span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar-7.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Jeniffer Anastasia <div class="menu-info">
                                                <span class="menu-date">Senior Developer </span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="badge status vd_bg-green">&nbsp;</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <div class="menu-icon">
                                            <img src="{{ asset('bo/img/avatar/avatar-8.jpg') }}" alt="example image">
                                        </div>
                                        <div class="menu-text">Daniel Dreamon <div class="menu-info">
                                                <span class="menu-date">Sales Executive </span>
                                            </div>
                                        </div>
                                        <div class="menu-badge">
                                            <span class="badge status vd_bg-green">&nbsp;</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="navbar-spacing clearfix"></div>
                </div>
                <!-- Middle Content Start -->
                <div class="vd_content-wrapper">
                    <div class="vd_container">
                        <div class="vd_content clearfix">
                            <div class="vd_head-section clearfix">
                                <div class="vd_panel-header">
                                    <ul class="breadcrumb">
                                        <li>
                                            <a href="{{ url('admin/dashboard') }}">Home</a>
                                        </li>
                                        <li class="active">{{ $this_menu->nama_menu }}</li>
                                    </ul>
                                    <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="
                                                                                    <strong>Expand Control</strong>
                                                                                    <br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5 data-position="left">
                                        <div data-action="remove-navbar" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu">
                                            <i class="fa fa-arrows-h"></i>
                                        </div>
                                        <div data-action="remove-header" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu">
                                            <i class="fa fa-arrows-v"></i>
                                        </div>
                                        <div data-action="fullscreen" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu">
                                            <i class="glyphicon glyphicon-fullscreen"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- vd_head-section -->
                            <div class="vd_title-section clearfix">
                                <div class="vd_panel-header">
                                    <h1>{{ $this_menu->nama_menu }}</h1>
                                    <!-- <small class="subtitle">Analytics Dashboard Example</small> -->
                                    <div class="vd_panel-menu  hidden-xs">
                                        <!-- menu -->
                                        <div class="menu">
                                            <div data-action="click-trigger">
                                                <span class="menu-icon mgr-10">
                                                    <i class="fa fa-filter"></i>
                                                </span>Filter <i class="fa fa-angle-down"></i>
                                            </div>
                                            <div class="vd_mega-menu-content width-xs-2 left-xs" data-action="click-target">
                                                <div class="child-menu">
                                                    <div class="content-list content-menu">
                                                        <ul class="list-wrapper pd-lr-10">
                                                            <li>
                                                                <a href="#">
                                                                    <div class="menu-icon">
                                                                        <i class=" fa fa-user"></i>
                                                                    </div>
                                                                    <div class="menu-text">Filter User</div>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#">
                                                                    <div class="menu-icon">
                                                                        <i class=" fa fa-calendar"></i>
                                                                    </div>
                                                                    <div class="menu-text">Filter Date</div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- menu -->
                                    </div>
                                    <!-- vd_panel-menu -->
                                </div>
                                <!-- vd_panel-header -->
                            </div>
                            <!-- vd_title-section -->
                            <div class="vd_content-section clearfix">
                                @yield('content')
                            </div>
                            <!-- .vd_content-section -->
                        </div>
                        <!-- .vd_content -->
                    </div>
                    <!-- .vd_container -->
                </div>
                <!-- .vd_content-wrapper -->
                <!-- Middle Content End -->
            </div>
            <!-- .container -->
        </div>
        <!-- .content -->

        <!-- Footer Start -->
        <footer class="footer-1" id="footer">
            <div class="vd_bottom ">
                <div class="container">
                    <div class="row">
                        <div class=" col-xs-12">
                            <div class="copyright"> Copyright &copy;2014 Venmond Inc. All Rights Reserved </div>
                        </div>
                    </div>
                    <!-- row -->
                </div>
                <!-- container -->
            </div>
        </footer>
        <!-- Footer END -->
</div>

<!-- .vd_body END  -->
<a id="back-top" href="#" data-action="backtop" class="vd_back-top visible"> <i class="fa  fa-angle-up"> </i> </a>

<!--
<a class="back-top" href="#" id="back-top"> <i class="icon-chevron-up icon-white"> </i> </a> -->

<!-- Javascript =============================================== --> 
<!-- Placed at the end of the document so the pages load faster --> 
<script type="text/javascript" src="{{ asset('bo/js/jquery.js') }}"></script> 
<!--[if lt IE 9]>
  <script type="text/javascript" src="js/excanvas.js"></script>      
<![endif]-->
<script type="text/javascript" src="{{ asset('bo/js/bootstrap.min.js') }}"></script> 
<script type="text/javascript" src="{{ asset('bo/plugins/jquery-ui/jquery-ui.custom.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('bo/js/caroufredsel.js') }}"></script> 
<script type="text/javascript" src="{{ asset('bo/js/plugins.js') }}"></script>

<script type="text/javascript" src="{{ asset('bo/plugins/breakpoints/breakpoints.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/prettyPhoto-plugin/js/jquery.prettyPhoto.js') }}"></script> 

<script type="text/javascript" src="{{ asset('bo/plugins/mCustomScrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/tagsInput/jquery.tagsinput.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/bootstrap-switch/bootstrap-switch.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/blockUI/jquery.blockUI.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/pnotify/js/jquery.pnotify.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('bo/js/theme.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/custom/custom.js') }}"></script>
 
<!-- Specific Page Scripts Put Here -->
@yield('datatables-js')

<!-- Flot Chart  -->
<script type="text/javascript" src="{{ asset('bo/plugins/flot/jquery.flot.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/flot/jquery.flot.resize.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/flot/jquery.flot.pie.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/flot/jquery.flot.categories.min.js') }}"></script>

<!-- Vector Map -->
<script type="text/javascript" src="{{ asset('bo/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>

<!-- Sparkline -->
<script type="text/javascript" src="{{ asset('bo/plugins/sparkline/jquery.sparkline.min.js') }}"></script>

<!-- Intro JS (Tour) -->
<script type="text/javascript" src="{{ asset('bo/plugins/introjs/js/intro.min.js') }}"></script>

@yield('custom-js')

</body>
</html>