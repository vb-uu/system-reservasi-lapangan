<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fields = \App\Models\Field::all();
        return view('admin.fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fields.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'price_per_hour' => 'required|integer|min:0',
            'description' => 'nullable',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('fields', 'public');
        }
        \App\Models\Field::create($data);
        return redirect()->route('admin.fields.index')->with('success', 'Field created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $field = \App\Models\Field::findOrFail($id);
        return view('admin.fields.edit', compact('field'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $field = \App\Models\Field::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'price_per_hour' => 'required|integer|min:0',
            'description' => 'nullable',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $data = $request->all();
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($field->photo && \Storage::disk('public')->exists($field->photo)) {
                \Storage::disk('public')->delete($field->photo);
            }
            $data['photo'] = $request->file('photo')->store('fields', 'public');
        } else {
            unset($data['photo']);
        }
        $field->update($data);
        return redirect()->route('admin.fields.index')->with('success', 'Field updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\Field::destroy($id);
        return redirect()->route('admin.fields.index')->with('success', 'Field deleted!');
    }
}
