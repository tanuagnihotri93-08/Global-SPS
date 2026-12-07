<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::published()->latest()->paginate(12)->withQueryString();

        return view('pages.products', compact('products'));
    }
}
