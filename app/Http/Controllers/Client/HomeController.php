<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Banner;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('status', 1)
            ->where('position', 'home')
            ->orderBy('sort_order', 'asc')
            ->get();

        $categories = Category::where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        $brands = Brand::where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        $newProducts = Product::select('id', 'proname', 'slug', 'price', 'discount_price', 'image', 'created_at')
            ->where('status', 1)
            ->latest()
            ->limit(20)
            ->get();

        $bestSellerIds = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(8)
            ->pluck('product_id')
            ->toArray();

        $bestSellerProducts = collect();

        if (!empty($bestSellerIds)) {
            $bestSellerProducts = Product::where('status', 1)
                ->whereIn('id', $bestSellerIds)
                ->get()
                ->sortBy(function ($item) use ($bestSellerIds) {
                    return array_search($item->id, $bestSellerIds);
                })
                ->values();
        }

        if ($bestSellerProducts->isEmpty()) {
            $bestSellerProducts = Product::where('status', 1)
                ->latest()
                ->limit(8)
                ->get();
        }

        $saleProducts = Product::select('id', 'proname', 'slug', 'price', 'discount_price', 'image')
            ->where('status', 1)
            ->whereNotNull('discount_price')
            ->whereColumn('discount_price', '<', 'price')
            ->orderByRaw('(price - discount_price) DESC')
            ->limit(8)
            ->get();

        $posts = Post::with('topic')
            ->where('status', 1)
            ->latest()
            ->limit(4)
            ->get();

        return view('client.home.index', compact(
            'banners',
            'categories',
            'brands',
            'newProducts',
            'bestSellerProducts',
            'saleProducts',
            'posts'
        ));
    }
}
