<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use App\Models\TeamMember;
use App\Settings\HomeSettings;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(HomeSettings $home): View
    {
        return view('home', [
            'home' => $home,
            'slides' => Slide::query()->active()->with(['page', 'media'])->get(),
            'team' => TeamMember::query()->active()->with('media')->get(),
        ]);
    }
}
