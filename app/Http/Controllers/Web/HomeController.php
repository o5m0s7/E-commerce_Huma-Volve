<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Meal;
use App\Models\Offer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Meal::with('category')->available()->featured()->latest()->take(8)->get();

        $newProducts = Meal::with('category')->available()->latest()->take(8)->get();

        $hotProducts = Meal::with('category')->available()->hot()->latest()->take(4)->get();

        $categories = Category::active()->withCount('meals')->ordered()->take(6)->get();

        $activeOffers = Offer::where('is_active', true)->where('start_date', '<=', now())
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            })->latest()->take(3)->get();

        return view('home', compact(
            'featuredProducts',
            'newProducts',
            'hotProducts',
            'categories',
            'activeOffers'
        ));
    }
}
