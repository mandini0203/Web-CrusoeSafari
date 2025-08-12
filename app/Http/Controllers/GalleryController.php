<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = GalleryImage::active()->with('uploadedBy');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $images = $query->latest()->paginate(12);
        $categories = GalleryImage::getCategories();
        $featuredImages = GalleryImage::featured()->active()->latest()->take(6)->get();

        return view('gallery.index', compact('images', 'categories', 'featuredImages'));
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        // Authorization is handled by route middleware

        $query = GalleryImage::with('uploadedBy');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $images = $query->latest()->paginate(15);
        $categories = GalleryImage::getCategories();

        return view('admin.gallery', compact('images', 'categories'));
    }

    public function create()
    {
        // Authorization is handled by route middleware
        $categories = GalleryImage::getCategories();
        
        return view('admin.gallery-create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Authorization is handled by route middleware

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|in:' . implode(',', array_keys(GalleryImage::getCategories())),
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        try {
            // Handle file upload
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('gallery', $filename, 'public');

            // Create gallery image
            GalleryImage::create([
                'title' => $request->title,
                'description' => $request->description,
                'image_path' => $path,
                'category' => $request->category,
                'uploaded_by' => Auth::id(),
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active', true),
            ]);

            return redirect()->route('admin.gallery')
                ->with('success', 'Image uploaded successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to upload image: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(GalleryImage $image)
    {
        // Authorization is handled by route middleware
        $categories = GalleryImage::getCategories();
        
        return view('admin.gallery-edit', compact('image', 'categories'));
    }

    public function update(Request $request, GalleryImage $image)
    {
        // Authorization is handled by route middleware

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|in:' . implode(',', array_keys(GalleryImage::getCategories())),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        try {
            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active'),
            ];

            // Handle new image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                    Storage::disk('public')->delete($image->image_path);
                }

                // Upload new image
                $imageFile = $request->file('image');
                $filename = time() . '_' . Str::slug($request->title) . '.' . $imageFile->getClientOriginalExtension();
                $path = $imageFile->storeAs('gallery', $filename, 'public');
                $data['image_path'] = $path;
            }

            $image->update($data);

            return redirect()->route('admin.gallery')
                ->with('success', 'Image updated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update image: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(GalleryImage $image)
    {
        // Authorization is handled by route middleware

        try {
            // Delete image file
            if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }

            $image->delete();

            return back()->with('success', 'Image deleted successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete image: ' . $e->getMessage()]);
        }
    }

    public function toggleStatus(GalleryImage $image)
    {
        // Authorization is handled by route middleware
        
        $image->update(['is_active' => !$image->is_active]);
        
        $status = $image->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Image {$status} successfully!");
    }

    public function toggleFeatured(GalleryImage $image)
    {
        // Authorization is handled by route middleware
        
        $image->update(['is_featured' => !$image->is_featured]);
        
        $status = $image->is_featured ? 'featured' : 'unfeatured';
        return back()->with('success', "Image {$status} successfully!");
    }
}