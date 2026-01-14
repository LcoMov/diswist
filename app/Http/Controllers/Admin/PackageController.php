<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->get();
        return view('admin.paket.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price' => 'required',
            'duration' => 'required',
            'features' => 'nullable|array',
            'is_popular' => 'nullable|boolean',
            'image' => 'required|image|max:3072',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        // Ensure is_popular is boolean (checkbox handling)
        $data['is_popular'] = $request->has('is_popular');

        // Features are cast to array in model, so we can just pass them if they are an array from input
        if (isset($data['features']) && is_array($data['features'])) {
            // Filter out empty features
            $data['features'] = array_values(array_filter($data['features'], function ($value) {
                return !is_null($value) && $value !== '';
            }));
        }

        Package::create($data);

        return redirect('/admin/paket')->with('success', 'Paket Wisata berhasil ditambahkan');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('admin.paket.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $package->name = $request->input('name');
        $package->description = $request->input('description');
        $package->price = $request->input('price');
        $package->duration = $request->input('duration');
        $package->is_popular = $request->has('is_popular');

        // Handle features
        if ($request->has('features')) {
            $features = $request->input('features');
            if (is_array($features)) {
                $package->features = array_values(array_filter($features, function ($value) {
                    return !is_null($value) && $value !== '';
                }));
            }
        }

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }
            $package->image = $request->file('image')->store('packages', 'public');
        }

        $package->save();

        return redirect('/admin/paket')->with('success', 'Paket Wisata berhasil diupdate');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }
        $package->delete();
        return back()->with('success', 'Paket Wisata berhasil dihapus');
    }
}
