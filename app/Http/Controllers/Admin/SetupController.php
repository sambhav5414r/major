<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SetupController extends Controller
{
    public function index()
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.setup.index');
    }
}
