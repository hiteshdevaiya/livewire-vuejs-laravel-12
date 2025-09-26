<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Banner;

class InitController extends Controller
{
    public function __construct()
    {
        //
    }

    public function __invoke($app_version = '', $type = '')
    {
        if (empty($app_version) || empty($type)) {
            return response()->json([
                'status' => false,
                'message' => __('messages.api.invalid_request'),
            ]);
        }

        $systemVersion = AppSetting::whereAppType($type)->firstOrFail();
        $currentVersion = (int) str_replace('.', '', $systemVersion->app_version);
        $userAppVersion = (int) str_replace('.', '', $app_version);
        $banners = Banner::commonPage()->active()->get()->map(function ($banner) {
            return [
                'title' => $banner->name,
                'dark_image' => $banner->dark_image,
                'light_image' => $banner->light_image,
                'link' => blank($banner->url) ? null : $banner->url,
            ];
        });

        // Shared response data
        $sharedData = [
            'google_map_key' => config('constant.google_map_key'),
            'banner' => $banners,
        ];

        // Handle maintenance mode
        if ($systemVersion->maintenance_mode) {
            return response()->json([
                'data' => ['maintenance' => true],
                'status' => false,
                'message' => __('messages.api.init.maintenance_mode'),
            ]);
        }

        // Handle update scenarios
        if ($userAppVersion < $currentVersion) {
            if ($systemVersion->force_updates) {
                return response()->json([
                    'data' => ['force_update' => true],
                    'status' => false,
                    'message' => __('messages.api.init.force_update'),
                ]);
            }

            return response()->json([
                'data' => ['update' => true, ...$sharedData],
                'status' => true,
                'message' => __('messages.api.init.app_update'),
            ]);
        }

        // All good, return normal init data
        return response()->json([
            'data' => $sharedData,
            'status' => true,
            'message' => __('messages.api.init.init_success'),
        ]);
    }
}
