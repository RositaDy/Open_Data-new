<?php

namespace App\Http\Controllers\ProdusenData;

use App\Http\Controllers\ProdusenDataController;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Roles;
use App\Models\User;
use DB;

class DashboardController extends ProdusenDataController
{
    public function index()
    {
        $this_page  = 'Dashboard';
        $this_menu  = $this->current_menu;
        $list_menus = $this->list_menu;

        return view('produsen-data.dashboard', compact(
            'this_menu',
            'list_menus'
        ));
    }
}
