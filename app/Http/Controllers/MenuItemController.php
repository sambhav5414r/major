<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuItemRequest;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as FacadesView;

class MenuItemController extends Controller
{
    public function index(Request $request, Menu $menu)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }
        $showDeleted = $request->input('view') === 'deleted';
        $query = $menu->allItems()->orderBy('sort_order', 'asc');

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

        $items = $query->get();

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.menus.menu-items.partials.table', compact('items', 'menu', 'showDeleted'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.menus.menu-items.index', compact('menu', 'items', 'showDeleted'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Menu $menu)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.menus.menu-items.create', compact('menu'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MenuItemRequest $request, Menu $menu)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $menu->items()->create($request->validated());

        return redirect()->route('menu-items.menus.items.index', $menu)->with('success', 'Menu item created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu, MenuItem $item)
    {
        return view('admin.pages.menus.menu-items.create', compact('menu', 'item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MenuItemRequest $request, Menu $menu, MenuItem $item)
    {
        $item->update($request->validated());

        return redirect()->route('menu-items.menus.items.index', $menu)->with('success', 'Menu item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu, MenuItem $item)
    {
        $item->delete();

        return back()->with('success', 'Menu item deleted successfully');
    }

    public function restore($menuId, $itemId)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $menu = Menu::findOrFail($menuId);

        MenuItem::onlyTrashed()
            ->where('menu_id', $menu->id)
            ->findOrFail($itemId)
            ->restore();

        return back()->with('success', 'Menu item recovered successfully');
    }
}
