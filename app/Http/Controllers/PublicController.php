<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategory = $request->query('category');
        $search = $request->query('q');

        $menus = Menu::with('category')
            ->where('is_available', true)
            ->when($selectedCategory, function ($query, $slug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->when($search, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('is_signature')
            ->orderBy('name')
            ->get();

        $signatureMenus = Menu::with('category')
            ->where('is_available', true)
            ->where('is_signature', true)
            ->orderBy('name')
            ->get();

        return view('public.home', compact(
            'categories',
            'menus',
            'signatureMenus',
            'selectedCategory',
            'search'
        ));
    }
}
