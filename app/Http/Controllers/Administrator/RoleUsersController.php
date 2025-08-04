<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Roles;
use DB;

class RoleUsersController extends AdminController
{
    public function index(Request $request)
    {
        $this_page = 'Role User';
        $this_menu = $this->current_menu;

        if ($request->ajax()) {
            $param  = '';

            $data   =   DB::select("SELECT 
                        ru.id, ru.role_name, ru.alias, count(u.id) as jumlah 
                        FROM roles ru 
                        LEFT JOIN users u on u.role_id = ru.id 
                        GROUP BY ru.id, ru.role_name, ru.alias 
                        ORDER BY role_name;");

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $actionBtn = '<a href="'.URL::current().'/edit/'.$row->id.'" class="edit btn btn-success btn-xs"><i class="fa fa-pencil"></i></a>';
                    // $actionBtn .= '<a href="/" class="edit btn btn-primary btn-xs" target="_blank" style="margin-left: 5px;"><i class="fa fa-eye"></i></a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('administrator.role-users.index', compact(
            'this_menu',
            'this_page'
        ));
    }
}
