<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::when($request->nama, fn($q) =>
                $q->where('nama','like',"%{$request->nama}%"))
            ->when($request->kode, fn($q) =>
                $q->where('kode','like',"%{$request->kode}%"))
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        Category::create($request->validate([
            'nama' => 'required',
            'kode' => 'required|unique:categories'
        ]));

        return redirect()->route('categories.index');
    }

    public function show(Category $category)
    {
        $category->load('masterItems');

        return view('categories.show', compact('category'));
    }
    public function exportPdf(Category $category)
{
    $category->load('masterItems');

    $pdf = Pdf::loadView('categories.pdf', compact('category'));

    return $pdf->download('kategori-'.$category->kode.'.pdf');
}
}

