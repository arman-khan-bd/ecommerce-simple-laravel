<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\HeroSlide;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroSlides = HeroSlide::where('is_active', true)->orderBy('order', 'asc')->get();
        $categories = Category::withCount('products')->get();
        $popularProducts = Product::with('category')
            ->where('is_popular', true)
            ->take(8)
            ->get();

        // Recent products with pagination (6 items per page as requested)
        $recentProducts = Product::with('category')
            ->latest()
            ->paginate(6);

        $faqs = Faq::orderBy('order', 'asc')->get();

        return view('home', compact(
            'heroSlides',
            'categories',
            'popularProducts',
            'recentProducts',
            'faqs'
        ));
    }
}
