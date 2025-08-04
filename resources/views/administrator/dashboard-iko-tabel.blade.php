@extends('administrator.layouts.app')

@section('content')

                                <div class="row">
                                    <table class="table table-striped table-hover table-bordered">
                                        <thead class="vd_bg-green vd_white">
                                            <tr>
                                                <th width="5%">No</th>
                                                <th width="50%">Nama OPD</th>
                                                <th width="7%">Total IKO</th>
                                                <th width="8%">IKO Bulanan</th>
                                                <th width="7%">IKO Triwulan</th>
                                                <th width="8%">IKO Tahunan</th>
                                                <th width="7%">Tekumpul</th>
                                                <th width="8%">Persentase</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $i = 1;
                                            @endphp
                                            
                                            @foreach ($opds as $opd)

                                            <tr>
                                                <td>{{ $i }}</td>
                                                <td>{{ $opd->nama_opd }}</td>
                                                <td class="center">{{ $opd->total }}</td>
                                                <td class="center">{{ $opd->iko_bulanan ? $opd->iko_bulanan : 0 }}</td>
                                                <td class="center">{{ $opd->iko_triwulan ? $opd->iko_triwulan : 0 }}</td>
                                                <td class="center">{{ $opd->iko_tahunan ? $opd->iko_tahunan : 0 }}</td>
                                                <td class="center">{{ $opd->iko_tahunan ? $opd->iko_tahunan : 0 }}</td>
                                                @php
                                                $total = $opd->iko_bulanan + $opd->iko_bulanan + $opd->iko_bulanan;
                                                $terkumpul = $total;
                                                $persen = round(($terkumpul/$total)*100, 2);

                                                $label_color = 'success';
                                                if($persen < 100 && $persen >= 50)
                                                {
                                                    $label_color = 'waning';
                                                }
                                                elseif($persen < 50)
                                                {
                                                    $label_color = 'danger';
                                                }
                                                @endphp
                                                <td class="center"><span class="label label-{{ $label_color }}">{{ $persen }} %</span></td>
                                            </tr>
                                            
                                            @php
                                                $i++;
                                            @endphp
                                            
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <!-- row -->

@endsection

@section('custom-js')
<script type="text/javascript">
    $(window).load(function() {
        "use strict";
    });
</script>
@endsection