<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;
use App\Http\Requests\Admin\ProductRequest;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index2(Request $request)
    {
        $keyword = $request->keyword;
        $price_min = $request->price_min;
        $price_max = $request->price_max;

        $allowedLimits = [5, 10, 20];
        $limit = (int) $request->limit;
        if (!in_array($limit, $allowedLimits)) {
            $limit = 5;
        }

        $sort = $request->sort;

        $products = Product::with(['category', 'brand'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('proname', 'like', '%' . $keyword . '%');
            })
            ->when($price_min !== null && $price_min !== '', function ($query) use ($price_min) {
                $query->where('price', '>=', $price_min);
            })
            ->when($price_max !== null && $price_max !== '', function ($query) use ($price_max) {
                $query->where('price', '<=', $price_max);
            });

        switch ($sort) {
            case 'name_asc':
                $products->orderBy('proname', 'asc');
                break;
            case 'name_desc':
                $products->orderBy('proname', 'desc');
                break;
            case 'price_asc':
                $products->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $products->orderBy('price', 'desc');
                break;
            default:
                $products->orderBy('id', 'desc');
                break;
        }

        $products = $products->paginate($limit)->withQueryString();

        return view('admin.product.index2', compact(
            'products',
            'keyword',
            'limit',
            'sort',
            'price_min',
            'price_max'
        ));
    }

    public function trash(Request $request)
    {
        $keyword = $request->keyword;

        $products = Product::onlyTrashed()
            ->with(['category', 'brand'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('proname', 'like', '%' . $keyword . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('admin.product.trash', compact('products', 'keyword'));
    }

    public function create()
    {
        $categories = Category::select('cateid', 'catename')->orderBy('catename', 'asc')->get();
        $brands = Brand::select('id', 'brandname')->orderBy('brandname', 'asc')->get();

        return view('admin.product.create', compact('categories', 'brands'));
    }

    public function store(ProductRequest $request)
    {
        try {
            $filename = 'default.png';

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->proname) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('products', $filename, 'public');
            }

            $product = Product::create([
                'proname' => $request->proname,
                'cateid' => $request->cateid,
                'brandid' => $request->brandid,
                'slug' => $request->slug,
                'price' => $request->price,
                'discount_price' => $request->discount_price ?: null,
                'image' => $filename,
                'description' => $request->description,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            $dataImages = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $name = time() . '-' . ($index + 1) . '-' . Str::slug($request->proname) . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('products', $name, 'public');

                    $dataImages[] = [
                        'product_id' => $product->id,
                        'image' => $name,
                        'sort' => $index,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (!empty($dataImages)) {
                ProductImage::insert($dataImages);
            }

            return redirect()->route('ad.product.index')
                ->with('success', 'Thêm sản phẩm thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $model = Product::with('images')->findOrFail($id);

        $categories = Category::select('cateid', 'catename')->orderBy('catename', 'asc')->get();
        $brands = Brand::select('id', 'brandname')->orderBy('brandname', 'asc')->get();

        return view('admin.product.edit', compact('model', 'categories', 'brands'));
    }

    public function update(ProductRequest $request, $id)
    {
        try {
            $product = Product::with('images')->findOrFail($id);
            $filename = $product->image;

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->proname) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('products', $filename, 'public');

                if ($product->image && $product->image !== 'default.png') {
                    Storage::disk('public')->delete('products/' . $product->image);
                }
            }

            $product->proname = $request->proname;
            $product->cateid = $request->cateid;
            $product->brandid = $request->brandid;
            $product->slug = $request->slug;
            $product->price = $request->price;
            $product->discount_price = $request->discount_price ?: null;
            $product->image = $filename;
            $product->description = $request->description;
            $product->status = $request->has('status') ? 1 : 0;
            $product->save();

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $name = time() . '-' . ($index + 1) . '-' . Str::slug($request->proname) . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('products', $name, 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $name,
                        'sort' => $index,
                    ]);
                }
            }

            return redirect()->route('ad.product.index')
                ->with('success', 'Cập nhật sản phẩm thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $product->delete();

        return redirect()->route('ad.product.index')
            ->with('success', 'Đã chuyển sản phẩm vào thùng rác');
    }

    public function restore($id)
    {
        Product::withTrashed()->where('id', $id)->restore();

        return redirect()->route('ad.product.trash')
            ->with('success', 'Khôi phục sản phẩm thành công');
    }

    public function forceDelete($id)
    {
        $product = Product::withTrashed()->with('images')->findOrFail($id);

        if ($product->image && $product->image !== 'default.png') {
            Storage::disk('public')->delete('products/' . $product->image);
        }

        if ($product->images->count() > 0) {
            foreach ($product->images as $img) {
                Storage::disk('public')->delete('products/' . $img->image);
                $img->delete();
            }
        }

        $product->forceDelete();

        return redirect()->route('ad.product.trash')
            ->with('success', 'Xóa vĩnh viễn sản phẩm thành công');
    }
}