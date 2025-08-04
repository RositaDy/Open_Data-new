<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Visitors;

class VisitorCounterController extends Controller
{
    public function getSumVisitors() {
        $online_visitors    =   Visitors::where('is_online', 1)
                                ->whereNotNull('ip_address')
                                ->whereRaw("DATE(created_at) = '".date('Y-m-d')."'")
                                ->count();

        $today_visitors     =   Visitors::whereNotNull('ip_address')
                                ->whereRaw("DATE(created_at) = '".date('Y-m-d')."'")
                                ->count();

        $yesterday_visitors     =   Visitors::whereNotNull('ip_address')
                                ->whereRaw("DATE(created_at) = '".date('Y-m-d', strtotime("yesterday"))."'")
                                ->count();

        $all_visitors       =   Visitors::whereNotNull('ip_address')
                                ->count();
        $results = array(
            'online_visitors' => $online_visitors,
            'today_visitors' => $today_visitors,
            'yesterday_visitors' => $yesterday_visitors,
            'all_visitors' => $all_visitors
        );
        return $results;
    }

    public function addNewVisitor(Request $request)
    {
        $client_ip      = $request->current_client_ip;
        // $client_token   = $request->client_token;
        $visit_at       = date('Y-m-d H:i:s');
        
        /* insert or update user session */

        $user_exist     =   Visitors::where('ip_address', $client_ip)
                            ->whereRaw('DATE(created_at) = ?', [date('Y-m-d')])
                            ->first();
        $max_id = Visitors::max('id');

        $msg    = 'User is Exist';

        if(empty($user_exist))
        {
            // return $user_exist;
            $visitor = new Visitors();
            $visitor->id = $max_id+1;
            $visitor->ip_address = $client_ip;
            $visitor->latlong = $request->visitor_latlong;
            $visitor->city = $request->visitor_city;
            $visitor->region = $request->visitor_region;
            $visitor->country = $request->visitor_country;
            $visitor->is_online = 1;
            $visitor->heartbeat = date('Y-m-d H:i:s');
            $visitor->save();

            $msg = 'Success add new user';
        }

        return $msg;

        /* end insert or update visitor session */
    }

    public function addVisitorAct()
    {
        
    }

    public function heartbeatVisitor(Request $request)
    {
        $client_ip      = $request->current_client_ip;

        $user_exist     =   Visitors::where('ip_address', $client_ip)
                            ->whereRaw('DATE(created_at) = ?', [date('Y-m-d')])
                            ->first();

        $msg = 'User is Offline';

        if(!empty($user_exist))
        {
            // return $user_exist;
            $client_exist   =   Visitors::where('ip_address', $client_ip)->whereRaw('DATE(created_at) = ?', [date('Y-m-d')])
                                ->update(['heartbeat' => date('Y-m-d H:i:s'), 'is_online' => 1]);

            $msg = 'Success is Online';
        }

        return $msg;
    }
}
