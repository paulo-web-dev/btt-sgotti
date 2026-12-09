<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class SeoController extends Controller
{
    public function sitemap(Request $request): SymfonyResponse
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(route('home'))->setPriority(1.0))
            ->add(Url::create(route('team')))
            ->add(Url::create(route('contact')))
            ->add(Url::create(route('posts.index')));

        Page::query()->published()->orderBy('sort')->get()->each(
            fn (Page $page) => $sitemap->add(Url::create($page->url())->setLastModificationDate($page->updated_at ?? now()))
        );

        Category::query()->whereHas('posts', fn ($query) => $query->visible())->get()->each(
            fn (Category $category) => $sitemap->add(Url::create(route('posts.category', $category)))
        );

        Post::query()->visible()->latest('published_at')->get()->each(
            fn (Post $post) => $sitemap->add(Url::create(route('posts.show', $post))->setLastModificationDate($post->updated_at ?? now()))
        );

        return $sitemap->toResponse($request);
    }

    public function robots(): Response
    {
        $lines = config('site.noindex')
            ? ['User-agent: *', 'Disallow: /']
            : ['User-agent: *', 'Disallow: /painel', 'Disallow: /livewire', '', 'Sitemap: '.route('sitemap')];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
