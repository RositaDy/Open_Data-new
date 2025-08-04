@extends('produsen-data.layouts.app')

@section('datatables-css')
<link href="{{ asset('bo/plugins/dataTables/css/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/dataTables/css/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css">    
@endsection

@section('page-filter')
<div class="vd_panel-menu  hidden-xs">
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
@endsection

@section('content')

<div class="panel widget light-widget">
    <div class="panel-body">
        <div class="content-list">
            <ul  class="list-wrapper wrap-25">
                @forelse($datasets as $dataset)
                
                <li>
                    <div class="menu-text ayr-list-dataset">
                        @if ($dataset->private)
                            <h3>
                                <strong>
                                    <button class="btn btn-sm vd_btn ayr_private-label" type="button"><span class="append-icon"><i class="fa fa-lock"></i></span> PRIVATE</button>
                                    <a href="{{ url()->current().'/detail/'.$dataset->name }}" class="ayr-dataset-link">{{ $dataset->title }}</a>
                                </strong>
                            </h3>
                        @else
                            <h3>
                                <strong>
                                    <a href="{{ url()->current().'/detail/'.$dataset->name }}" class="ayr-dataset-link">{{ $dataset->title }}</a>
                                </strong>
                            </h3>
                        @endif

                        @php
                        if(strlen($dataset->notes) > 175)
                        {
                            echo "<h5>".substr($dataset->notes, 0, 173)."...</h5>";
                        }
                        else
                        {
                            echo "<h5>".$dataset->notes."</h5>";
                        }
                        @endphp

                        <div class="menu-info">

                        @if (round($dataset->difference) <= 60)
                            <span class="menu-date">{{ round($dataset->difference) }} detik yang lalu</span>
                        @elseif (round($dataset->difference) <= 3600)
                            <span class="menu-date">{{ round($dataset->difference/60) }} menit yang lalu</span>
                        @elseif (round($dataset->difference) <= 86400)
                            <span class="menu-date">{{ round($dataset->difference/3600) }} jam yang lalu</span>
                        @else
                            <span class="menu-date">{{ round($dataset->difference/86400) }} hari yang lalu</span>
                        @endif

                            <span class="menu-action">
                                <span class="menu-action-icon" data-original-title="Mark as Unread" data-toggle="tooltip" data-placement="bottom"> <i class="fa fa-eye"></i> </span>
                            </span>
                        </div>
                    </div>
                </li>
                @empty

                @endforelse
            </ul>
        </div>

        <div class="d-flex">
            {{ $datasets->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection

@section('datatables-js')
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/dataTables.bootstrap.js') }}"></script>
@endsection