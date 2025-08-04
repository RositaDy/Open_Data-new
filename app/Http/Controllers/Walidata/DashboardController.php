<?php

namespace App\Http\Controllers\Walidata;

use App\Http\Controllers\WalidataController;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Roles;
use App\Models\User;
use DB;

class DashboardController extends WalidataController
{
    public function index(Request $request)
    {
        $this_page = 'User';
        $this_menu = $this->current_menu;

        return view('walidata.verifikasi-data.index', compact(
            'this_page',
        ));
    }
}