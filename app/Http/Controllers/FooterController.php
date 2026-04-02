<?php

namespace App\Http\Controllers;

use App\Http\Requests\FooterRequest;
use App\Models\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as FacadesView;

class FooterController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }
        $showDeleted = $request->input('view') === 'deleted';
        $query = Footer::query()->latest();

        if ($showDeleted) {
            $query->onlyTrashed();
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $footers = $query->get();

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.footer.list', compact('footers', 'showDeleted'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.footer.index', compact('footers', 'showDeleted'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.footer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FooterRequest $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        $data['links'] = $this->prepareLinks($request);

        Footer::create($data);

        return redirect()->route('admin.footers.index')->with('success', 'Footer created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Footer $footer)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.footer.create', compact('footer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FooterRequest $request, Footer $footer)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        $data['links'] = $this->prepareLinks($request);

        $footer->update($data);

        return redirect()->route('admin.footers.index')->with('success', 'Footer updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Footer $footer)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $footer->delete();

        return back()->with('success', 'Footer deleted successfully');
    }

    public function restore($footerId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        Footer::onlyTrashed()->findOrFail($footerId)->restore();

        return back()->with('success', 'Footer recovered successfully');
    }

    public function forceDelete($footerId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        Footer::onlyTrashed()->findOrFail($footerId)->forceDelete();

        return back()->with('success', 'Footer permanently deleted');
    }

    /**
     * Prepare footer links array
     */
    private function prepareLinks(Request $request): array
    {
        $links = [];

        if ($request->link_url) {
            foreach ($request->link_url as $index => $url) {
                if ($url || ($request->link_title[$index] ?? null)) {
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
