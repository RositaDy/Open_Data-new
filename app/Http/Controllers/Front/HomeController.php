<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\DownloadLog;

class HomeController extends Controller
{
    public function index()
    {
        $organisasi = array();
        return view('front-end.index', compact(
            'organisasi'
        ));
    }
}
