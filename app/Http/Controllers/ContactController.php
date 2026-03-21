<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as FacadesView;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $query = Contact::latest();

        if ($request->input('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $status = $request->input('status');
        if ($status !== null && $status !== '') {
            if ($status === 'unread') {
                $query->unread();
            } else {
                $query->where('is_read', true);
            }
        }

        $contacts = $query->paginate(15);

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.contacts.list', compact('contacts'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('admin.pages.contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $contact->delete();

        return back()->with('success', 'Contact message deleted successfully');
    }
}

