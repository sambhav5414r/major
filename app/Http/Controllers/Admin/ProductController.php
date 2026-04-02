<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View as FacadesView;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }
        $showDeleted = $request->input('view') === 'deleted';
        $query = Product::query()->latest();

        if ($showDeleted) {
            $query->onlyTrashed();
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $products = $query->get();

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.product.list', compact('products', 'showDeleted'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.product.index', compact('products', 'showDeleted'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $data['image'];
            $originalName = $file->getClientOriginalName();
            $data['image'] = Storage::disk('public')->putFileAs('products', $file, $originalName);
        }

        // Transform textarea arrays
        $data['content'] = $this->parseArray($request->input('content'));
        $data['features'] = $this->parseArray($request->input('features'));
        $data['specs'] = $this->parseSpecs($request->input('specs'));

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.product.create', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $data['image'] = Storage::disk('public')->putFileAs('products', $file, $originalName);
        }

        $data['content'] = $this->parseArray($request->input('content'));
        $data['features'] = $this->parseArray($request->input('features'));
        $data['specs'] = $this->parseSpecs($request->input('specs'));

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }

    /**
     * Remove the specified resource in storage.
     */
    public function destroy(Product $product)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully');
    }

    public function restore($productId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        Product::onlyTrashed()->findOrFail($productId)->restore();

        return back()->with('success', 'Product recovered successfully');
    }

    public function forceDelete($productId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $product = Product::onlyTrashed()->findOrFail($productId);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->forceDelete();

        return back()->with('success', 'Product permanently deleted');
    }

    private function parseArray(?string $input): array
    {
        if (! $input) {
            return [];
        }

        return array_filter(array_map('trim', explode("\n", $input)));
    }

    private function parseSpecs(?string $input): array
    {
        $specs = [];
        if (! $input) {
            return $specs;
        }
        foreach (explode("\n", $input) as $line) {
            $parts = explode(':', $line, 2);
            if (count($parts) === 2) {
                [$key, $value] = array_map('trim', $parts);
                if ($key && $value) {
                    $specs[$key] = $value;
                }
            }
        }

        return $specs;
    }
}
