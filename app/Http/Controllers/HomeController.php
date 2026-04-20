<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Support\LandingPageContent;

class HomeController extends Controller
{
    public function __invoke()
    {
        $setting = LandingPageSetting::query()
            ->where('page_key', 'home')
            ->first();

        $page = LandingPageContent::fromSetting($setting);

        return view('welcome', compact('page'));
    }
}
