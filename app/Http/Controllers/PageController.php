<?php

namespace App\Http\Controllers;

use App\Models\ProductService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $productServices = ProductService::query()
            ->where('is_active', true)
            ->whereIn('slug', ['tahapan', 'mybca', 'deposito-berjangka'])
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('pages.home', compact('productServices'));
    }

    public function profile(): View
    {
        return view('pages.profile');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
