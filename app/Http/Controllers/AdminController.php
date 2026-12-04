<?php

namespace App\Http\Controllers;

use App\Models\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
{
    return view('admin.dashboard', [
        'totalProduk' => ProductService::count(),
        'totalArtikel' => Article::count(),
        'totalGaleri' => Gallery::count(),
        'totalProfil' => CompanyProfile::count(),
    ]);
}

    public function products()
    {
        $products = ProductService::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:80',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['name', 'category', 'short_description', 'description']);
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = true;
        $data['features'] = [];
        $data['source_url'] = '#';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        ProductService::create($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function editProduct($id)
    {
        $product = ProductService::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = ProductService::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:80',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['name', 'category', 'short_description', 'description']);
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diupdate');
    }

        public function deleteProduct($id)
    {
        $product = ProductService::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus');
    }

    public function exportPdf()
    {
        $products = ProductService::all();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.products.pdf', compact('products'));

        return $pdf->download('laporan-produk.pdf');
    }

    public function articles()
{
    $articles = Article::latest()->get();
    return view('admin.articles.index', compact('articles'));
}
    public function editArticle($id)
{
    $article = Article::findOrFail($id);
    return view('admin.articles.edit', compact('article'));
}

public function updateArticle(Request $request, $id)
{
    $article = Article::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required',
        'image' => 'nullable|image|max:2048',
    ]);

    $data = $request->only(['title', 'content']);
    $data['slug'] = Str::slug($request->title);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('articles', 'public');
    }

    $article->update($data);
    return redirect()->route('admin.articles')->with('success', 'Artikel berhasil diupdate');
}

public function deleteArticle($id)
{
    $article = Article::findOrFail($id);
    $article->delete();
    return redirect()->route('admin.articles')->with('success', 'Artikel berhasil dihapus');
}
public function createArticle()
{
    return view('admin.articles.create');
}

public function storeArticle(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required',
        'image' => 'nullable|image|max:2048',
    ]);

    $data = $request->only(['title', 'content']);
    $data['slug'] = Str::slug($request->title);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('articles', 'public');
    }

    Article::create($data);
    return redirect()->route('admin.articles')->with('success', 'Artikel berhasil ditambah');
}
    public function galleries()
{
    $galleries = Gallery::latest()->get();
    return view('admin.galleries.index', compact('galleries'));
}

public function storeGallery(Request $request)
{
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'required|image|max:2048',
    ]);

    $data['image'] = $request->file('image')->store('galleries', 'public');

    Gallery::create($data);

    return back()->with('success', 'Gambar berhasil diupload');
}

public function editGallery($id)
{
    $gallery = Gallery::findOrFail($id);

    return view('admin.galleries.edit', compact('gallery'));
}

public function updateGallery(Request $request, $id)
{
    $gallery = Gallery::findOrFail($id);
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $oldImage = $gallery->image;
        $data['image'] = $request->file('image')->store('galleries', 'public');
        $gallery->update($data);
        Storage::disk('public')->delete($oldImage);
    } else {
        $gallery->update($data);
    }

    return redirect()->route('admin.galleries')->with('success', 'Galeri berhasil diupdate');
}

public function deleteGallery($id)
{
    $gallery = Gallery::findOrFail($id);
    Storage::disk('public')->delete($gallery->image);
    $gallery->delete();
    return back()->with('success', 'Gambar berhasil dihapus');
}
}