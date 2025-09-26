<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Api\EdfpayService;
use App\Services\Api\NafathService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebHookController extends Controller
{
    public function __construct( protected EdfpayService $edfpay)
    {
        //
    }

    public function edfpay(Request $request)
    {
        $this->edfpay->webhook($request);
    }
}
