<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class MyCrontabController extends Controller
{
    function testCrontab() {
        $time = date('Y-m-d H:i:s');

        $data_insert = array(
            'waktu' => $time
        );

        DB::connection('mysql')->table("test_cron")->insert($data_insert);
    }

    function getToken() {
        
        ini_set('max_execution_time', 12000);
        
        // URL
        $apiURL = 'https://surabayav2.sakti112.id/api/services/login';

        // POST Data
        $postInput = [
            'username' => 'api112',
            'password' => "surabaya112"
        ];
  
        // Headers
        $headers = [
            //...
        ];
  
        $response = Http::withHeaders($headers)->post($apiURL, $postInput);
  
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);

        return $responseBody['content']['access_token'];
    }

    function insertInsident()
    {
        ini_set('max_execution_time', 12000);

        // URL
        $apiURL = 'https://surabayav2.sakti112.id/api/v3/layer1/laporan-insiden';

        // POST Data
        $postInput = [
            'date' => $date
        ];
  
        // Headers
        $headers = [
            //...
        ];

        $token = $this->getToken();
  
        $response = Http::withHeaders($headers)->withToken($token)->post($apiURL, $postInput);
  
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);

        // dd($responseBody); // body response
        $flag_number = DB::connection('mysql')->table('cron_sakti_api_insidens')->max('flag_number');

        foreach ($responseBody as $row) {
            $data_insert 	= 	array(
                                    'ticket' => $row['ticket'],
                                    'category' => $row['category'],
                                    'category_id' => $row['category_id'],
                                    'status' => $row['status'],
                                    'status_name' => $row['status_name'],
                                    'call_type' => $row['call_type'],
                                    'call_type_name' => $row['call_type_name'],
                                    'caller_id' => $row['caller_id'],
                                    'phone' => $row['phone'],
                                    'phone_unmask' => $row['phone_unmask'],
                                    'caller' => $row['caller'],
                                    'created_by' => $row['created_by'],
                                    'description' => $row['description'],
                                    'flag_number' => (int) $flag_number + 1,
                                    'created_at' => $row['created_at'],
                                    'updated_at' => $row['updated_at']
                                );

            if (isset($row->channel_id)) {
                $data_insert['channel_id'] = $row['channel_id'];
            }

            if (isset($row->address)) {
                $data_insert['address'] = $row['address'];
            }

            if (isset($row->location)) {
                $data_insert['location'] = $row['location'];
            }

            if (isset($row->district_id)) {
                $data_insert['district_id'] = $row['district_id'];
            }

            if (isset($row->district)) {
                $data_insert['district'] = $row['district'];
            }

            if (isset($row->subdistrict_id)) {
                $data_insert['subdistrict_id'] = $row['subdistrict_id'];
            }

            if (isset($row->subdistrict)) {
                $data_insert['subdistrict'] = $row['subdistrict'];
            }

            DB::connection('mysql')->table("cron_sakti_api_insidens")->insert($data_insert);
        }
    }
}
