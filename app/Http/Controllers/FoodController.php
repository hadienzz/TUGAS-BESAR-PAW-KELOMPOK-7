<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $category = trim((string) $request->string('category'));

        $query = Food::query();

        if ($search !== '') {
            $escaped = addcslashes($search, '%_\\');

            $query->where(function ($builder) use ($escaped) {
                $builder->where('name', 'like', "%{$escaped}%")
                    ->orWhere('description', 'like', "%{$escaped}%")
                    ->orWhere('category', 'like', "%{$escaped}%");
            });
        }

        if ($category !== '' && in_array($category, Food::CATEGORIES, true)) {
            $query->where('category', $category);
        }

        $foods = $query
            ->orderByDesc('is_available')
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('foods.index', [
            'food' => new Food(['is_available' => true]),
            'foods' => $foods,
            'search' => $search,
            'selectedCategory' => $category,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Food::create($this->validateFood($request, new Food));

        return to_route('foods.index')->with('success', 'Menu ditambahkan ke katalog.');
    }

    public function edit(Food $food): View
    {
        return view('foods.edit', compact('food'));
    }

    public function update(Request $request, Food $food): RedirectResponse
    {
        $food->update($this->validateFood($request, $food));

        return to_route('foods.index')->with('success', 'Menu diperbarui.');
    }

    public function destroy(Food $food): RedirectResponse
    {
        $food->delete();

        return to_route('foods.index')->with('success', 'Menu dihapus.');
    }

    private function validateFood(Request $request, Food $food): array
    {
        $name = Rule::unique('foods', 'name');

        if ($food->exists) {
            $name->ignore($food);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:120', $name],
            'category' => ['required', Rule::in(Food::CATEGORIES)],
            'price' => ['required', 'integer', 'between:1,10000000'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_available' => ['required', 'boolean'],
        ]);
    }
}