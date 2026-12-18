<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Shared CRUD controller for blog categories and tags. */
abstract class BlogTaxonomyController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    abstract protected function table(): string;

    abstract protected function kind(): string;

    abstract protected function singular(): string;

    abstract protected function plural(): string;

    abstract protected function routePrefix(): string;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $items = $this->model()::query()
            ->withCount('posts')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return view('blogs.taxonomies.index', [
            'user' => $request->user(),
            'items' => $items,
            'search' => $search,
            'kind' => $this->kind(),
            'singular' => $this->singular(),
            'plural' => $this->plural(),
            'routePrefix' => $this->routePrefix(),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:'.$this->table().',name'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['name']);
        $item = $this->model()::query()->create($data)->loadCount('posts');

        if ($request->expectsJson()) {
            return response()->json(['data' => $item], 201);
        }

        return redirect()
            ->route("{$this->routePrefix()}.index")
            ->with('status', "{$this->singular()} created successfully.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->model()::query()->findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique($this->table(), 'name')->ignore($item->getKey())],
        ]);

        $data['slug'] = $this->uniqueSlug($data['name'], $item);
        $item->update($data);

        return redirect()
            ->route("{$this->routePrefix()}.index")
            ->with('status', "{$this->singular()} updated successfully.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = $this->model()::query()->findOrFail($id);
        $item->posts()->detach();
        $item->delete();

        return redirect()
            ->route("{$this->routePrefix()}.index")
            ->with('status', "{$this->singular()} deleted.");
    }

    private function uniqueSlug(string $name, ?Model $item = null): string
    {
        $base = Str::limit(Str::slug($name) ?: 'item', 130, '');
        $slug = $base;

        for (
            $i = 2;
            $this->model()::query()
                ->where('slug', $slug)
                ->when($item, fn ($q) => $q->whereKeyNot($item->getKey()))
                ->exists();
            $i++
        ) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
