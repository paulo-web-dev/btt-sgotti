<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('posts.index', [
            'posts' => $this->visiblePosts()->paginate(9),
            'categories' => $this->categories(),
            'currentCategory' => null,
        ]);
    }

    public function category(string $category): View
    {
        $model = Category::query()->where('slug', $category)->firstOrFail();

        return view('posts.index', [
            'posts' => $this->visiblePosts()->whereBelongsTo($model)->paginate(9),
            'categories' => $this->categories(),
            'currentCategory' => $model,
        ]);
    }

    public function show(string $post): View
    {
        $model = Post::query()->visible()->where('slug', $post)->with(['category', 'author', 'media'])->firstOrFail();

        $related = $this->visiblePosts()
            ->whereKeyNot($model->getKey())
            ->when($model->category_id, fn ($query) => $query->where('category_id', $model->category_id))
            ->limit(3)
            ->get();

        return view('posts.show', [
            'post' => $model,
            'related' => $related,
        ]);
    }

    /**
     * @return Builder<Post>
     */
    private function visiblePosts()
    {
        return Post::query()->visible()->with(['category', 'media'])->latest('published_at');
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories()
    {
        return Category::query()
            ->whereHas('posts', fn ($query) => $query->visible())
            ->orderBy('name')
            ->get();
    }
}
