<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

use Request;
use DB;

class WalidataController extends Controller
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
        
                                    //get main menu
                                    $main_menus     =   DB::table('bo_menus')
                                                        ->select('bo_menus.*')
                                                        ->join('bo_menu_roles', 'bo_menus.id', '=', 'bo_menu_roles.menu_id')
                                                        ->join('roles', 'roles.id', '=', 'bo_menu_roles.role_id')
                                                        ->where('roles.alias', Request::segment(1))
                                                        ->whereNull('bo_menus.parent_id')
                                                        ->get();
                            
                                    $str_menu = '';
                            
                                    foreach ($main_menus as $main_menu)
                                    {
                                        if ($main_menu->url_menu == '#')
                                        {
                                            //get child menu
                                            $child_menus    =   DB::table('bo_menus')
                                                                ->select('bo_menus.*')
                                                                ->join('bo_menu_roles', 'bo_menus.id', '=', 'bo_menu_roles.menu_id')
                                                                ->join('roles', 'roles.id', '=', 'bo_menu_roles.role_id')
                                                                ->where('roles.alias', Request::segment(1))
                                                                ->where('bo_menus.parent_id', $main_menu->id)
                                                                ->get();
                                                                
                                            $str_menu .= '<li>';
                                            $str_menu .= '<a href="javascript:void(0);" data-action="click-trigger">';
                                            $str_menu .= '<span class="menu-icon">';
                                            $str_menu .= '<i class="append-icon fa '.$main_menu->icon_menu.'"></i>';
                                            $str_menu .= '</span>';
                                            $str_menu .= '<span class="menu-text">'.$main_menu->nama_menu.'</span>';
                                            $str_menu .= '</a>';
                                            
                                            $str_menu .= '<div class="child-menu" data-action="click-target">';
                                            $str_menu .= '<ul>';
                                            
                                            foreach ($child_menus as $child_menu) {
                                                $str_menu .= '<li>';
                                                $str_menu .= '  <a href="'.url('/'.Request::segment(1).'/'.$main_menu->url_menu).'">';
                                                $str_menu .= '      <span class="menu-text">'.$child_menu->nama_menu.'</span>';
                                                $str_menu .= '  </a>';
                                                $str_menu .= '</li>';
                                            }
                                            
                                            $str_menu .= '</ul>';
                                            $str_menu .= '</div>';
                            
                                            $str_menu .= '</li>';
                            
                                        }
                                        else
                                        {
                                            $str_menu .= '<li>';
                                            $str_menu .= '  <a href="'.url('/'.Request::segment(1).'/'.$main_menu->url_menu).'">';
                                            $str_menu .= '      <span class="menu-icon"><i class="fa '.$main_menu->icon_menu.'"></i></span>';
                                            $str_menu .= '      <span class="menu-text">'.$main_menu->nama_menu.'</span>';
                                            $str_menu .= '  </a>';
                                            $str_menu .= '</li>';
                                        }
                                    }
                            
                                    $this->list_menu = $str_menu;
    }
}
