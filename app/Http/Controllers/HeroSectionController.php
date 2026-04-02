<?php

namespace App\Http\Controllers;

use App\Http\Requests\HeroRequest;
use App\Models\HeroSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View as FacadesView;

class HeroSectionController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }
        $showDeleted = $request->input('view') === 'deleted';
        $query = HeroSection::query()->orderBy('position', 'asc');

        if ($showDeleted) {
            $query->onlyTrashed();
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $heroes = $query->get();

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.hero.list', compact('heroes', 'showDeleted'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.hero.index', compact('heroes', 'showDeleted'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.hero.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HeroRequest $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        if ($request->hasFile('image')) {

            $file = $data['image'];

            $originalName = $file->getClientOriginalName();

            $data['image'] = Storage::disk('public')->putFileAs('hero-section', $file, $originalName);
        }

        $data['links'] = $this->prepareLinks($request);

        HeroSection::create($data);

        return redirect()->route('admin.hero.index')
            ->with('success', 'Hero section created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HeroSection $hero)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.hero.create', compact('hero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HeroRequest $request, HeroSection $hero)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        if ($request->hasFile('image')) {

            if ($hero->image && Storage::disk('public')->exists($hero->image)) {
                Storage::disk('public')->delete($hero->image);
            }

            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();

            $data['image'] = Storage::disk('public')->putFileAs('hero-section', $file, $originalName);
        }

        $data['links'] = $this->prepareLinks($request);

        $hero->update($data);

        return redirect()->route('admin.hero.index')
            ->with('success', 'Hero section updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroSection $hero)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $hero->delete();

        return back()->with('success', 'Hero section deleted successfully');
    }

    public function restore($heroId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        HeroSection::onlyTrashed()->findOrFail($heroId)->restore();

        return back()->with('success', 'Hero section recovered successfully');
    }

    public function forceDelete($heroId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $hero = HeroSection::onlyTrashed()->findOrFail($heroId);

        if ($hero->image && Storage::disk('public')->exists($hero->image)) {
            Storage::disk('public')->delete($hero->image);
        }

        $hero->forceDelete();

        return back()->with('success', 'Hero section permanently deleted');
    }

    private function prepareLinks(Request $request): array
    {
        $links = [];

        if ($request->link_url) {
            foreach ($request->link_url as $index => $url) {
                if ($url || $request->link_title[$index] ?? null) {
                    $links[] = [
                        'url' => $url,
                        'title' => $request->link_title[$index] ?? '',
                        'class' => $request->link_class[$index] ?? '',
                    ];
                }
            }
        }

        return $links;
    }
}
