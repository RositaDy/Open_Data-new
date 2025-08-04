
                            <ul>
                                <li>
                                    <a href="{{ url('admin/dashboard') }}">
                                        <span class="menu-icon"><i class="fa fa-dashboard"></i></span> 
                                        <span class="menu-text">Dashboard</span>  
                                        <span class="menu-badge"><span class="badge vd_bg-yellow"><i class="fa fa-star"></i></span></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" data-action="click-trigger">
                                        <span class="menu-icon">
                                            <i class="append-icon glyphicon glyphicon-stats"></i>
                                        </span>
                                        <span class="menu-text">IKO Statistik Sektoral</span>
                                        <span class="menu-badge">
                                            <span class="badge vd_bg-black-30">
                                                <i class="fa fa-angle-down"></i>
                                            </span>
                                        </span>
                                    </a>
                                    <div class="child-menu" data-action="click-target">
                                        <ul>
                                            <li>
                                                <a href="{{ url('admin/dashboard-opd') }}">
                                                    <span class="menu-text">Dashboard OPD</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('admin/data-iko-statistik-sektoral') }}">
                                                    <span class="menu-text">Data IKO</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('admin/rencana-terbit-iko') }}">
                                                    <span class="menu-text">Rencana Terbit</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" data-action="click-trigger">
                                        <span class="menu-icon">
                                            <i class="append-icon glyphicon glyphicon-stats"></i>
                                        </span>
                                        <span class="menu-text">Management Users</span>
                                        <span class="menu-badge">
                                            <span class="badge vd_bg-black-30">
                                                <i class="fa fa-angle-down"></i>
                                            </span>
                                        </span>
                                    </a>
                                    <div class="child-menu" data-action="click-target">
                                        <ul>
                                            <li>
                                                <a href="{{ url('admin/role-users') }}">
                                                    <span class="menu-text">Role Users</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('admin/users') }}">
                                                    <span class="menu-text">Users</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                            <!-- Head menu search form ends -->