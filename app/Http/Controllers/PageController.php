<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Settings\HomeSettings;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $page, HomeSettings $home): View
    {
        $model = Page::query()->published()->where('slug', $page)->with('media')->firstOrFail();

        return view('pages.show', [
            'page' => $model,
            'home' => $home,
        ]);
    }
}
