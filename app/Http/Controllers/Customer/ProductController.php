<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show product listings with search + pagination
    public function index(Request $request)
    {
        $query = Product::query();

        // Search by name or category
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('category', 'LIKE', '%' . $request->search . '%');
        }

        // Paginate results (10 per page)
        $products = $query->paginate(10);

        return view('auth.customer.products.index', compact('products'));
    }
}
