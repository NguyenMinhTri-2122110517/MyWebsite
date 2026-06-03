<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Post;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim($request->keyword);
        $cateid = $request->cateid;
        $brandid = $request->brandid;
        $priceMin = $request->price_min;
        $priceMax = $request->price_max;
        $sort = $request->sort ?? 'newest';
        $genders = array_values(array_intersect((array) $request->input('gender', []), ['nam', 'nu', 'unisex']));
        $colors = array_values(array_intersect(
            (array) $request->input('color', []),
            ['trắng', 'đen', 'xám', 'be', 'xanh navy', 'xanh denim', 'nâu', 'hồng pastel', 'kem', 'xanh rêu']
        ));
        $conditions = array_values(array_intersect((array) $request->input('condition', []), ['new', 'sale']));

        $query = Product::with(['category', 'brand'])
            ->where('status', 1);

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('proname', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        if ($cateid) {
            $query->where('cateid', $cateid);
        }

        if ($brandid) {
            $query->where('brandid', $brandid);
        }

        if (!empty($genders)) {
            $query->where(function ($q) use ($genders) {
                if (in_array('nam', $genders, true)) {
                    $q->orWhere('proname', 'like', '%nam%');
                }
                if (in_array('nu', $genders, true)) {
                    $q->orWhere('proname', 'like', '%nữ%');
                }
                if (in_array('unisex', $genders, true)) {
                    $q->orWhere('proname', 'like', '%unisex%')
                        ->orWhere('proname', 'like', '%nam nữ%');
                }
            });
        }

        if (!empty($colors)) {
            $query->where(function ($q) use ($colors) {
                foreach ($colors as $color) {
                    $q->orWhere('proname', 'like', '%màu ' . $color . '%');
                }
            });
        }

        if ($priceMin !== null && $priceMin !== '') {
            $query->whereRaw('COALESCE(discount_price, price) >= ?', [$priceMin]);
        }

        if ($priceMax !== null && $priceMax !== '') {
            $query->whereRaw('COALESCE(discount_price, price) <= ?', [$priceMax]);
        }

        if (!empty($conditions)) {
            $hasNew = in_array('new', $conditions, true);
            $hasSale = in_array('sale', $conditions, true);

            $newestIds = Product::where('status', 1)
                ->latest()
                ->limit(40)
                ->pluck('id');

            if ($hasNew && !$hasSale) {
                // "Mới về" hiển thị nhóm mới nhất và không thuộc nhóm giảm giá.
                $query->whereIn('id', $newestIds)
                    ->where(function ($newQuery) {
                        $newQuery->whereNull('discount_price')
                            ->orWhereColumn('discount_price', '>=', 'price');
                    });
            } elseif (!$hasNew && $hasSale) {
                $query->whereNotNull('discount_price')
                    ->whereColumn('discount_price', '<', 'price');
            } else {
                // Nếu tick cả 2 thì lấy hợp của hai điều kiện.
                $query->where(function ($q) use ($newestIds) {
                    $q->orWhere(function ($newQuery) use ($newestIds) {
                        $newQuery->whereIn('id', $newestIds)
                            ->where(function ($innerNewQuery) {
                                $innerNewQuery->whereNull('discount_price')
                                    ->orWhereColumn('discount_price', '>=', 'price');
                            });
                    })->orWhere(function ($saleQuery) {
                        $saleQuery->whereNotNull('discount_price')
                            ->whereColumn('discount_price', '<', 'price');
                    });
                });
            }
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderByRaw('COALESCE(discount_price, price) ASC');
                break;

            case 'price_desc':
                $query->orderByRaw('COALESCE(discount_price, price) DESC');
                break;

            case 'name_asc':
                $query->orderBy('proname', 'ASC');
                break;

            case 'name_desc':
                $query->orderBy('proname', 'DESC');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('status', 1)
            ->orderBy('catename', 'asc')
            ->get();

        $brands = Brand::where('status', 1)
            ->orderBy('brandname', 'asc')
            ->get();

        if ($request->ajax()) {
            return view('client.product.product_list', compact('products'))->render();
        }

        return view('client.product.index', compact(
            'products',
            'categories',
            'brands',
            'keyword',
            'cateid',
            'brandid',
            'priceMin',
            'priceMax',
            'sort'
        ));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'brand', 'images'])
            ->select(
                'id',
                'proname',
                'price',
                'discount_price',
                'image',
                'slug',
                'description',
                'cateid',
                'brandid',
                'status'
            )
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $colors = [
            'trắng',
            'đen',
            'xám',
            'be',
            'xanh navy',
            'xanh denim',
            'nâu',
            'hồng pastel',
            'kem',
            'xanh rêu',
        ];

        $selectedColorName = null;
        $baseName = $product->proname;

        foreach ($colors as $color) {
            $needle = ' màu ' . $color;

            if (str_contains(mb_strtolower($product->proname), mb_strtolower($needle))) {
                $selectedColorName = $color;
                $baseName = trim(explode(' màu ', $product->proname)[0]);
                break;
            }
        }

        $selectedColorName = $selectedColorName ?? 'trắng';

        $colorVariants = collect();

        foreach ($colors as $color) {
            $variantProduct = Product::select(
                'id',
                'proname',
                'slug',
                'image',
                'price',
                'discount_price',
                'status'
            )
                ->where('status', 1)
                ->where('cateid', $product->cateid)
                ->where('proname', 'like', $baseName . ' màu ' . $color . '%')
                ->first();

            if ($variantProduct) {
                $colorVariants->push([
                    'color' => $color,
                    'product' => $variantProduct,
                ]);
            }
        }

        $relatedProducts = Product::with(['category', 'brand', 'images'])
            ->select(
                'id',
                'proname',
                'price',
                'discount_price',
                'image',
                'slug',
                'description',
                'cateid',
                'brandid'
            )
            ->where('status', 1)
            ->where('cateid', $product->cateid)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('client.product.show', compact(
            'product',
            'relatedProducts',
            'colorVariants',
            'selectedColorName'
        ));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $products = Product::with(['category', 'brand'])
            ->where('status', 1)
            ->where('cateid', $category->cateid)
            ->latest()
            ->paginate(12);

        return view('client.product.category', compact('products', 'category'));
    }

    public function brand($slug)
    {
        $brand = Brand::where('slug', $slug)->firstOrFail();

        $products = Product::with(['category', 'brand'])
            ->where('status', 1)
            ->where('brandid', $brand->id)
            ->latest()
            ->paginate(12);

        return view('client.product.brand', compact('products', 'brand'));
    }

    public function search(Request $request)
    {
        $request->validate(
            [
                'keyword' => 'nullable|string|max:100',
                'cateid' => 'nullable|integer|exists:categories,cateid',
                'brandid' => 'nullable|integer|exists:brands,id',
                'price_min' => 'nullable|numeric|min:0',
                'price_max' => 'nullable|numeric|min:0',
                'sort' => 'nullable|in:newest,price_asc,price_desc,name_asc,name_desc',
            ],
            [
                'keyword.max' => 'Từ khóa không được vượt quá 100 ký tự',
                'cateid.exists' => 'Danh mục không tồn tại',
                'brandid.exists' => 'Thương hiệu không tồn tại',
                'price_min.numeric' => 'Giá thấp nhất phải là số',
                'price_min.min' => 'Giá thấp nhất không được nhỏ hơn 0',
                'price_max.numeric' => 'Giá cao nhất phải là số',
                'price_max.min' => 'Giá cao nhất không được nhỏ hơn 0',
                'sort.in' => 'Kiểu sắp xếp không hợp lệ',
            ]
        );

        $keyword = trim($request->keyword);
        $cateid = $request->cateid;
        $brandid = $request->brandid;
        $priceMin = $request->price_min;
        $priceMax = $request->price_max;
        $sort = $request->sort ?? 'newest';

        $query = Product::with(['category', 'brand'])
            ->where('status', 1);

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('proname', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        if ($cateid) {
            $query->where('cateid', $cateid);
        }

        if ($brandid) {
            $query->where('brandid', $brandid);
        }

        if ($priceMin !== null && $priceMin !== '') {
            $query->whereRaw('COALESCE(discount_price, price) >= ?', [$priceMin]);
        }

        if ($priceMax !== null && $priceMax !== '') {
            $query->whereRaw('COALESCE(discount_price, price) <= ?', [$priceMax]);
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderByRaw('COALESCE(discount_price, price) ASC');
                break;

            case 'price_desc':
                $query->orderByRaw('COALESCE(discount_price, price) DESC');
                break;

            case 'name_asc':
                $query->orderBy('proname', 'ASC');
                break;

            case 'name_desc':
                $query->orderBy('proname', 'DESC');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('status', 1)
            ->orderBy('catename', 'asc')
            ->get();

        $brands = Brand::where('status', 1)
            ->orderBy('brandname', 'asc')
            ->get();

        return view('client.product.search', compact(
            'products',
            'categories',
            'brands',
            'keyword',
            'cateid',
            'brandid',
            'priceMin',
            'priceMax',
            'sort'
        ));
    }

    public function suggest(Request $request)
    {
        $keyword = trim((string) $request->input('keyword', ''));

        if (mb_strlen($keyword) < 2) {
            return response()->json([
                'products' => [],
                'posts' => [],
            ]);
        }

        $products = Product::where('status', 1)
            ->where(function ($q) use ($keyword) {
                $q->where('proname', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            })
            ->select('id', 'proname', 'slug', 'price', 'discount_price', 'image')
            ->latest()
            ->limit(6)
            ->get()
            ->map(function ($item) {
                $finalPrice = ($item->discount_price && $item->discount_price < $item->price)
                    ? $item->discount_price
                    : $item->price;

                return [
                    'type' => 'product',
                    'title' => $item->proname,
                    'subtitle' => number_format($finalPrice, 0, ',', '.') . 'đ',
                    'url' => route('product.show', $item->slug),
                    'image' => $item->image
                        ? asset('storage/products/' . $item->image)
                        : asset('images/no-image.png'),
                ];
            })
            ->values();

        $posts = Post::where('status', 1)
            ->where(function ($q) use ($keyword) {
                $q->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('content', 'like', '%' . $keyword . '%');
            })
            ->select('title', 'slug', 'image')
            ->latest()
            ->limit(4)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'post',
                    'title' => $item->title,
                    'subtitle' => 'Bài viết',
                    'url' => route('client.post.show', $item->slug),
                    'image' => $item->image
                        ? asset('storage/posts/' . $item->image)
                        : asset('images/no-image.png'),
                ];
            })
            ->values();

        return response()->json([
            'products' => $products,
            'posts' => $posts,
        ]);
    }
}
