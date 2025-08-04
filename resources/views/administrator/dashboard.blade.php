@extends('administrator.layouts.app')

@section('content')


                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-6">
                                                <div class="panel widget">
                                                    <div class="panel-heading vd_bg-red">
                                                        <h3 class="panel-title">
                                                            <span class="menu-icon">
                                                                <i class="fa fa-dot-circle-o"></i>
                                                            </span> Visits
                                                        </h3>
                                                        <div class="vd_panel-menu">
                                                            <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                                <div class="menu-trigger" data-action="click-trigger">
                                                                    <i class="icon-cog"></i>
                                                                </div>
                                                                <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                                    <div class="child-menu">
                                                                        <div class="content-list content-menu">
                                                                            <ul class="list-wrapper pd-lr-10">
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-user"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Edit Profile</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-trophy"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">My Achievements</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-envelope"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Messages</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="line"></li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-tasks"></i>
                                                                                        </div>
                                                                                        <div class="menu-text"> Tasks</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-lock"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Privacy</div>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- vd_panel-menu -->
                                                    </div>
                                                    <div class="panel-body">
                                                        <div class="row mgbt-xs-0">
                                                            <div class="col-xs-8">
                                                                <h2 class="vd_red mgbt-xs-0">157,303</h2>
                                                                <div class="vd_grey">% of Total: 100.00% (1,201)</div>
                                                            </div>
                                                            <div class="col-xs-4">
                                                                <div id="total-sparkline" class="mgtp-15 mgr-10 text-right"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-6">
                                                <div class="panel widget">
                                                    <div class="panel-heading vd_bg-blue">
                                                        <h3 class="panel-title">
                                                            <span class="menu-icon">
                                                                <i class="fa fa-dot-circle-o"></i>
                                                            </span> Bounce Rate
                                                        </h3>
                                                        <div class="vd_panel-menu">
                                                            <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                                <div class="menu-trigger" data-action="click-trigger">
                                                                    <i class="icon-cog"></i>
                                                                </div>
                                                                <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                                    <div class="child-menu">
                                                                        <div class="content-list content-menu">
                                                                            <ul class="list-wrapper pd-lr-10">
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-user"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Edit Profile</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-trophy"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">My Achievements</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-envelope"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Messages</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="line"></li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-tasks"></i>
                                                                                        </div>
                                                                                        <div class="menu-text"> Tasks</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-lock"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Privacy</div>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- vd_panel-menu -->
                                                    </div>
                                                    <div class="panel-body">
                                                        <div class="row mgbt-xs-0">
                                                            <div class="col-xs-8">
                                                                <h2 class="vd_blue mgbt-xs-0">85.76%</h2>
                                                                <div class="vd_grey">Site Avg: 85.76% (0.00%)</div>
                                                            </div>
                                                            <div class="col-xs-4">
                                                                <div id="bounce-sparkline" class="mgtp-15 mgr-10 text-right"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-6">
                                                <div class="panel widget">
                                                    <div class="panel-heading vd_bg-green">
                                                        <h3 class="panel-title">
                                                            <span class="menu-icon">
                                                                <i class="fa fa-dot-circle-o"></i>
                                                            </span> SEO per Visit Value
                                                        </h3>
                                                        <div class="vd_panel-menu">
                                                            <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                                <div class="menu-trigger" data-action="click-trigger">
                                                                    <i class="icon-cog"></i>
                                                                </div>
                                                                <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                                    <div class="child-menu">
                                                                        <div class="content-list content-menu">
                                                                            <ul class="list-wrapper pd-lr-10">
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-user"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Edit Profile</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-trophy"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">My Achievements</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-envelope"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Messages</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="line"></li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-tasks"></i>
                                                                                        </div>
                                                                                        <div class="menu-text"> Tasks</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-lock"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Privacy</div>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- vd_panel-menu -->
                                                    </div>
                                                    <div class="panel-body">
                                                        <div class="row mgbt-xs-0">
                                                            <div class="col-xs-8">
                                                                <h2 class="vd_green mgbt-xs-0">
                                                                    <i class="fa fa-usd"></i> 85.76
                                                                </h2>
                                                                <div class="vd_grey">SEO Value: $85.76 </div>
                                                            </div>
                                                            <div class="col-xs-4">
                                                                <div id="seo-sparkline" class="mgtp-15 mgr-10 text-right"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-6">
                                                <div class="panel widget">
                                                    <div class="panel-heading vd_bg-yellow">
                                                        <h3 class="panel-title">
                                                            <span class="menu-icon">
                                                                <i class="fa fa-dot-circle-o"></i>
                                                            </span> RPC
                                                        </h3>
                                                        <div class="vd_panel-menu">
                                                            <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                                <div class="menu-trigger" data-action="click-trigger">
                                                                    <i class="icon-cog"></i>
                                                                </div>
                                                                <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                                    <div class="child-menu">
                                                                        <div class="content-list content-menu">
                                                                            <ul class="list-wrapper pd-lr-10">
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-user"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Edit Profile</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-trophy"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">My Achievements</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-envelope"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Messages</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="line"></li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-tasks"></i>
                                                                                        </div>
                                                                                        <div class="menu-text"> Tasks</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-lock"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Privacy</div>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- vd_panel-menu -->
                                                    </div>
                                                    <div class="panel-body">
                                                        <div class="row mgbt-xs-0">
                                                            <div class="col-xs-8">
                                                                <h2 class="vd_yellow mgbt-xs-0">
                                                                    <i class="fa fa-usd"></i> 8.23
                                                                </h2>
                                                                <div class="vd_grey">Site Avg: $8.23 </div>
                                                            </div>
                                                            <div class="col-xs-4">
                                                                <div id="rpc-sparkline" class="mgtp-15 mgr-10 text-right"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--panel -->
                                            </div>
                                            <div class="col-md-12 col-sm-12">
                                                <div class="panel widget">
                                                    <div class="panel-heading vd_bg-grey">
                                                        <h3 class="panel-title">
                                                            <span class="menu-icon">
                                                                <i class="fa fa-dot-circle-o"></i>
                                                            </span> Keywords Visits and Convertion
                                                        </h3>
                                                        <div class="vd_panel-menu">
                                                            <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                                <div class="menu-trigger" data-action="click-trigger">
                                                                    <i class="icon-cog"></i>
                                                                </div>
                                                                <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                                    <div class="child-menu">
                                                                        <div class="content-list content-menu">
                                                                            <ul class="list-wrapper pd-lr-10">
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-user"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Edit Profile</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-trophy"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">My Achievements</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-envelope"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Messages</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="line"></li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" fa fa-tasks"></i>
                                                                                        </div>
                                                                                        <div class="menu-text"> Tasks</div>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#">
                                                                                        <div class="menu-icon">
                                                                                            <i class=" icon-lock"></i>
                                                                                        </div>
                                                                                        <div class="menu-text">Privacy</div>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- vd_panel-menu -->
                                                    </div>
                                                    <div class="panel-body  table-responsive">
                                                        <table class="table table-condensed table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Keywords</th>
                                                                    <th class="text-center" style="width:60px;">Visits</th>
                                                                    <th class="text-center" style="width:120px;">Convertion Rate</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Pan</td>
                                                                    <td class="text-center">4,123</td>
                                                                    <td class="text-center">20%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Fork</td>
                                                                    <td class="text-center">123</td>
                                                                    <td class="text-center">5%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Big Bowl</td>
                                                                    <td class="text-center">789</td>
                                                                    <td class="text-center">23%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Cooking Utensils</td>
                                                                    <td class="text-center">224</td>
                                                                    <td class="text-center">1%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Ketchup Bottle</td>
                                                                    <td class="text-center">3,294</td>
                                                                    <td class="text-center">12%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Pan</td>
                                                                    <td class="text-center">4,123</td>
                                                                    <td class="text-center">20%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Fork</td>
                                                                    <td class="text-center">123</td>
                                                                    <td class="text-center">5%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Big Bowl</td>
                                                                    <td class="text-center">789</td>
                                                                    <td class="text-center">23%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Cooking Utensils</td>
                                                                    <td class="text-center">224</td>
                                                                    <td class="text-center">1%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Ketchup Bottle</td>
                                                                    <td class="text-center">3,294</td>
                                                                    <td class="text-center">12%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Pan</td>
                                                                    <td class="text-center">4,123</td>
                                                                    <td class="text-center">20%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Fork</td>
                                                                    <td class="text-center">123</td>
                                                                    <td class="text-center">5%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Big Bowl</td>
                                                                    <td class="text-center">789</td>
                                                                    <td class="text-center">23%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Cooking Utensils</td>
                                                                    <td class="text-center">224</td>
                                                                    <td class="text-center">1%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Ketchup Bottle</td>
                                                                    <td class="text-center">3,294</td>
                                                                    <td class="text-center">12%</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Big Bowl</td>
                                                                    <td class="text-center">789</td>
                                                                    <td class="text-center">23%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- col-md-3 -->
                                    <div class="col-md-5">
                                        <div class="panel vd_double-chart-widget light-widget widget">
                                            <div class="panel-body-list">
                                                <div class="vd_panel-menu">
                                                    <div data-action="refresh" class="menu entypo-icon smaller-font" data-placement="bottom" data-toggle="tooltip" data-original-title="Refresh">
                                                        <i class="icon-cycle"></i>
                                                    </div>
                                                    <div class="menu entypo-icon smaller-font" data-placement="bottom" data-toggle="tooltip" data-original-title="Config">
                                                        <div data-action="click-trigger" class="menu-trigger">
                                                            <i class="icon-cog"></i>
                                                        </div>
                                                        <div class="vd_mega-menu-content  width-xs-2  left-xs" data-action="click-target">
                                                            <div class="child-menu">
                                                                <div class="content-list content-menu">
                                                                    <ul class="list-wrapper pd-lr-10">
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-user"></i>
                                                                                </div>
                                                                                <div class="menu-text">Panel Menu</div>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="menu entypo-icon" data-placement="bottom" data-toggle="tooltip" data-original-title="Close" data-action="close">
                                                        <i class="icon-cross"></i>
                                                    </div>
                                                </div>
                                                <!-- vd_panel-menu -->
                                                <div class="pd-20">
                                                    <h5 class="mgbt-xs-20 mgtp-20">
                                                        <span class="menu-icon append-icon">
                                                            <i class="icon-graph"></i>
                                                        </span>
                                                        <strong>Total Vs Non Paid Visits</strong> (Last 30 Days)
                                                    </h5>
                                                    <div id="double-chart" style="height:255px; "></div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Panel Widget -->
                                        <div class="panel vd_double-chart-widget light-widget widget">
                                            <div class="panel-body-list">
                                                <div class="vd_panel-menu">
                                                    <div data-action="refresh" class="menu entypo-icon smaller-font" data-placement="bottom" data-toggle="tooltip" data-original-title="Refresh">
                                                        <i class="icon-cycle"></i>
                                                    </div>
                                                    <div class="menu entypo-icon smaller-font" data-placement="bottom" data-toggle="tooltip" data-original-title="Config">
                                                        <div data-action="click-trigger" class="menu-trigger">
                                                            <i class="icon-cog"></i>
                                                        </div>
                                                        <div class="vd_mega-menu-content  width-xs-2  left-xs" data-action="click-target">
                                                            <div class="child-menu">
                                                                <div class="content-list content-menu">
                                                                    <ul class="list-wrapper pd-lr-10">
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-user"></i>
                                                                                </div>
                                                                                <div class="menu-text">Panel Menu</div>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="menu entypo-icon" data-placement="bottom" data-toggle="tooltip" data-original-title="Close" data-action="close">
                                                        <i class="icon-cross"></i>
                                                    </div>
                                                </div>
                                                <!-- vd_panel-menu -->
                                                <div class="pd-20">
                                                    <h5 class="mgbt-xs-20 mgtp-20">
                                                        <span class="menu-icon append-icon">
                                                            <i class="icon-graph"></i>
                                                        </span>
                                                        <strong>Total Unique Vs New Visitors</strong> (Last 30 Days)
                                                    </h5>
                                                    <div id="double-chart-2" style="height:255px; "></div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Panel Widget -->
                                        <div class="panel map-widget widget">
                                            <div class="panel-heading vd_bg-yellow">
                                                <h3 class="panel-title">
                                                    <span class="menu-icon">
                                                        <i class="glyphicon glyphicon-map-marker"></i>
                                                    </span>
                                                    <span class="menu-text">Visitor Map</span>
                                                </h3>
                                                <div class="vd_panel-menu">
                                                    <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                        <div class="menu-trigger" data-action="click-trigger">
                                                            <i class="icon-cog"></i>
                                                        </div>
                                                        <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                            <div class="child-menu">
                                                                <div class="content-list content-menu">
                                                                    <ul class="list-wrapper pd-lr-10">
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-user"></i>
                                                                                </div>
                                                                                <div class="menu-text">Edit Profile</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-trophy"></i>
                                                                                </div>
                                                                                <div class="menu-text">My Achievements</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-envelope"></i>
                                                                                </div>
                                                                                <div class="menu-text">Messages</div>
                                                                            </a>
                                                                        </li>
                                                                        <li class="line"></li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-tasks"></i>
                                                                                </div>
                                                                                <div class="menu-text"> Tasks</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-lock"></i>
                                                                                </div>
                                                                                <div class="menu-text">Privacy</div>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- vd_panel-menu -->
                                            </div>
                                            <div class="panel-body-list">
                                                <div id="map1" style="height: 348px;"></div>
                                                <div class="vd_info br">
                                                    <h5 class="text-right font-semibold">
                                                        <strong>TOTAL VISITS</strong>
                                                    </h5>
                                                    <h3 class="text-right  vd_red">
                                                        <span class="append-icon">
                                                            <i class="fa fa-map-marker"></i>
                                                        </span>3,546,456
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Panel Widget -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="panel vd_map-widget widget">
                                            <div class="panel-heading vd_bg-red">
                                                <h3 class="panel-title">
                                                    <span class="menu-icon">
                                                        <i class="icon-pie"></i>
                                                    </span> Web Browser Sources
                                                </h3>
                                                <div class="vd_panel-menu">
                                                    <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                        <div class="menu-trigger" data-action="click-trigger">
                                                            <i class="icon-cog"></i>
                                                        </div>
                                                        <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                            <div class="child-menu">
                                                                <div class="content-list content-menu">
                                                                    <ul class="list-wrapper pd-lr-10">
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-user"></i>
                                                                                </div>
                                                                                <div class="menu-text">Edit Profile</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-trophy"></i>
                                                                                </div>
                                                                                <div class="menu-text">My Achievements</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-envelope"></i>
                                                                                </div>
                                                                                <div class="menu-text">Messages</div>
                                                                            </a>
                                                                        </li>
                                                                        <li class="line"></li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-tasks"></i>
                                                                                </div>
                                                                                <div class="menu-text"> Tasks</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-lock"></i>
                                                                                </div>
                                                                                <div class="menu-text">Privacy</div>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- vd_panel-menu -->
                                            </div>
                                            <div class="panel-body">
                                                <div id="pie-chart" class="pie-chart" style="height:250px;"></div>
                                            </div>
                                            <!-- panel-body -->
                                        </div>
                                        <!-- panel-->
                                        <div class="panel vd_map-widget widget">
                                            <div class="panel-heading vd_bg-blue">
                                                <h3 class="panel-title">
                                                    <span class="menu-icon">
                                                        <i class="icon-pie"></i>
                                                    </span> New Vs Returning Visitors
                                                </h3>
                                                <div class="vd_panel-menu">
                                                    <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                        <div class="menu-trigger" data-action="click-trigger">
                                                            <i class="icon-cog"></i>
                                                        </div>
                                                        <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                            <div class="child-menu">
                                                                <div class="content-list content-menu">
                                                                    <ul class="list-wrapper pd-lr-10">
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-user"></i>
                                                                                </div>
                                                                                <div class="menu-text">Edit Profile</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-trophy"></i>
                                                                                </div>
                                                                                <div class="menu-text">My Achievements</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-envelope"></i>
                                                                                </div>
                                                                                <div class="menu-text">Messages</div>
                                                                            </a>
                                                                        </li>
                                                                        <li class="line"></li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-tasks"></i>
                                                                                </div>
                                                                                <div class="menu-text"> Tasks</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-lock"></i>
                                                                                </div>
                                                                                <div class="menu-text">Privacy</div>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- vd_panel-menu -->
                                            </div>
                                            <div class="panel-body">
                                                <div id="donut-chart" class="donut-chart" style="height:253px;"></div>
                                            </div>
                                            <!-- panel-body -->
                                        </div>
                                        <!-- panel-->
                                        <div class="panel widget">
                                            <div class="panel-heading vd_bg-grey">
                                                <h3 class="panel-title">
                                                    <span class="menu-icon">
                                                        <i class="icon-mobile"></i>
                                                    </span> Visit By Device Type
                                                </h3>
                                                <div class="vd_panel-menu">
                                                    <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                        <div class="menu-trigger" data-action="click-trigger">
                                                            <i class="icon-cog"></i>
                                                        </div>
                                                        <div data-action="click-target" class="vd_mega-menu-content  width-xs-2  left-xs">
                                                            <div class="child-menu">
                                                                <div class="content-list content-menu">
                                                                    <ul class="list-wrapper pd-lr-10">
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-user"></i>
                                                                                </div>
                                                                                <div class="menu-text">Edit Profile</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-trophy"></i>
                                                                                </div>
                                                                                <div class="menu-text">My Achievements</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-envelope"></i>
                                                                                </div>
                                                                                <div class="menu-text">Messages</div>
                                                                            </a>
                                                                        </li>
                                                                        <li class="line"></li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" fa fa-tasks"></i>
                                                                                </div>
                                                                                <div class="menu-text"> Tasks</div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="#">
                                                                                <div class="menu-icon">
                                                                                    <i class=" icon-lock"></i>
                                                                                </div>
                                                                                <div class="menu-text">Privacy</div>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- vd_panel-menu -->
                                            </div>
                                            <div class="panel-body  table-responsive">
                                                <table class="table table-condensed table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Device</th>
                                                            <th class="text-center" style="width:60px;">Visits</th>
                                                            <th class="text-center" style="width:120px;">Convertion Rate</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>iPhone 5</td>
                                                            <td class="text-center">4,123</td>
                                                            <td class="text-center">20%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>iPad</td>
                                                            <td class="text-center">123</td>
                                                            <td class="text-center">5%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>PC Desktop</td>
                                                            <td class="text-center">789</td>
                                                            <td class="text-center">23%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>iMac</td>
                                                            <td class="text-center">224</td>
                                                            <td class="text-center">1%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>GT 5100</td>
                                                            <td class="text-center">3,294</td>
                                                            <td class="text-center">12%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>iPod Touch</td>
                                                            <td class="text-center">4,123</td>
                                                            <td class="text-center">20%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Desire</td>
                                                            <td class="text-center">123</td>
                                                            <td class="text-center">5%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>(not set)</td>
                                                            <td class="text-center">789</td>
                                                            <td class="text-center">23%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>GT-I9000</td>
                                                            <td class="text-center">224</td>
                                                            <td class="text-center">1%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Desire</td>
                                                            <td class="text-center">3,294</td>
                                                            <td class="text-center">12%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Nokia Z Series</td>
                                                            <td class="text-center">4,123</td>
                                                            <td class="text-center">20%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Laptop</td>
                                                            <td class="text-center">123</td>
                                                            <td class="text-center">5%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- panel-body -->
                                        </div>
                                        <!--panel -->
                                    </div>
                                </div>
                                <!-- row -->

@endsection

@section('custom-js')
<script type="text/javascript">
    $(window).load(function() {
        "use strict";

        $(window).on("resize", function() {
            plot.resize();
            plot.setupGrid();
            plot.draw();
        });

        $("#total-sparkline").sparkline([1, 4, 6, 2, 0, 5, 6, 4], {
            type: 'line',
            height: '30px',
            width: '70px',
            lineColor: '#F85D2C',
            fillColor: '#f9b099'
        });

        $("#bounce-sparkline").sparkline([3, 7, 2, 4, 1, 6, 8, 5], {
            type: 'line',
            height: '30px',
            width: '70px',
            lineColor: '#23709E',
            fillColor: '#83badb'
        });

        $("#seo-sparkline").sparkline([1, 4, 6, 2, 0, 5, 6, 4], {
            type: 'bar',
            height: '30px',
            barWidth: 6,
            barSpacing: 2,
            barColor: '#1FAE66',
            negBarColor: '#1FAE66'
        });

        $("#rpc-sparkline").sparkline([3, 6, 4, 7, 6, 2, 9, 3], {
            type: 'bar',
            height: '30px',
            barWidth: 6,
            barSpacing: 2,
            barColor: '#F89C2C',
            negBarColor: '#F89C2C'
        });




        $.fn.UseTooltip = function() {
            var previousPoint = null;

            $(this).bind("plothover", function(event, pos, item) {
                if (item) {
                    if (previousPoint != item.dataIndex) {

                        previousPoint = item.dataIndex;

                        $("#tooltip").remove();
                        var x = item.datapoint[0].toFixed(2),
                            y = item.datapoint[1].toFixed(2);

                        showTooltip(item.pageX, item.pageY,
                            "<p class='vd_bg-green'><strong class='mgr-10 mgl-10'>" + Math.round(x) + " NOV 2013 </strong></p>" +
                            "<div style='padding: 0 10px 10px;'>" +
                            "<div>" + item.series.label + ": <strong>" + Math.round(y) + "</strong></div>" +
                            "</div>"
                        );
                    }
                } else {
                    $("#tooltip").remove();
                    previousPoint = null;
                }
            });
        };

        function showTooltip(x, y, contents) {
            $('<div id="tooltip">' + contents + '</div>').css({
                position: 'absolute',
                display: 'none',
                top: y + 5,
                left: x + 20,
                size: '10',
                //				'border-top' : '3px solid #1FAE66',
                'background-color': '#111111',
                color: "#FFFFFF",
                opacity: 0.85
            }).appendTo("body").fadeIn(200);
        }


        /* DOUBLE CHART */

        var data = [];
        for (var i = 1; i < 8; i += 1) {
            data.push([i, Math.random() * 600 + 300])
        }
        var data_2 = [];
        for (var i = 1; i < 8; i += 1) {
            data_2.push([i, Math.random() * 200 + 100])
        }

        //		var data = [ [1, 200], [2, 320], [3, 220], [4, 480], [5, 340], [6, 560], [7, 700], [8, 400], [9, 520], [10, 320], [11, 80], [12, 340], [13, 640], [14, 400], [15, 250], [16, 100], [17, 280], [18, 670], [19, 350], [20, 800] ];

        var bgcolor = $('#double-chart').parent().css('background-color');
        var plot = $.plot("#double-chart", [{
                data: data,
                label: "Sum of Visits",
                color: '#F85D2C',
                animator: {
                    steps: 60,
                    duration: 1000,
                    start: 0
                },
                shadowSize: 0,
                points: {
                    show: true,
                    fill: true,
                    lineWidth: 0,
                    fillColor: "#FFFFFF",
                    radius: 8,

                },
            },
            {
                data: data,
                label: "Sum of Visits",
                color: '#FFFFFF',
                animator: {
                    steps: 60,
                    duration: 1000,
                    start: 0
                },
                shadowSize: 0,
                points: {
                    show: true,
                    fill: true,
                    lineWidth: 0,
                    fillColor: "#F85D2C",
                    radius: 4,

                },
                grid: {
                    hoverable: false,
                    clickable: false,
                },
                lines: false,
                legend: {
                    show: false
                }
            },


            {
                data: data_2,
                label: "Sum of Non Paid Visits",
                lines: {
                    fill: true,
                    lineWidth: 0
                },
                points: {
                    show: false,
                    fill: false,
                    lineWidth: 3,
                    fillColor: "#f35958",
                    radius: 6,

                },
                color: "#f35958"
            }
        ], {
            data: data,
            shadowSize: 0,
            series: {
                lines: {
                    show: true,
                    fill: false,
                },
                points: {
                    show: true,
                    fill: true,
                    lineWidth: 3,
                    fillColor: "#f35958",
                    radius: 6,

                },
            },

            grid: {
                backgroundColor: {
                    colors: [bgcolor, bgcolor]
                },
                hoverable: true,
                clickable: true,
                borderWidth: false,
                borderColor: "#f0f0f0",
                axisMargin: 10,
                labelMargin: 15,
                autoHighlight: true,
                margin: 0,
                mouseActiveRadius: 10
            },
            xaxis: {
                autoscaleMargin: "1",
                tickDecimals: null,
                min: 1,
                max: 7,
                tickLength: 0,
                show: true,
            },
            yaxis: {
                show: true,
                min: 0,
                max: 1000,
                reserveSpace: true,
                color: "#EAEAEA",

            },
            legend: {
                show: false,
            },
            //			highlightColor: "#37b7f3"		
        });


        $("#double-chart").UseTooltip();



        /* DOUBLE CHART 2 */

        var data = [];
        for (var i = 1; i < 31; i += 1) {
            data.push([i, Math.random() * 700 + 200])
        }
        var data_2 = [];
        for (var i = 1; i < 31; i += 1) {
            data_2.push([i, Math.random() * 300 + 100])
        }

        //		var data = [ [1, 200], [2, 320], [3, 220], [4, 480], [5, 340], [6, 560], [7, 700], [8, 400], [9, 520], [10, 320], [11, 80], [12, 340], [13, 640], [14, 400], [15, 250], [16, 100], [17, 280], [18, 670], [19, 350], [20, 800] ];

        var bgcolor = $('#double-chart-2').parent().css('background-color');
        var plot = $.plot("#double-chart-2", [{
                data: data,
                label: "Sum of Visits",
                color: '#23709E',
                animator: {
                    steps: 60,
                    duration: 1000,
                    start: 0
                },
                shadowSize: 0,
                points: {
                    show: true,
                    fill: true,
                    lineWidth: 0,
                    fillColor: "#FFFFFF",
                    radius: 8,

                },
            },
            {
                data: data,
                label: "Sum of Visits",
                color: '#FFFFFF',
                animator: {
                    steps: 60,
                    duration: 1000,
                    start: 0
                },
                shadowSize: 0,
                points: {
                    show: true,
                    fill: true,
                    lineWidth: 0,
                    fillColor: "#23709E",
                    radius: 4,

                },
                grid: {
                    hoverable: false,
                    clickable: false,
                },
                lines: false,
                legend: {
                    show: false
                }
            },


            {
                data: data_2,
                label: "Sum of Non Paid Visits",
                lines: {
                    fill: true,
                    lineWidth: 0
                },
                points: {
                    show: false,
                    fill: false,
                    lineWidth: 3,
                    fillColor: "#23709E",
                    radius: 6,

                },
                color: "#23709E"
            }
        ], {
            data: data,
            shadowSize: 0,
            series: {
                lines: {
                    show: true,
                    fill: false,
                },
                points: {
                    show: true,
                    fill: true,
                    lineWidth: 3,
                    fillColor: "#23709E",
                    radius: 6,

                },
            },

            grid: {
                backgroundColor: {
                    colors: [bgcolor, bgcolor]
                },
                hoverable: true,
                clickable: true,
                borderWidth: false,
                borderColor: "#f0f0f0",
                axisMargin: 10,
                labelMargin: 15,
                autoHighlight: true,
                margin: 0,
                mouseActiveRadius: 10
            },
            xaxis: {
                autoscaleMargin: "1",
                tickDecimals: null,
                min: 1,
                max: 7,
                tickLength: 0,
                show: true,
            },
            yaxis: {
                show: true,
                min: 0,
                max: 1000,
                reserveSpace: true,
                color: "#EAEAEA",

            },
            legend: {
                show: false,
            },
            //			highlightColor: "#37b7f3"		
        });


        $("#double-chart-2").UseTooltip();




        /* PIE CHART */

        var pie_placeholder = $("#pie-chart");

        var pie_data = [];

        pie_data[0] = {
            label: "IE",
            data: 10
        }
        pie_data[1] = {
            label: "Safari",
            data: 8
        }
        pie_data[2] = {
            label: "Opera",
            data: 8
        }
        pie_data[3] = {
            label: "Chrome",
            data: 13
        }
        pie_data[4] = {
            label: "Firefox",
            data: 17
        }
        pie_data[5] = {
            label: "Other",
            data: 3
        }
        var plot_1 = $.plot(pie_placeholder, pie_data, {
            series: {
                pie: {
                    show: true,
                    label: {
                        show: true,
                        radius: .5,
                        innerRadius: 0,
                        formatter: labelFormatter,
                        background: {
                            opacity: 0
                        }
                    },

                }
            },
            grid: {
                hoverable: true,
                clickable: true
            },
            colors: ["#FCB660", "#ce91db", "#56A2CF", "#52D793", "#FC8660", "#CCCCCC"]
        });

        pie_placeholder.bind("plothover", function(event, pos, obj) {
            if (!obj) {
                return;
            }
            var percent = parseFloat(obj.series.percent).toFixed(2);
            $("#hover").html("<span style='font-weight:bold; color:" + obj.series.color + "'>" + obj.series.label + " (" + percent + "%)</span>");
        });

        pie_placeholder.bind("plotclick", function(event, pos, obj) {
            if (!obj) {
                return;
            }
            percent = parseFloat(obj.series.percent).toFixed(2);
            alert("" + obj.series.label + ": " + percent + "%");
        });

        function labelFormatter(label, series) {
            return "<div style='font-size:8pt; text-align:center; padding:2px; color:white;'>" + label + "<br/>" + Math.round(series.percent) + "%</div>";
        }

        /* DONUT CHART */
        var data_donut = [],
            series = 3;
        var data_donut = [{
                label: "35% New Visitor",
                data: 35
            },
            {
                label: "65% Returning Visitor",
                data: 65
            }
        ];
        var revenue_donut_chart = $("#donut-chart");

        $("#donut-chart").bind("plotclick", function(event, pos, item) {
            if (item) {
                $("#clickdata").text(" - click point " + item.dataIndex + " in " + item.series.label);
                plot.highlight(item.series, item.datapoint);
            }
        });
        var plot_2 = $.plot(revenue_donut_chart, data_donut, {
            series: {
                pie: {
                    radius: 0.7,
                    innerRadius: 0.4,
                    show: true
                }
            },
            grid: {
                hoverable: true,
                clickable: true,
            },
            colors: ["#1FAE66", "#F85D2C "]
        });

    });
</script>
@endsection