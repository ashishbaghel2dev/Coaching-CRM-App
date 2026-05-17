<?php

namespace App\Http\Controllers\Admin;

use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController
{
    public function index()
    {
        $classes = ClassModel::withCount('students')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(12);

        return view('admin.classes.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255|unique:classes,code',
            'academic_year' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        ClassModel::create($validated);

        return back()->with('success', 'Class added successfully');
    }

    public function update(Request $request, ClassModel $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255|unique:classes,code,'.$class->id,
            'academic_year' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $class->update($validated);

        return back()->with('success', 'Class updated successfully');
    }
}
