<?php

namespace App\Http\Controllers;

use App\Models\ProductService;
use Illuminate\View\View;

class ProductServiceController extends Controller
{
    public function index(): View
    {
        $productServices = ProductService::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('product-services.index', compact('productServices'));
    }

    public function show(string $slug): View
    {
        $productService = ProductService::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('product-services.show', compact('productService'));
    }
}
