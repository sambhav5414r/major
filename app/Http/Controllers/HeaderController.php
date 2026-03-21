<?php

namespace App\Http\Controllers;

use App\Http\Requests\HeaderRequest;
use App\Models\Header;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View as FacadesView;

class HeaderController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }
        $query = Header::query()->latest();

        $status = $request->input('status');

        if ($request->input('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('sub_title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        $headers = $query->get();

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.header.list', compact('headers'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.header.index', compact('headers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.header.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HeaderRequest $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file         = $data['image'];
            $originalName = $file->getClientOriginalName();

            $data['image'] = Storage::disk('public')->putFileAs('headers', $file, $originalName);
        }

        Header::create($data);

        return redirect()->route('headers.index')->with('success', 'Header created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Header $header)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.header.create', compact('header'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HeaderRequest $request, Header $header)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $data = $request->validated();

        if ($request->hasFile('image')) {

            if ($header->image && Storage::disk('public')->exists($header->image)) {
                Storage::disk('public')->delete($header->image);
            }

            $file         = $request->file('image');
            $originalName = $file->getClientOriginalName();

            $data['image'] = Storage::disk('public')->putFileAs('headers', $file, $originalName);
        }

        $header->update($data);

        return redirect()->route('headers.index')->with('success', 'Header updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Header $header)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        if ($header->image) {

            $imageUsedCount = Header::where('image', $header->image)->count();

            if ($imageUsedCount === 1) {
                Storage::disk('public')->delete($header->image);
            }
        }

        $header->delete();

        return back()->with('success', 'Header deleted successfully');
    }

}

