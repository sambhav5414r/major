<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FactoryInfo;
use App\Models\FactoryTour;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FactoryTourController extends Controller
{
    public function getTour($productId = null)
    {
        $query = FactoryTour::query()->orderBy('step_order', 'asc');

        if ($productId) {
            $query->where('product_id', $productId);
        }

        $steps = $query->get();

        return response()->json([
            'success' => true,
            'data' => $steps,
        ]);
    }

    public function getProducts()
    {
        $products = Product::select('id', 'title', 'description', 'image', 'price', 'status')
            ->where('status', 'active')
            ->orderBy('position', 'asc')
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function getFactoryInfo()
    {
        $info = FactoryInfo::first();

        return response()->json([
            'success' => true,
            'data' => $info ?? [
                'production_capacity' => '10,000 units/month',
                'workers' => '150+',
                'experience_years' => '12+',
                'certifications' => 'ISO 9001:2015, CE Certified',
            ],
        ]);
    }

    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        // Fallback responses based on predefined knowledge
        $responses = [
            'quality' => 'We follow strict ISO 9001 quality standards. Every machine undergoes 50 test cycles before shipping to ensure 100% quality assurance.',
            'material' => 'We use premium 304-grade food-safe stainless steel sourced from certified suppliers. All materials are tested for durability and safety.',
            'workers' => 'We have 150+ skilled technicians with 12+ years of experience in food machinery manufacturing.',
            'production' => 'Our monthly production capacity is 10,000+ units. We can handle bulk orders with consistent quality.',
            'testing' => 'Each machine runs 50 continuous test cycles under extreme conditions. We test for performance, durability, and safety.',
            'warranty' => 'All machines come with 1-year warranty covering manufacturing defects. We also provide lifetime after-sales support.',
            'delivery' => 'We deliver pan-India with GPS tracking. Export-grade packaging ensures safe delivery.',
            'certification' => 'Our factory is ISO 9001:2015 certified and CE marked for European standards.',
            'default' => 'Thank you for your interest! Our factory follows international quality standards. We have 150+ skilled workers and 12+ years of experience in food machinery manufacturing.',
        ];

        $message = strtolower($request->message);
        $reply = $responses['default'];

        if (str_contains($message, 'quality') || str_contains($message, 'checked')) {
            $reply = $responses['quality'];
        } elseif (str_contains($message, 'material') || str_contains($message, 'steel') || str_contains($message, 'used')) {
            $reply = $responses['material'];
        } elseif (str_contains($message, 'worker') || str_contains($message, 'staff')) {
            $reply = $responses['workers'];
        } elseif (str_contains($message, 'production') || str_contains($message, 'capacity')) {
            $reply = $responses['production'];
        } elseif (str_contains($message, 'test') || str_contains($message, 'check')) {
            $reply = $responses['testing'];
        } elseif (str_contains($message, 'warranty') || str_contains($message, 'guarantee')) {
            $reply = $responses['warranty'];
        } elseif (str_contains($message, 'deliver') || str_contains($message, 'shipping')) {
            $reply = $responses['delivery'];
        } elseif (str_contains($message, 'certif') || str_contains($message, 'iso')) {
            $reply = $responses['certification'];
        }

        return response()->json([
            'success' => true,
            'data' => ['reply' => $reply],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'step_name' => 'required|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'media_url' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'extra_info' => 'nullable|string',
            'step_order' => 'nullable|integer',
            'hotspots' => 'nullable|array',
            'hotspots.*.x' => 'required|numeric|min:0|max:100',
            'hotspots.*.y' => 'required|numeric|min:0|max:100',
            'hotspots.*.label' => 'required|string',
            'hotspots.*.info' => 'required|string',
        ]);

        if ($request->hasFile('media_url')) {
            $file = $request->file('media_url');
            $originalName = $file->getClientOriginalName();
            $data['media_url'] = Storage::disk('public')->putFileAs('factory-tour', $file, $originalName);
        }

        $tour = FactoryTour::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Tour step created successfully',
            'data' => $tour,
        ]);
    }

    public function update(Request $request, $id)
    {
        $tour = FactoryTour::findOrFail($id);

        $data = $request->validate([
            'step_name' => 'sometimes|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'media_url' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'extra_info' => 'nullable|string',
            'step_order' => 'nullable|integer',
            'hotspots' => 'nullable|array',
        ]);

        if ($request->hasFile('media_url')) {
            if ($tour->media_url && Storage::disk('public')->exists($tour->media_url)) {
                Storage::disk('public')->delete($tour->media_url);
            }
            $file = $request->file('media_url');
            $data['media_url'] = Storage::disk('public')->putFileAs('factory-tour', $file, $file->getClientOriginalName());
        }

        $tour->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Tour step updated successfully',
            'data' => $tour,
        ]);
    }

    public function destroy($id)
    {
        $tour = FactoryTour::findOrFail($id);

        if ($tour->media_url && Storage::disk('public')->exists($tour->media_url)) {
            Storage::disk('public')->delete($tour->media_url);
        }

        $tour->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tour step deleted successfully',
        ]);
    }
}
