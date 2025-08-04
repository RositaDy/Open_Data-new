@extends('administrator.layouts.app')

@section('content')

                                <div class="row">

                                    @foreach ($opds as $opd)
                                    
                                    <div class="col-md-3">
                                        <div class="panel widget">
                                            <div class="panel-heading vd_bg-green">
                                                <h3 class="panel-title">
                                                    <span class="menu-icon">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </span> {{ $opd->opd->alias }}
                                                </h3>
                                                <div class="vd_panel-menu">
                                                    <div data-original-title="Config" data-toggle="tooltip" data-placement="bottom" class="nav-medium-button menu entypo-icon smaller-font">
                                                        <i class="icon-cycle"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel-body">
                                                <div class="row mgbt-xs-0">
                                                    <div class="col-xs-8">
                                                        <h2 class="vd_green mgbt-xs-0"><i class="fa fa-usd"></i> 85.76</h2>
                                                        <br/>
                                                        <div class="vd_grey">Jumlah IKO: {{ $opd->jumlah }} </div>
                                                        <div class="vd_grey">Jumlah upload: {{ $opd->total_resource ? $opd->total_resource : 0 }} </div>
                                                    </div>
                                                    <div class="col-xs-4">
                                                        <div id="seo-sparkline-{{ $opd->opd_id }}" class="mgtp-15 mgr-10 text-right"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <!-- row -->

@endsection

@section('custom-js')
<script type="text/javascript">
    $(window).load(function() {
        "use strict";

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
    });
</script>
@endsection