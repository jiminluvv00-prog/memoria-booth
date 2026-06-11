<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    public function index()
    {
        $packages = DB::table('packages')->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
{
    DB::table('packages')->insert([

        'name' => $request->name,

        'price' => $request->price,

        'duration' => $request->duration,

        'description' => $request->description,

        'facilities' => $request->facilities,

        'created_at' => now(),

        'updated_at' => now(),

    ]);

    return redirect('/packages');
}

    public function edit($id)
    {
        $package = DB::table('packages')->where('id', $id)->first();

        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
{
    DB::table('packages')
        ->where('id', $id)
        ->update([

            'name' => $request->name,

            'price' => $request->price,

            'duration' => $request->duration,

            'description' => $request->description,

            'facilities' => $request->facilities,

            'updated_at' => now(),

        ]);

    return redirect('/packages');
}

    public function destroy($id)
    {
        DB::table('packages')
            ->where('id', $id)
            ->delete();

        return redirect('/packages');
    }

    public function show($id)
    {
        $package = DB::table('packages')
            ->where('id', $id)
            ->first();

        return view(
            'package-detail',
            compact('package')
        );
    }
}