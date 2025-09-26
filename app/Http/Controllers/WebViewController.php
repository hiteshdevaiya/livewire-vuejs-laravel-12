<?php

namespace App\Http\Controllers;

use App\Models\AppMenuLink;
use Illuminate\Http\Request;

class WebViewController extends Controller
{
    /**
     * Provision a new web server.
     *
     * @return \Illuminate\Http\Response
     */
    public function __invoke($id, Request $request)
    {
        $language = $request->locale ?? config('app.locale');
        $appLink = AppMenuLink::findOrFail($id);

        return view('webview', compact('appLink', 'language'));
    }
}
