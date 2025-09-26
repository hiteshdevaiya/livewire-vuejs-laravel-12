<?php

namespace App\Http\Controllers\Api\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Home\HomeResource;
use App\Repositories\HomePageRepository;
use App\Repositories\CmsSupportFeeRepository;

class HomeController extends Controller
{

    public function __construct(protected HomePageRepository $respository, protected CmsSupportFeeRepository $cmsSupportFeeRepository) {}

    /**
     *  returns the current home details
     */
    public function home()
    {
        $data = $this->respository->getQuery()->orderBy('order')->get();

        return HomeResource::collection($data)->additional([
            'status' => true,
            'message' => __('messages.api.home.list')
        ]);
    }
}
