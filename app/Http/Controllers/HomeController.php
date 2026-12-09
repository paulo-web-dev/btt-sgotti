<?php

namespace App\Http\Controllers;

use App\Models\Page;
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
            // A foto do "Quem somos" é a foto do topo da página O Escritório (editável lá no painel).
            'escritorio' => Page::query()->published()->with('media')->firstWhere('slug', 'o-escritorio'),
        ]);
    }
}
