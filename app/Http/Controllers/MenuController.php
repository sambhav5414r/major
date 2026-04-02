<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as FacadesView;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $showDeleted = $request->input('view') === 'deleted';
        $query = Menu::query()->orderBy('sort_order', 'asc');

        if ($showDeleted) {
            $query->onlyTrashed();
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%");
            });
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        $menus = $query->get();

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.menus.partials.table', compact('menus', 'showDeleted'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.menus.index', compact('menus', 'showDeleted'));
    }

    public function create()
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.menus.create');
    }

    public function store(MenuRequest $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();
        $menus = $data['menus'] ?? [];

        foreach ($menus as $menuData) {
            Menu::create($menuData);
        }

        return redirect()->route('admin.menus.index')->with('success', count($menus) > 1 ? 'Menus created successfully' : 'Menu created successfully');
    }

    public function edit(Menu $menu)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.menus.create', compact('menu'));
    }

    public function update(MenuRequest $request, Menu $menu)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu updated successfully');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return back()->with('success', 'Menu deleted successfully');
    }

    public function restore($menuId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        Menu::onlyTrashed()->findOrFail($menuId)->restore();

        return back()->with('success', 'Menu recovered successfully');
    }

    public function forceDelete($menuId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $menu = Menu::onlyTrashed()->findOrFail($menuId);
        $menu->forceDelete();

        return back()->with('success', 'Menu permanently deleted');
    }
}
