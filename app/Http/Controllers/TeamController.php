<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use App\Settings\HomeSettings;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function __invoke(HomeSettings $home): View
    {
        return view('team', [
            'title' => $home->equipe_titulo,
            'team' => TeamMember::query()->active()->with('media')->get(),
        ]);
    }
}
