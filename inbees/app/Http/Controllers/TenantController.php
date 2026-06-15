<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Product;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = Tenant::with('products')->active();

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $tenants = $query->paginate(12);

        return view('tenants.index', compact('tenants'));
    }

    public function show($slug)
    {
        $tenant = Tenant::where('slug', $slug)
            ->with(['products' => function($query) {
                $query->active();
            }])
            ->firstOrFail();

        return view('tenants.show', compact('tenant'));
    }

    public function products()
    {
        $products = Product::with('tenant')
            ->active()
            ->latest()
            ->paginate(16);

        $categories = Product::active()
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('products.index', compact('products', 'categories'));
    }
}