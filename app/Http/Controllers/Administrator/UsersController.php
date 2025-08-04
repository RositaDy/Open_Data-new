<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Roles;
use App\Models\CkanOrganization;
use App\Models\User;
use DB;

class UsersController extends AdminController
{
    public function index(Request $request)
    {
        $this_page = 'User';
        $this_menu = $this->current_menu;

        if ($request->ajax()) {
            $param  = '';

            $data   =   DB::select("SELECT u.*, r.role_name as role FROM users u LEFT JOIN roles r on r.id = u.role_id;");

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

        return view('administrator.users.index', compact(
            'this_menu',
            'this_page'
        ));
    }

    public function add()
    {
        $this_page = 'Tambah User';
        $this_menu = $this->current_menu;

        $roles = Roles::orderBy('role_name')->get();
        $ckan_opds = CkanOrganization::orderBy('ckan_organization_name')->get();

        $ckan_users     =   DB::connection('pgsql2')
                            ->table("user")
                            ->select('id', 'name','fullname')
                            ->where('state', '=' , 'active')
                            ->get();

        return view('administrator.users.add', compact(
            'this_menu',
            'this_page',
            'roles',
            'ckan_opds',
            'ckan_users'
        ));
    }

    public function create(Request $request)
    {
        $data = User::create([
            'nama'      => $request->nama,
            'alamat'    => $request->alamat,
            'email'     => $request->email,
            'username'  => $request->username,
            'role_id'   => $request->role_id,
            'notelp'    => $request->notelp,
            'ckan_organization_id'    => $request->ckan_organization_id,
            'password'  => bcrypt($request->password)
        ]);
    
        return view('login.registrationsuccess', [
            "title" => "Registrasi Berhasil"
        ]);
    }
}
