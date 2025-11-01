<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Subcategory::with('category')->withCount('products');
        
        // Apply search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        // Apply category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Apply status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status === 'active');
        }
        
        $subcategories = $query->orderBy('id')->orderBy('name')->paginate(10);
        
        // Append query parameters to pagination links
        $subcategories->appends($request->query());
        
        // Get categories for filter dropdown
        $categories = Category::active()->orderBy('name')->get();
        
        // Get subcategory statistics
        $subcategoryCounts = [
            'total' => Subcategory::count(),
            'active' => Subcategory::where('status', true)->count(),
            'inactive' => Subcategory::where('status', false)->count(),
            'this_month' => Subcategory::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return view('admin.subcategories.index', compact('subcategories', 'categories', 'subcategoryCounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.subcategories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:subcategories,name',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();
        
        // Convert status to boolean
        $data['status'] = $request->status === 'active';
        

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('subcategories', 'public');
            $data['image'] = $imagePath;
        }

        Subcategory::create($data);
        
        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subcategory $subcategory)
    {
        $subcategory->load(['category', 'products' => function ($query) {
            $query->with(['category'])->latest();
        }]);
        $subcategory->loadCount('products');
        return view('admin.subcategories.show', compact('subcategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subcategory $subcategory)
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.subcategories.edit', compact('subcategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:subcategories,name,' . $subcategory->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();
        
        // Convert status to boolean
        $data['status'] = $request->status === 'active';
        

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($subcategory->image) {
                Storage::disk('public')->delete($subcategory->image);
            }
            
            $imagePath = $request->file('image')->store('subcategories', 'public');
            $data['image'] = $imagePath;
        }
        
        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image) {
            if ($subcategory->image) {
                Storage::disk('public')->delete($subcategory->image);
            }
            $data['image'] = null;
        }

        $subcategory->update($data);
        
        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subcategory $subcategory)
    {
        // Delete associated image if exists
        if ($subcategory->image) {
            Storage::disk('public')->delete($subcategory->image);
        }
        
        $subcategory->delete();
        
        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory deleted successfully!');
    }

    /**
     * Toggle subcategory status (active/inactive).
     */
    public function toggleStatus(Subcategory $subcategory)
    {
        $subcategory->update([
            'status' => !$subcategory->status
        ]);
        
        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory status updated successfully!');
    }
}
