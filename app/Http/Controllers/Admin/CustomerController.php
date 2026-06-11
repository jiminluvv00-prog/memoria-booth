<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = \DB::table('users')
        ->where('role', '!=', 'Admin')
        ->get();

        return view(
            'admin.customers.index',
            compact('customers')
        );
    }
}