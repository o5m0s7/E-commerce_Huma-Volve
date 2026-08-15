<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Meal;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Meal::with('category')->available();

        // Search
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name' => $query->orderBy('title', 'asc'),
            'rating' => $query->orderBy('rating', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12);
        $categories = Category::active()->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Meal $meal)
    {
        $meal->load(['category', 'reviews' => fn ($q) => $q->approved()->with('user')->latest()]);
        
        $relatedProducts = Meal::where('category_id', $meal->category_id)
            ->where('id', '!=', $meal->id)
            ->available()
            ->take(4)
            ->get();

        return view('products.show', compact('meal', 'relatedProducts'));
    }

    public function byCategory(Category $category)
    {
        $products = $category->meals()->available()->latest()->paginate(12);
        
        return view('products.index', compact('products'))->with('category', $category);
    }
}
