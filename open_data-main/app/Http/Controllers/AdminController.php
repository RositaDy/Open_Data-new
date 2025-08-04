<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

use Request;
use DB;

class AdminController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    public $role_id;
    public function __construct()
    {
        // $this->current_menu = DB::select("SELECT m.* FROM bo_menus m LEFT JOIN bo_menu_roles mr on m.id = mr.id_menu WHERE id_role = 1 AND url_menu = 'dashboard-opd' LIMIT 1;");
        $this->current_menu     =   DB::table('bo_menus')
                                    ->select('bo_menus.*')
                                    ->join('bo_menu_roles', 'bo_menus.id', '=', 'bo_menu_roles.menu_id')
                                    ->join('roles', 'roles.id', '=', 'bo_menu_roles.role_id')
                                    ->where('roles.alias', Request::segment(1))
                                    ->where('url_menu', Request::segment(2))
                                    ->first();
    }
}
