<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with('category')->recent();

        // Filter by year
        if ($request->has('year') && $request->year) {
            $query->byYear($request->year);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        $galleries = $query->paginate(12);

        // Get available years for filter
        $years = Gallery::distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        // Get categories for filter
        $categories = GalleryCategory::withCount('galleries')
            ->orderBy('name')
            ->get();

        return view('gallery.index', compact('galleries', 'years', 'categories'));
    }
}