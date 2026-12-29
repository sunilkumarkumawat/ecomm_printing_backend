<?php

namespace App\Http\Controllers;


use App\Models\Role;
use App\Models\User;
use App\Models\Size;
use App\Models\Color;
use App\Models\Brand;
use App\Models\CategoryModel;
// use App\Models\SubCategory;
// use App\Models\Product;
use App\Models\Orderd;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\ProductImage;
use App\Models\ProductMockupVariant;
use App\Models\SubSubCategory;

use Illuminate\Support\Facades\Session;


use App\Models\Setting;

class ProductManagementController extends Controller
{


public function categories()
{
    $categories = CategoryModel::whereNull('deleted_at')->get();
    return view('product_management.categories', compact('categories'));
}

// API method for React Native - Categories with Icons
public function getCategoriesWithIcons()
{
    try {
        $categories = CategoryModel::whereNull('deleted_at')
            ->where('status', 1)
            ->orderBy('order_by', 'asc')
            ->get(['id', 'name', 'description', 'category_type', 'icon', 'desktop_image', 'mobile_image']);

        $categoriesWithIcons = $categories->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'category_type' => $category->category_type,
                'icon_name' => $this->getCategoryIconName($category->category_type ?? $category->name),
                'icon_type' => 'MaterialIcons',
                'image' => $category->desktop_image ? asset('uploads/category/' . $category->desktop_image) : null,
                'mobile_image' => $category->mobile_image ? asset('uploads/category/' . $category->mobile_image) : null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $categoriesWithIcons,
            'message' => 'Categories fetched successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error fetching categories: ' . $e->getMessage(),
            'data' => []
        ], 500);
    }
}

// Helper method to map category types to React Native Vector Icons
private function getCategoryIconName($categoryType)
{
    $iconMap = [
        // Clothing
        't_shirt' => 'checkroom',
        'shirt' => 'checkroom', 
        'hoodie' => 'checkroom',
        'jeans' => 'checkroom',
        'clothing' => 'checkroom',
        'apparel' => 'checkroom',
        
        // Accessories
        'cap' => 'sports-baseball',
        'hat' => 'sports-baseball',
        'bag' => 'shopping-bag',
        'backpack' => 'backpack',
        'watch' => 'watch',
        'jewelry' => 'diamond',
        'accessories' => 'watch',
        
        // Electronics
        'phone_case' => 'phone-android',
        'mobile_case' => 'phone-android',
        'electronics' => 'devices',
        'gadgets' => 'devices',
        'computer' => 'computer',
        'laptop' => 'laptop',
        
        // Home & Living
        'mug' => 'local-cafe',
        'cup' => 'local-cafe',
        'frame' => 'photo-frame',
        'photo_frame' => 'photo-frame',
        'home' => 'home',
        'furniture' => 'chair',
        'decor' => 'home',
        'kitchen' => 'kitchen',
        
        // Sports & Fitness
        'sports' => 'sports-soccer',
        'fitness' => 'fitness-center',
        'gym' => 'fitness-center',
        'outdoor' => 'nature',
        
        // Books & Education
        'books' => 'menu-book',
        'education' => 'school',
        'stationery' => 'edit',
        
        // Beauty & Personal Care
        'beauty' => 'face',
        'cosmetics' => 'face',
        'skincare' => 'face',
        'personal_care' => 'face',
        
        // Toys & Games
        'toys' => 'toys',
        'games' => 'sports-esports',
        'kids' => 'child-care',
        
        // Food & Beverages
        'food' => 'restaurant',
        'beverages' => 'local-bar',
        'snacks' => 'fastfood',
        
        // Shoes & Footwear
        'shoes' => 'directions-walk',
        'footwear' => 'directions-walk',
        'sneakers' => 'directions-walk',
        
        // Art & Craft
        'art' => 'palette',
        'craft' => 'build',
        'creative' => 'create',
        
        // Default
        'other' => 'category',
        'miscellaneous' => 'category',
    ];
    
    $normalizedType = strtolower(str_replace([' ', '-'], '_', $categoryType ?? ''));
    return $iconMap[$normalizedType] ?? 'category';
}


public function categoriesadd(Request $request, $id = null)
{
    if ($request->isMethod('post')) {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_type' => 'required|string',
            'description' => 'nullable|string',
            'url_key' => 'nullable|string|max:255',
            'order_by' => 'nullable|integer',
            'status' => 'required|in:0,1',
            'features' => 'nullable|array',
            'icon' => 'nullable|image|max:2048',
            'desktop_image' => 'nullable|image|max:5120',
            'mobile_image' => 'nullable|image|max:5120',
        ]);

        // Auto-generate URL key if not provided
        $urlKey = $request->url_key;
        if (empty($urlKey)) {
            $urlKey = strtolower(str_replace([' ', '_'], '-', preg_replace('/[^a-zA-Z0-9\s_-]/', '', $request->name)));
        }

        $data = [
            'user_id' => Auth::id(),
            'name' => $request->name,
            'category_type' => $request->category_type,
            'description' => $request->description,
            'url_key' => $urlKey,
            'status' => $request->status ?? 1,
            'order_by' => $request->order_by ?? 0,
            'features' => json_encode($request->features ?? []),
        ];

        // Handle file uploads
        foreach (['icon', 'desktop_image', 'mobile_image'] as $field) {
            if ($request->hasFile($field)) {
                $image = $request->file($field);
                $filename = time() . '_' . $field . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/category'), $filename);
                $data[$field] = $filename;
            }
        }

        if ($id) {
            $category = CategoryModel::findOrFail($id);

            // Remove old images if new ones are uploaded
            foreach (['icon', 'desktop_image', 'mobile_image'] as $field) {
                if ($request->hasFile($field) && $category->$field) {
                    $oldImagePath = public_path('uploads/category/' . $category->$field);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }

            $category->update($data);
            return redirect()->route('categories')->with('success', 'Category updated successfully!');
        } else {
            CategoryModel::create($data);
            return redirect()->route('categories')->with('success', 'Category created successfully!');
        }
    }

    $editData = $id ? CategoryModel::findOrFail($id) : null;
    return view('product_management.categories-add', compact('editData'));
}

    public function categoryDelete($id)
    {
        $category = CategoryModel::findOrFail($id);
        $category->delete();

        return redirect()->route('categories')->with('success', 'Category deleted successfully!');
    }


 public function subcategoriesadd(Request $request, $id = null)
{
    if ($request->isMethod('post')) {
        $request->validate([
            'category_id' => 'required|numeric|gt:0',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url_key' => 'nullable|string',
            'icon' => 'nullable',
            'desktop_image' => 'nullable',
            'mobile_image' => 'nullable',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'category_id' => $request->category_id ?? 0,
            'name' => $request->name,
            'description' => $request->description,
            'url_key' => $request->url_key,
            'status' => $request->status ?? 1,
            'order_by' => 0,
        ];

        foreach (['icon', 'desktop_image', 'mobile_image'] as $field) {
            if ($request->hasFile($field)) {
                $image = $request->file($field);
                $filename = time().'_'.$field.'.'.$image->getClientOriginalExtension();
                $image->move(public_path('uploads/category'), $filename);
                $data[$field] = $filename;
            }
        }

        if ($id) {
            $category = CategoryModel::findOrFail($id);
            $category->update($data);
            return redirect()->route('subcategories')->with('success', 'Sub Category updated!');
        } else {
            $data['branch_id'] = 1;
            $data['session_id'] = 1;
            CategoryModel::create($data);
            return redirect()->route('subcategories')->with('success', 'Sub Category created!');
        }
    }

    $editData = $id ? CategoryModel::findOrFail($id) : null;
    $parentCategories = CategoryModel::where('category_id', 0)->get();

    return view('product_management.subcategories-add', compact('editData', 'parentCategories'));
}

public function subcategories()
{
    $categories = CategoryModel::with('parent')
        ->where('category_id', '>', 0)
        ->whereNull('deleted_at')
        ->get();

    return view('product_management.subcategories', compact('categories'));
}

public function subcategoriesDelete($id)
{
    $category = CategoryModel::findOrFail($id);
    $category->delete();

    return redirect()->route('subcategories')->with('success', 'Sub Category deleted!');
}


public function subSubcategories()
{
    $subSubcategories = SubSubCategory::with(['category', 'subcategory'])
        ->whereNull('deleted_at')
        ->orderBy('order_by', 'asc')
        ->get();

    return view('product_management.subsubcategories', compact('subSubcategories'));
}

public function subSubcategoriesAdd(Request $request, $id = null)
{
    if ($request->isMethod('post')) {
        $request->validate([
            'category_id' => 'nullable|numeric|gt:0',
            'subcategory_id' => 'required|numeric|gt:0',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status ?? 1,
            'order_by' => 0,
        ];

        if ($id) {
            $subSubcategory = SubSubCategory::findOrFail($id);
            $subSubcategory->update($data);
            return redirect()->route('subsubcategories')->with('success', 'Sub Sub Category updated!');
        }

        SubSubCategory::create($data);
        return redirect()->route('subsubcategories')->with('success', 'Sub Sub Category created!');
    }

    $editData = $id ? SubSubCategory::findOrFail($id) : null;
    $parentCategories = CategoryModel::where('category_id', 0)->get();
    $subcategories = CategoryModel::where('category_id', '>', 0)->whereNull('deleted_at')->get();

    return view('product_management.subsubcategories-add', compact('editData', 'parentCategories', 'subcategories'));
}

public function subSubcategoriesDelete($id)
{
    $subSubcategory = SubSubCategory::findOrFail($id);
    $subSubcategory->delete();

    return redirect()->route('subsubcategories')->with('success', 'Sub Sub Category deleted!');
}

public function getSubSubcategories($subcategory_id)
{
    try {
        $subSubcategories = SubSubCategory::where('subcategory_id', $subcategory_id)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->orderBy('order_by', 'asc')
            ->get(['id', 'name', 'subcategory_id']);

        return response()->json($subSubcategories);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Error fetching sub-subcategories: ' . $e->getMessage()], 500);
    }
}



 public function size(Request $request)
{
    if ($request->isMethod('post')) {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:50',
            'order_by' => 'nullable|integer',
            'status' => 'required|boolean',
        ]);

        if ($request->fee_id) {
            $feePlan = Size::findOrFail($request->fee_id);
            $feePlan->update([
                'name' => $request->name,
                'category' => $request->category,
                'order_by' => $request->order_by ?? 0,
                'status' => $request->status,
            ]);
            return redirect()->route('size')->with('success', 'Size updated successfully!');
        } else {
            Size::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'category' => $request->category,
                'order_by' => $request->order_by ?? 0,
                'status' => $request->status,
            ]);
            return redirect()->back()->with('success', 'Size created successfully!');
        }
    }
    $feePlans = Size::orderBy('order_by')->get();

    return view('product_management.size', compact('feePlans'));
}

public function sizeDelete($id)
{
    $feePlan = Size::findOrFail($id);
    $feePlan->delete();

    return redirect()->route('size')->with('success', 'size deleted successfully!');
}








 public function color(Request $request)
{
    if ($request->isMethod('post')) {
        $request->validate([
            'name' => 'required|string|max:255',
            'hex_code' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'order_by' => 'nullable|integer',
            'status' => 'required|boolean',
        ]);

        if ($request->fee_id) {
            $feePlan = Color::findOrFail($request->fee_id);
            $feePlan->update([
                'name' => $request->name,
                'hex_code' => $request->hex_code,
                'order_by' => $request->order_by ?? 0,
                'status' => $request->status,
            ]);
            return redirect()->route('color')->with('success', 'Color updated successfully!');
        } else {
            Color::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'hex_code' => $request->hex_code,
                'order_by' => $request->order_by ?? 0,
                'status' => $request->status,
            ]);
            return redirect()->back()->with('success', 'Color created successfully!');
        }
    }
    $feePlans = Color::orderBy('order_by')->get();

    return view('product_management.color', compact('feePlans'));
}

public function colorDelete($id)
{
    $feePlan = Color::findOrFail($id);
    $feePlan->delete();

    return redirect()->route('color')->with('success', 'color deleted successfully!');
}




















 public function brand(Request $request)
{
    if ($request->isMethod('post')) {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'brand_type' => 'nullable|string|max:50',
            'order_by' => 'nullable|integer',
            'status' => 'required|boolean',
        ]);

        if ($request->fee_id) {
            $feePlan = Brand::findOrFail($request->fee_id);
            $feePlan->update([
                'name' => $request->name,
                'description' => $request->description,
                'brand_type' => $request->brand_type,
                'order_by' => $request->order_by ?? 0,
                'status' => $request->status,
            ]);
            return redirect()->route('brand')->with('success', 'Brand updated successfully!');
        } else {
            Brand::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'description' => $request->description,
                'brand_type' => $request->brand_type,
                'order_by' => $request->order_by ?? 0,
                'status' => $request->status,
            ]);
            return redirect()->back()->with('success', 'Brand created successfully!');
        }
    }
    $feePlans = Brand::orderBy('order_by')->get();

    return view('product_management.brand', compact('feePlans'));
}

public function brandDelete($id)
{
    $feePlan = Brand::findOrFail($id);
    $feePlan->delete();

    return redirect()->route('brand')->with('success', 'brand deleted successfully!');
}

// use App\Models\Product; // Already used
// use App\Models\ProductVariation; // जरूरी है अगर variations delete करनी हैं

public function deleteProducts($id)
{
    $product = Product::findOrFail($id);

    DB::beginTransaction();

    try {
        // अगर variations भी डिलीट करनी हैं
        if ($product->variations()->exists()) {
            foreach ($product->variations as $variation) {
                // अगर image फाइल है, तो उसे भी हटाएं
                if ($variation->image && file_exists(public_path('uploads/product_variations/' . $variation->image))) {
                    unlink(public_path('uploads/product_variations/' . $variation->image));
                }

                $variation->delete();
            }
        }

        $product->delete(); // मुख्य product डिलीट करें
        DB::commit();

        return redirect()->back()->with('success', 'Product deleted successfully.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withErrors(['error' => 'Failed to delete product: ' . $e->getMessage()]);
    }
}





    // New RESTful Methods for Redesigned System
    public function index(Request $request)
    {
        return $this->products($request); // Use existing products method
    }

    public function create()
    {
        $categories = CategoryModel::mainCategories()->active()->get();
        $subcategories = CategoryModel::where('category_id', '!=', 0)->active()->get();
        $brands = Brand::where('status', 1)->get();
        $sizes = Size::where('status', 1)->get();
        $colors = Color::where('status', 1)->get();

        return view('product_management.product-create', compact(
            'categories',
            'subcategories',
            'brands',
            'sizes',
            'colors'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:0,1',
            'variations' => 'required|array|min:1',
            'variations.*.color_id' => 'required|exists:colors,id',
            'variations.*.sizes' => 'required|array|min:1',
            'variations.*.sizes.*' => 'exists:sizes,id',
            'variations.*.mrp' => 'nullable|numeric|min:0',
            'variations.*.image' => 'nullable|image|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Create main product
            $product = Product::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'subsubcategory_id' => $request->subsubcategory_id,
                'brand_id' => $request->brand_id,
                'type' => $request->type,
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'description' => $request->description,
                'status' => $request->status,
                'custom_product' => $request->custom_product ?? 'no',
            ]);

            // Create variations
            foreach ($request->variations as $index => $variation) {
                $sizeIds = implode(',', $variation['sizes']);

                // Handle image upload
                $imageName = null;
                if (isset($variation['image']) && $variation['image']) {
                    $imageFile = $variation['image'];
                    $imageName = time() . "_{$index}." . $imageFile->getClientOriginalExtension();
                    $imageFile->move(public_path('uploads/product_variations'), $imageName);
                }

                ProductVariation::create([
                    'product_id' => $product->id,
                    'size_id' => $sizeIds,
                    'color_id' => $variation['color_id'],
                    'mrp' => $variation['mrp'] ?? $request->price,
                    'image' => $imageName,
                    'custom_image' => json_encode([]),
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Product created successfully!',
                'redirect' => route('products.index')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating product: ' . $e->getMessage()
            ], 422);
        }
    }

    public function edit($id)
    {
        $product = Product::with('variations')->findOrFail($id);
        $categories = CategoryModel::mainCategories()->active()->get();
        $subcategories = CategoryModel::where('category_id', '!=', 0)->active()->get();
        $brands = Brand::where('status', 1)->get();
        $sizes = Size::where('status', 1)->get();
        $colors = Color::where('status', 1)->get();

        return view('product_management.product-edit-new', compact(
            'product',
            'categories',
            'subcategories',
            'brands',
            'sizes',
            'colors'
        ));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:0,1',
        ]);

        DB::beginTransaction();

        try {
            // Update main product
            $product->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'subsubcategory_id' => $request->subsubcategory_id,
                'brand_id' => $request->brand_id,
                'type' => $request->type,
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            // Handle variations update (existing logic from productedit method)
            // ... (use existing variation update logic)

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully!',
                'redirect' => route('products.index')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error updating product: ' . $e->getMessage()
            ], 422);
        }
    }

    public function destroy($id)
    {
        return $this->deleteProducts($id); // Use existing delete method
    }

    public function deleteVariation($id)
    {
        return $this->productDelete($id); // Use existing variation delete method
    }


public function getSubcategories($category_id)
{
    try {
        $subcategories = CategoryModel::where('category_id', $category_id)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->orderBy('order_by', 'asc')
            ->get(['id', 'name', 'category_id']);

        return response()->json($subcategories);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Error fetching subcategories: ' . $e->getMessage()], 500);
    }
}

public function products(Request $request)
{
    $query = Product::with(['category', 'brand', 'subSubcategory', 'variations.color', 'variations.images']);

    // Apply filters
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->filled('subcategory_id')) {
        $query->where('subcategory_id', $request->subcategory_id);
    }

    if ($request->filled('subsubcategory_id')) {
        $query->where('subsubcategory_id', $request->subsubcategory_id);
    }

    if ($request->filled('brand_id')) {
        $query->where('brand_id', $request->brand_id);
    }

    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('price_min')) {
        $query->where('price', '>=', $request->price_min);
    }

    if ($request->filled('price_max')) {
        $query->where('price', '<=', $request->price_max);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    // Apply sorting
    $sortBy = $request->get('sort_by', 'created_at');
    $sortOrder = $request->get('sort_order', 'desc');

    if (in_array($sortBy, ['name', 'price', 'discount_price', 'created_at'])) {
        $query->orderBy($sortBy, $sortOrder);
    } else {
        $query->orderBy('created_at', 'desc');
    }

    $products = $query->get();

    // Get filter data for dropdowns
    $categories = CategoryModel::mainCategories()->active()->get();
    $subcategories = CategoryModel::where('category_id', '!=', 0)->active()->get();
    $subSubcategories = SubSubCategory::where('status', 1)->whereNull('deleted_at')->orderBy('name', 'asc')->get();
    $brands = Brand::where('status', 1)->get();
    $sizes = Size::where('status', 1)->pluck('name', 'id')->toArray();

    // Get unique product types
    $productTypes = Product::distinct()->pluck('type')->filter()->toArray();

    return view('product_management.product_list', compact(
        'products',
        'sizes',
        'categories',
        'subcategories',
        'subSubcategories',
        'brands',
        'productTypes'
    ));
}
public function productadd(Request $request, $id = null)
{
    // Only for Add (Edit logic alag hoga)
    if ($request->isMethod('post') && !$id) {

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'status' => 'required|in:0,1',
            'customizable' => 'required|in:yes,no',
            'size_ids.*' => 'nullable|array',
            'color_ids.*' => 'nullable|integer',
            'product_images.*' => 'nullable|image|max:2048',
            'mrp.*' => 'nullable|numeric',
        ]);

        DB::beginTransaction();

        try {
            // Step 1: Create main product
            $product = Product::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'subsubcategory_id' => $request->subsubcategory_id,
                'brand_id' => $request->brand_id,
                'type' => $request->type,
                'price' => $request->price,
                'customizable' => $request->customizable ?? 'no',
                'discount_price' => $request->discount_price,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            // Step 2: Save product variations
            $variationCount = count($request->mrp ?? []); // loop over total variations

            for ($index = 0; $index < $variationCount; $index++) {
                $sizeArray = $request->size_ids[$index] ?? [];
                $colorId = $request->color_ids[$index] ?? null;
                $mrp = $request->mrp[$index] ?? null;
                $imageFiles = $request->file('product_images')[$index] ?? null;

                // 🧠 Skip if all variation fields are blank
                if (
                    (empty($sizeArray) || count(array_filter((array)$sizeArray)) == 0) &&
                    empty($colorId) &&
                    empty($mrp) &&
                    empty($imageFiles)
                ) {
                    continue;
                }

                // Convert multiple sizes into comma-separated string
                $sizeIds = is_array($sizeArray) && count(array_filter($sizeArray))
                    ? implode(',', array_filter($sizeArray))
                    : null;

                // ✅ Save variation
                $variation = ProductVariation::create([
                    'product_id'   => $product->id,
                    'size_id'      => $sizeIds,
                    'color_id'     => $colorId,
                    'mrp'          => $mrp,
                ]);

                // Handle multiple images - create separate ProductImage rows
                if ($imageFiles) {
                    $files = is_array($imageFiles) ? $imageFiles : [$imageFiles];

                    foreach ($files as $imageFile) {
                        $imageName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                        $imageFile->move(public_path('uploads/product_variations'), $imageName);

                        ProductImage::create([
                            'product_id' => $product->id,
                            'variation_id' => $variation->id,
                            'image' => $imageName,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('products')->with('success', 'Product created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }

    // Step 3: Show product form (GET request)
    $categories = CategoryModel::mainCategories()->active()->get();
    $subcategories = CategoryModel::where('category_id', '!=', 0)->active()->get();
    $brands = Brand::where('status', 1)->get();
    $sizes = Size::where('status', 1)->get();
    $colors = Color::where('status', 1)->get();

    return view('product_management.product-add', compact(
        'categories',
        'subcategories',
        'brands',
        'sizes',
        'colors'
    ));
}

// app/Http/Controllers/ProductVariationController.php
public function productDelete($id)
{
    $variation = ProductVariation::find($id);
    if (!$variation) {
        return response()->json(['error' => 'Variation not found.'], 404);
    }

    if ($variation->image && file_exists(public_path('uploads/product_variations/' . $variation->image))) {
        unlink(public_path('uploads/product_variations/' . $variation->image));
    }

    $variation->forceDelete();  // Hard delete के लिए forceDelete()

    return response()->json(['success' => true, 'message' => 'Variation deleted successfully']);
}


    public function productedit(Request $request, $id)
    {
        $categories = CategoryModel::mainCategories()->active()->get();
        $subcategories = CategoryModel::where('category_id', '!=', 0)->active()->get();
        $brands = Brand::where('status', 1)->get();
        $sizes = Size::where('status', 1)->get();
        $colors = Color::where('status', 1)->get();

        $editData = Product::with('variations.images')->find($id);

        if (!$editData) {
            return redirect()->route('products')->with('error', 'Product not found.');
        }

        if ($request->isMethod('post')) {
            \Log::info('Product edit POST request received', [
                'product_id' => $id,
                'request_data' => $request->all()
            ]);

            $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'required|integer',
                'price' => 'required|numeric',
                'discount_price' => 'nullable|numeric',
                'status' => 'required|in:0,1',
                'customizable' => 'required|in:yes,no',
            ]);

            DB::beginTransaction();
            try {
                // ✅ Step 1: Update Main Product
                $editData->update([
                    'name' => $request->name,
                    'category_id' => $request->category_id,
                    'subcategory_id' => $request->subcategory_id,
                    'subsubcategory_id' => $request->subsubcategory_id,
                    'brand_id' => $request->brand_id,
                    'type' => $request->type,
                    'price' => $request->price,
                    'customizable' => $request->customizable ?? 'no',
                    'discount_price' => $request->discount_price,
                    'description' => $request->description,
                    'status' => $request->status,
                ]);

                // ✅ Step 2: Update Existing Variations
                $existingIds = $request->input('existing_variation_ids', []);
                $existingSizes = $request->input('existing_size_ids', []);
                $existingColors = $request->input('existing_color_ids', []);
                $existingMrps = $request->input('existing_mrps', []);
                $existingImages = $request->file('existing_product_images', []);

                \Log::info('Existing variation data received:', [
                    'ids' => $existingIds,
                    'sizes' => $existingSizes,
                    'colors' => $existingColors,
                    'mrps' => $existingMrps,
                    'images_count' => count($existingImages)
                ]);

                foreach ($existingIds as $index => $varId) {
                    $variation = ProductVariation::find($varId);
                    if (!$variation) {
                        \Log::warning("Variation not found: {$varId}");
                        continue;
                    }

                    // Multiple sizes stored as comma-separated string
                    $sizeValue = $existingSizes[$index] ?? [];
                    $variation->size_id = is_array($sizeValue) ? implode(',', $sizeValue) : $sizeValue;

                    $variation->color_id = $existingColors[$index] ?? null;
                    $variation->mrp = $existingMrps[$index] ?? null;
                    $variation->save();

                    \Log::info("Updated existing variation {$varId}:", [
                        'size_id' => $variation->size_id,
                        'color_id' => $variation->color_id,
                        'mrp' => $variation->mrp
                    ]);

                    // Handle new images for existing variation
                    if (isset($existingImages[$index]) && $existingImages[$index]) {
                        $imageFiles = $existingImages[$index]; // This is already an array due to [index][] structure

                        foreach ($imageFiles as $imageFile) {
                            if ($imageFile && $imageFile->isValid()) {
                                $imageName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                                $imageFile->move(public_path('uploads/product_variations'), $imageName);

                                ProductImage::create([
                                    'product_id' => $editData->id,
                                    'variation_id' => $variation->id,
                                    'image' => $imageName,
                                ]);

                                \Log::info("Added image to existing variation {$varId}: {$imageName}");
                            }
                        }
                    }
                }

                // ✅ Step 3: Add New Variations
                $newSizes = $request->input('size_ids', []);
                $newColors = $request->input('color_ids', []);
                $newMrps = $request->input('mrp', []);
                $newImages = $request->file('product_images', []);

                \Log::info('New variation data received:', [
                    'sizes' => $newSizes,
                    'colors' => $newColors,
                    'mrps' => $newMrps,
                    'images_count' => count($newImages)
                ]);

                // Only process if there are actually new variations to add
                if (!empty($newSizes) && is_array($newSizes)) {
                    foreach ($newSizes as $index => $sizeArray) {
                        \Log::info("Processing new variation {$index}:", [
                            'sizes' => $sizeArray,
                            'color' => $newColors[$index] ?? null,
                            'mrp' => $newMrps[$index] ?? null
                        ]);

                        // Skip if all fields are empty
                        if (empty($sizeArray) && empty($newColors[$index]) && empty($newMrps[$index]) && empty($newImages[$index])) {
                            \Log::info("Skipping empty variation {$index}");
                            continue;
                        }

                        $colorId = $newColors[$index] ?? null;
                        $mrp = $newMrps[$index] ?? null;
                        $sizeIds = is_array($sizeArray) ? implode(',', array_filter($sizeArray)) : $sizeArray;

                        // Skip if no sizes or color selected
                        if (empty($sizeIds) || empty($colorId)) {
                            \Log::warning("Skipping variation {$index} - missing sizes or color", [
                                'sizeIds' => $sizeIds,
                                'colorId' => $colorId
                            ]);
                            continue;
                        }

                        // Create new variation
                        $newVariation = ProductVariation::create([
                            'product_id' => $editData->id,
                            'size_id' => $sizeIds,
                            'color_id' => $colorId,
                            'mrp' => $mrp,
                        ]);

                        \Log::info("Created new variation:", [
                            'id' => $newVariation->id,
                            'product_id' => $editData->id,
                            'size_id' => $sizeIds,
                            'color_id' => $colorId,
                            'mrp' => $mrp
                        ]);

                        // Handle multiple images for new variation
                        if (isset($newImages[$index]) && $newImages[$index]) {
                            $imageFiles = $newImages[$index]; // This is already an array due to [index][] structure

                            foreach ($imageFiles as $imageFile) {
                                if ($imageFile && $imageFile->isValid()) {
                                    $imageName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                                    $imageFile->move(public_path('uploads/product_variations'), $imageName);

                                    ProductImage::create([
                                        'product_id' => $editData->id,
                                        'variation_id' => $newVariation->id,
                                        'image' => $imageName,
                                    ]);

                                    \Log::info("Created image for variation {$newVariation->id}: {$imageName}");
                                }
                            }
                        }
                    }
                } else {
                    \Log::info('No new variations to process');
                }

                DB::commit();
                return redirect()->route('products')->with('success', 'Product updated successfully!');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->withInput()->withErrors(['error' => 'Update failed: ' . $e->getMessage()]);
            }
        }

        return view('product_management.product_edit', compact(
            'categories',
            'subcategories',
            'brands',
            'sizes',
            'colors',
            'editData'
        ));
    }

public function order_list()
{
    $orders = Orderd::with(['items.product', 'items.brand'])->latest()->get();

    $pendingOrders = $orders->where('status', 'pending');
    $readyToShipOrders = $orders->whereIn('status', ['processing', 'packed']);
    $shippedOrders = $orders->where('status', 'shipped');
    $cancelledOrders = $orders->where('status', 'cancelled');

    return view('order_management.order_list', compact('orders', 'pendingOrders', 'readyToShipOrders', 'shippedOrders', 'cancelledOrders'));
}


public function updateOrderStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string',
        'note' => 'nullable|string'
    ]);

    $order = Orderd::findOrFail($id);
    $oldStatus = $order->status;
    $newStatus = $request->status;

    // Update main order status
    $order->update(['status' => $newStatus]);

    // Save status history
    OrderStatusHistory::create([
        'order_id' => $order->id,
        'old_status' => $oldStatus,
        'new_status' => $newStatus,
        'note' => $request->note,
    ]);

    // Optional: Send to external API (example)
    try {
        Http::post('https://externalapi.com/update-status', [
            'order_id' => $order->order_id,
            'status' => $newStatus,
            'changed_at' => now()->toDateTimeString(),
        ]);
    } catch (\Exception $e) {
        // Fail silently or log error
    }

    return response()->json(['message' => 'Order status updated successfully!']);
}

public function getOrderItems($order_id)
{
    $items = DB::table('order_items')
        ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
        ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
        ->leftJoin('brands', 'brands.id', '=', 'order_items.brand_id')
        ->select(
            'orders.order_id as order_ids',
            'orders.id as order_main_id',
            'order_items.*',
            'products.name as product_name',
            'brands.name as brand_name'
            )
        ->where('order_items.order_id', $order_id)
        ->get();

    return response()->json([
        'status' => true,
        'items' => $items
    ]);
}

    // Delete Product Image
    public function deleteProductImage($imageId)
    {
        try {
            $productImage = ProductImage::findOrFail($imageId);

            // Delete file from storage
            $filePath = public_path('uploads/product_variations/' . $productImage->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Delete from database
            $productImage->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting image: ' . $e->getMessage()
            ], 500);
        }
    }

    // Product Configuration for Customizable Products
    public function productConfiguration($productId)
    {
        $product = Product::with(['variations.images', 'variations.color'])->findOrFail($productId);

        // Only allow configuration for customizable products
        if ($product->customizable !== 'yes') {
            return redirect()->route('products')->with('error', 'This product is not customizable.');
        }

        // Get existing mask configurations for all images
        $existingConfigurations = [];
        foreach ($product->variations as $variation) {
            foreach ($variation->images as $image) {
                if ($image->printable_areas) {
                    $key = $variation->id . '-' . $image->id;
                    $existingConfigurations[$key] = json_decode($image->printable_areas, true);
                }
            }
        }

        return view('product_management.product-configuration', compact('product', 'existingConfigurations'));
    }

    public function saveProductConfiguration(Request $request, $productId)
    {
        $request->validate([
            'variation_id' => 'required|integer',
            'image_id' => 'required|integer',
            'mask' => 'required|array',
        ]);

        $product = Product::findOrFail($productId);

        try {
            DB::beginTransaction();

            // Save mask configuration to product_images table
            ProductImage::where('id', $request->image_id)
                ->update([
                    'printable_areas' => json_encode($request->mask)
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Mask configuration saved successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error saving configuration: ' . $e->getMessage()
            ], 500);
        }
    }

    // Mockup Image Generation
    public function generateMockup(Request $request)
    {
        $request->validate([
            'design_image' => 'required|image|max:5120',
            'product_image_id' => 'required|integer',
            'design_x' => 'required|numeric',
            'design_y' => 'required|numeric',
            'design_width' => 'required|numeric',
            'design_height' => 'required|numeric',
            'target_area' => 'required|integer',
        ]);

        try {
            // Get product image with printable areas
            $productImage = ProductImage::findOrFail($request->product_image_id);
            $printableAreas = json_decode($productImage->printable_areas, true);

            if (!$printableAreas || !isset($printableAreas[$request->target_area])) {
                return response()->json(['success' => false, 'message' => 'Invalid printable area']);
            }

            // Store uploaded design
            $designImage = $request->file('design_image');
            $designPath = $designImage->store('designs', 'public');

            // Generate mockup
            $mockupPath = $this->processImageMockup(
                $productImage,
                $designPath,
                $printableAreas[$request->target_area],
                [
                    'x' => $request->design_x,
                    'y' => $request->design_y,
                    'width' => $request->design_width,
                    'height' => $request->design_height
                ]
            );

            // Store mockup record
            DB::table('product_mockups')->insert([
                'product_id' => $productImage->product_id,
                'product_image_id' => $productImage->id,
                'design_image' => $designPath,
                'mockup_image' => $mockupPath,
                'design_position' => json_encode($request->only(['design_x', 'design_y', 'design_width', 'design_height', 'target_area'])),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'mockup_url' => asset('storage/' . $mockupPath),
                'message' => 'Mockup generated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating mockup: ' . $e->getMessage()
            ], 500);
        }
    }

    private function processImageMockup($productImage, $designPath, $printableArea, $designPosition)
    {
        // Load base product image
        $productImagePath = public_path('uploads/product_variations/' . $productImage->image);

        if (!file_exists($productImagePath)) {
            throw new \Exception('Product image not found');
        }

        $imageInfo = getimagesize($productImagePath);
        $baseImage = null;

        // Create image resource based on type
        switch ($imageInfo[2]) {
            case IMAGETYPE_JPEG:
                $baseImage = imagecreatefromjpeg($productImagePath);
                break;
            case IMAGETYPE_PNG:
                $baseImage = imagecreatefrompng($productImagePath);
                break;
            case IMAGETYPE_GIF:
                $baseImage = imagecreatefromgif($productImagePath);
                break;
            default:
                throw new \Exception('Unsupported product image format');
        }

        // Load user design
        $designImagePath = public_path('storage/' . $designPath);
        $designInfo = getimagesize($designImagePath);
        $designImage = null;

        switch ($designInfo[2]) {
            case IMAGETYPE_JPEG:
                $designImage = imagecreatefromjpeg($designImagePath);
                break;
            case IMAGETYPE_PNG:
                $designImage = imagecreatefrompng($designImagePath);
                break;
            case IMAGETYPE_GIF:
                $designImage = imagecreatefromgif($designImagePath);
                break;
            default:
                throw new \Exception('Unsupported design image format');
        }

        // Convert coordinates from preview (400x300) to actual image size
        $actualCoords = $this->convertPreviewToActual($printableArea, $designPosition, $imageInfo[0], $imageInfo[1]);

        // Create final mockup
        $mockup = $this->compositeImages($baseImage, $designImage, $actualCoords);

        // Save mockup
        $mockupFileName = 'mockup_' . time() . '_' . uniqid() . '.jpg';
        $mockupPath = 'mockups/' . $mockupFileName;
        $fullMockupPath = public_path('storage/' . $mockupPath);

        // Create mockups directory if it doesn't exist
        if (!file_exists(dirname($fullMockupPath))) {
            mkdir(dirname($fullMockupPath), 0755, true);
        }

        imagejpeg($mockup, $fullMockupPath, 90);

        // Clean up memory
        imagedestroy($baseImage);
        imagedestroy($designImage);
        imagedestroy($mockup);

        return $mockupPath;
    }

    private function convertPreviewToActual($printableArea, $designPosition, $actualWidth, $actualHeight)
    {
        // Configuration canvas is 600x400, convert to actual image size
        $scaleX = $actualWidth / 600;
        $scaleY = $actualHeight / 400;

        // Convert printable area coordinates
        $areaX = $printableArea['x'] * $scaleX;
        $areaY = $printableArea['y'] * $scaleY;
        $areaWidth = $printableArea['width'] * $scaleX;
        $areaHeight = $printableArea['height'] * $scaleY;

        // Convert design position from preview (400x300) to actual coordinates
        $previewScaleX = $actualWidth / 400; // Preview container is 400px wide
        $previewScaleY = $actualHeight / 300; // Preview container is 300px tall

        return [
            'x' => $designPosition['x'] * $previewScaleX,
            'y' => $designPosition['y'] * $previewScaleY,
            'width' => $designPosition['width'] * $previewScaleX,
            'height' => $designPosition['height'] * $previewScaleY,
            'area_x' => $areaX,
            'area_y' => $areaY,
            'area_width' => $areaWidth,
            'area_height' => $areaHeight
        ];
    }

    private function compositeImages($baseImage, $designImage, $coords)
    {
        $baseWidth = imagesx($baseImage);
        $baseHeight = imagesy($baseImage);

        // Create final mockup image
        $mockup = imagecreatetruecolor($baseWidth, $baseHeight);

        // Copy base image
        imagecopy($mockup, $baseImage, 0, 0, 0, 0, $baseWidth, $baseHeight);

        // Resize design image to target size
        $resizedDesign = imagecreatetruecolor($coords['width'], $coords['height']);

        // Handle PNG transparency
        if (imageistruecolor($designImage)) {
            imagealphablending($resizedDesign, false);
            imagesavealpha($resizedDesign, true);
            $transparent = imagecolorallocatealpha($resizedDesign, 255, 255, 255, 127);
            imagefill($resizedDesign, 0, 0, $transparent);
        }

        // Resize design image
        imagecopyresampled(
            $resizedDesign, $designImage,
            0, 0, 0, 0,
            $coords['width'], $coords['height'],
            imagesx($designImage), imagesy($designImage)
        );

        // Composite design onto base image
        imagecopy($mockup, $resizedDesign, $coords['x'], $coords['y'], 0, 0, $coords['width'], $coords['height']);

        // Clean up
        imagedestroy($resizedDesign);

        return $mockup;
    }

    public function mockupPreview($productId, $imageId)
    {
        $product = Product::with(['variations.images', 'variations.color'])->findOrFail($productId);
        $productImage = ProductImage::findOrFail($imageId);

        // Get existing configurations
        $printableAreas = json_decode($productImage->printable_areas, true) ?? [];

        return view('product_management.mockup-design-preview', compact('product', 'productImage', 'printableAreas'));
    }

    // Mockup Editor for Product Variations
    public function mockupEditor($productId, $variationId = null, $imageId = null)
    {
        $product = Product::with(['variations.images', 'variations.color'])->findOrFail($productId);
        /** @var int|null $userId */
        $userId = auth()->id();

        // If only product ID is provided, fetch all images
        if ($variationId === null && $imageId === null) {
            $allImages = [];

            foreach ($product->variations as $variation) {
                // Get size names from size_id (comma-separated string)
                $sizeNames = [];
                if ($variation->size_id) {
                    $sizeIds = explode(',', $variation->size_id);
                    $sizes = \App\Models\Size::whereIn('id', $sizeIds)->get();
                    $sizeNames = $sizes->pluck('name')->toArray();
                }

                foreach ($variation->images as $image) {
                    $maskData = null;
                    if ($image->printable_areas) {
                        $maskData = json_decode($image->printable_areas, true);
                    }

                    if (!$maskData) {
                        $maskData = [
                            'canvas' => ['width' => 300, 'height' => 400],
                            'type' => 'rect',
                            'x' => 75,
                            'y' => 100,
                            'width' => 150,
                            'height' => 200,
                            'radius' => 0
                        ];
                    }

                    $allImages[] = [
                        'image_id' => $image->id,
                        'variation_id' => $variation->id,
                        'color' => $variation->color ? $variation->color->name : 'Unknown',
                        'color_hex' => $variation->color ? $variation->color->hex_code : '#000000',
                        'sizes' => $sizeNames,
                        'sizes_text' => implode(', ', $sizeNames),
                        'image_url' => asset('uploads/product_variations/' . $image->image),
                        'maskData' => $maskData
                    ];
                }
            }

            // Return view with all images, first image selected by default
            $firstImage = !empty($allImages) ? $allImages[0] : null;
            $variation = $firstImage ? ProductVariation::find($firstImage['variation_id']) : null;
            $image = $firstImage ? ProductImage::find($firstImage['image_id']) : null;
            $maskData = $firstImage ? $firstImage['maskData'] : null;

            return view('product_management.mockup-editor-new', compact(
                'product',
                'variation',
                'image',
                'maskData',
                'allImages',
                'userId'
            ));
        }

        // If specific image is provided (backward compatibility)
        $variation = ProductVariation::findOrFail($variationId);
        $image = ProductImage::findOrFail($imageId);

        // Verify that the image belongs to the variation and product
        if ($image->product_id != $productId || $image->variation_id != $variationId) {
            abort(404, 'Image not found for this product variation');
        }

        // Get mask configuration
        $maskData = null;
        if ($image->printable_areas) {
            $maskData = json_decode($image->printable_areas, true);
        }

        // If no mask configuration exists, use default values
        if (!$maskData) {
            $maskData = [
                'canvas' => ['width' => 300, 'height' => 400],
                'type' => 'rect',
                'x' => 75,
                'y' => 100,
                'width' => 150,
                'height' => 200,
                'radius' => 0
            ];
        }

        return view('product_management.mockup-editor-new', compact(
            'product',
            'variation',
            'image',
            'maskData',
            'userId'
        ));
    }

    // API: Get Mockup Editor Data
    public function getMockupEditorData($productId)
    {
        try {
            $product = Product::with(['variations.images', 'variations.color'])->findOrFail($productId);

            // Check if product is customizable
            if ($product->customizable !== 'yes') {
                return response()->json([
                    'success' => false,
                    'message' => 'This product is not customizable'
                ], 400);
            }

            // Collect all images with their printable areas
            $imagesData = [];

            foreach ($product->variations as $variation) {
                // Get size names from size_id (comma-separated string)
                $sizeNames = [];
                if ($variation->size_id) {
                    $sizeIds = explode(',', $variation->size_id);
                    $sizes = \App\Models\Size::whereIn('id', $sizeIds)->get();
                    $sizeNames = $sizes->pluck('name')->toArray();
                }

                foreach ($variation->images as $image) {
                    $printableAreas = null;

                    if ($image->printable_areas) {
                        $printableAreas = json_decode($image->printable_areas, true);
                    }

                    $imagesData[] = [
                        'image_id' => $image->id,
                        'variation_id' => $variation->id,
                        'color' => $variation->color ? $variation->color->name : null,
                        'color_hex' => $variation->color ? $variation->color->hex_code : null,
                        'sizes' => $sizeNames,
                        'sizes_text' => implode(', ', $sizeNames),
                        'base_image_url' => url('uploads/product_variations/' . $image->image),
                        'printable_areas' => $printableAreas,
                        'has_mask' => !empty($printableAreas)
                    ];
                }
            }

            // If no images found
            if (empty($imagesData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No images found for this product'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'customizable' => $product->customizable,
                'images' => $imagesData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching mockup editor data: ' . $e->getMessage()
            ], 500);
        }
    }

    // Save Mockup Images
    public function saveMockupImages(Request $request)
    {
        try {
            // Add debugging
            \Log::info('Mockup save request received', [
                'product_id' => $request->product_id,
                'user_id' => $request->user_id,
                'has_mockups' => !empty($request->mockups),
                'has_selected_variants' => !empty($request->selected_variants),
                'selected_variants' => $request->selected_variants,
                'total_quantity' => $request->total_quantity
            ]);

            $productId = $request->product_id;
            $userId = $request->user_id; // Get user_id from request
            $mockups = $request->mockups;
            $selectedVariants = $request->selected_variants ?? [];
            $totalQuantity = $request->total_quantity ?? 0;

            // Handle single mockup case (when mockups array is not provided)
            if (!$mockups && $request->mockup_image) {
                $mockups = [[
                    'product_id' => $productId,
                    'image_id' => 1, // Default image ID for single mockup
                    'variation_id' => null,
                    'original_image' => null,
                    'design_image' => null,
                    'mockup_image' => $request->mockup_image,
                    'image_type' => 'mockup'
                ]];
            }

            if (!$productId || !$mockups) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing product ID or mockup data'
                ], 400);
            }

            // Verify product exists
            $product = Product::findOrFail($productId);

            // Generate unique mockup_id for this batch
            $mockupId = uniqid('mockup_', true);

            // Save selected variants first
            $selectedVariants = $request->selected_variants ?? [];
            $totalQuantity = $request->total_quantity ?? 0;

            if (!empty($selectedVariants)) {
                \Log::info('Saving variants', [
                    'mockup_id' => $mockupId,
                    'product_id' => $productId,
                    'variants_count' => count($selectedVariants),
                    'variants_data' => $selectedVariants
                ]);

                $variationsById = ProductVariation::where('product_id', $productId)->get()->keyBy('id');
                $sizesByName = Size::pluck('id', 'name');

                // Clear existing variants for this mockup (if updating)
                ProductMockupVariant::where('product_id', $productId)
                    ->where('mockup_id', $mockupId)
                    ->delete();

                // Save new variants
                foreach ($selectedVariants as $variantName => $variantData) {
                    $variantId = $variantData['variantId'] ?? null;
                    $sizes = $variantData['sizes'] ?? [];

                    // Extract numeric variation_id from string like 'variant_149' or just '149'
                    $numericVariationId = null;
                    if ($variantId && is_string($variantId)) {
                        if (preg_match('/variant_(\d+)/', $variantId, $matches)) {
                            $numericVariationId = (int)$matches[1];
                        } elseif (is_numeric($variantId)) {
                            $numericVariationId = (int)$variantId;
                        }
                    } elseif (is_numeric($variantId)) {
                        $numericVariationId = (int)$variantId;
                    }

                    \Log::info('Processing variant', [
                        'variant_name' => $variantName,
                        'variant_id' => $variantId,
                        'numeric_variation_id' => $numericVariationId,
                        'sizes_count' => count($sizes)
                    ]);

                    $colorId = null;
                    if ($numericVariationId && isset($variationsById[$numericVariationId])) {
                        $colorId = $variationsById[$numericVariationId]->color_id;
                    }

                    // Find color hex from the mockups data or CONFIG.ALL_IMAGES
                    $colorHex = null;
                    foreach ($mockups as $mockup) {
                        if (isset($mockup['color']) && $mockup['color'] === $variantName) {
                            $colorHex = $mockup['color_hex'] ?? null;
                            break;
                        }
                    }

                    // If not found in mockups, try to extract from variant ID or name
                    if (!$colorHex) {
                        // You can add logic here to fetch color hex from database based on variant name
                        // For now, we'll leave it null
                        $colorHex = null;
                    }

                    foreach ($sizes as $sizeName => $sizeData) {
                        $quantity = $sizeData['quantity'] ?? 1;

                        $sizeId = $sizesByName[$sizeName] ?? null;

                        try {
                            $variantRecord = ProductMockupVariant::create([
                                'mockup_id' => $mockupId,
                                'product_id' => $productId,
                                'variation_id' => $numericVariationId, // Use numeric variation_id
                                'color_id' => $colorId,
                                'variant_name' => $variantName,
                                'variant_color_hex' => $colorHex,
                                'size_id' => $sizeId,
                                'size' => $sizeName,
                                'quantity' => $quantity
                            ]);

                            \Log::info('Variant saved', [
                                'id' => $variantRecord->id,
                                'mockup_id' => $mockupId,
                                'variant_name' => $variantName,
                                'variation_id' => $numericVariationId,
                                'size' => $sizeName,
                                'quantity' => $quantity
                            ]);
                        } catch (\Exception $e) {
                            \Log::error('Failed to save variant', [
                                'error' => $e->getMessage(),
                                'mockup_id' => $mockupId,
                                'variant_name' => $variantName,
                                'original_variant_id' => $variantId,
                                'numeric_variation_id' => $numericVariationId,
                                'size' => $sizeName,
                                'quantity' => $quantity
                            ]);
                            // Continue with other variants instead of failing completely
                        }
                    }
                }
            } else {
                \Log::warning('No variants to save', [
                    'mockup_id' => $mockupId,
                    'product_id' => $productId
                ]);
            }

            // Create product_mockups table records
            foreach ($mockups as $mockup) {
                $mockupImagePath = null;
                $designImagePath = null;

                // Create custom_images directory if it doesn't exist
                $customImagesDir = public_path('custom_images');
                if (!file_exists($customImagesDir)) {
                    mkdir($customImagesDir, 0755, true);
                }

                // Save design image if provided
                if ($mockup['design_image']) {
                    // Extract base64 data from data URL
                    $imageData = $mockup['design_image'];
                    $imageData = str_replace('data:image/png;base64,', '', $imageData);
                    $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
                    $imageData = str_replace(' ', '+', $imageData);

                    $fileName = 'design_' . $mockup['image_id'] . '_' . time() . '.png';
                    $filePath = $customImagesDir . '/' . $fileName;

                    // Save directly to file system
                    file_put_contents($filePath, base64_decode($imageData));
                    $designImagePath = 'custom_images/' . $fileName;
                }

                // Save mockup image if provided
                if ($mockup['mockup_image']) {
                    // Extract base64 data from data URL
                    $imageData = $mockup['mockup_image'];
                    $imageData = str_replace('data:image/png;base64,', '', $imageData);
                    $imageData = str_replace(' ', '+', $imageData);

                    $fileName = 'mockup_' . $mockup['image_id'] . '_' . time() . '.png';
                    $filePath = $customImagesDir . '/' . $fileName;

                    // Save directly to file system
                    file_put_contents($filePath, base64_decode($imageData));
                    $mockupImagePath = 'custom_images/' . $fileName;
                }

                // Check if record exists
                $existing = DB::table('product_mockups')
                    ->where('product_id', $productId)
                    ->where('product_image_id', $mockup['image_id'])
                    ->first();

                if ($existing) {
                    // Update existing record
                    DB::table('product_mockups')
                        ->where('product_id', $productId)
                        ->where('product_image_id', $mockup['image_id'])
                        ->update([
                            'mockup_id' => $mockupId,
                            'user_id' => $userId,
                            'design_image' => $designImagePath,
                            'mockup_image' => $mockupImagePath,
                            'design_position' => json_encode([
                                'product_id' => $productId,
                                'image_id' => $mockup['image_id'],
                                'variation_id' => $mockup['variation_id'],
                                'image_type' => $mockup['image_type']
                            ]),
                            'updated_at' => now()
                        ]);
                } else {
                    // Insert new record
                    DB::table('product_mockups')->insert([
                        'mockup_id' => $mockupId,
                        'user_id' => $userId,
                        'product_id' => $productId,
                        'product_image_id' => $mockup['image_id'],
                        'design_image' => $designImagePath,
                        'mockup_image' => $mockupImagePath,
                        'design_position' => json_encode([
                            'product_id' => $productId,
                            'image_id' => $mockup['image_id'],
                            'variation_id' => $mockup['variation_id'],
                            'image_type' => $mockup['image_type']
                        ]),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Mockup design saved successfully!',
                'mockup_id' => $mockupId,
                'product_id' => $productId,
                'user_id' => $userId,
                'variants_saved' => count($selectedVariants),
                'total_quantity' => $totalQuantity
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving mockup images: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get saved variants for a mockup
     */
    public function getMockupVariants($mockupId)
    {
        try {
            $variants = ProductMockupVariant::where('mockup_id', $mockupId)
                ->orderBy('variant_name')
                ->orderBy('size')
                ->get();

            $groupedVariants = $variants->groupBy('variant_name')->map(function ($variantSizes) {
                return [
                    'variant_name' => $variantSizes->first()->variant_name,
                    'variant_color_hex' => $variantSizes->first()->variant_color_hex,
                    'variation_id' => $variantSizes->first()->variation_id,
                    'color_id' => $variantSizes->first()->color_id,
                    'sizes' => $variantSizes->map(function ($size) {
                        return [
                            'size_id' => $size->size_id,
                            'size' => $size->size,
                            'quantity' => $size->quantity
                        ];
                    })->toArray(),
                    'total_quantity' => $variantSizes->sum('quantity')
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $groupedVariants,
                'total_variants' => $groupedVariants->count(),
                'total_items' => $variants->sum('quantity')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching mockup variants: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Admin-side function to fetch complete order details for order management
     */
    public function getOrderDetail($orderId)
    {
        try {
            // 1️⃣ Fetch main order + item details + review data per item
            $orderDetails = DB::table('orders')
                ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
                ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
                ->leftJoin('product_variations', 'order_items.variant_id', '=', 'product_variations.id')
                ->leftJoin('colors', 'product_variations.color_id', '=', 'colors.id')
                ->leftJoin('users', 'orders.user_id', '=', 'users.id')
                ->leftJoin('delivery_addresses as da', 'da.id', '=', 'orders.address_id')
                ->leftJoin('product_reviews', function ($join) {
                    $join->on('product_reviews.product_id', '=', 'order_items.product_id')
                         ->on('product_reviews.user_id', '=', 'orders.user_id');
                })
                ->select(
                    'orders.order_id as order_id',
                    'orders.address_id',
                    'orders.created_at as order_date',
                    'orders.status',
                    'orders.total_amount',
                    DB::raw("
                        CONCAT_WS(', ',
                            da.house_no,
                            da.road_area_colony,
                            da.city,
                            da.state,
                            da.pincode
                        ) as user_address
                    "),
                    'products.name as product_name',
                    'products.customizable',
                    'order_items.product_id',
                    'order_items.price as product_price',
                    'order_items.qty',
                    'order_items.type',
                    'order_items.image as custom_image',
                    'order_items.size',
                    'order_items.variant_id',
                    'order_items.mockup_id',
                    'product_variations.size_id as variation_size_ids',
                    'colors.name as color_name',
                    DB::raw("IF(product_reviews.id IS NULL, false, true) as is_reviewed"),
                    'product_reviews.review as review',
                    'product_reviews.created_at as review_date',
                    'product_reviews.rating as review_rating',
                    DB::raw('(order_items.qty * order_items.price) as subtotal')
                )
                ->where('orders.id', $orderId)
                ->get();

            if ($orderDetails->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order not found',
                ], 404);
            }

            // 2️⃣ Fetch order status history
            $statusHistory = DB::table('order_status_histories')
                ->where('order_id', $orderId)
                ->orderBy('changed_at', 'asc')
                ->get(['new_status', 'changed_at']);

            // 3️⃣ Group final response
            $groupedOrder = [
                'order_id'     => $orderDetails[0]->order_id,
                'address_id'   => $orderDetails[0]->address_id,
                'order_date'   => $orderDetails[0]->order_date,
                'user_address' => $orderDetails[0]->user_address,
                'total_amount' => $orderDetails[0]->total_amount,
                'status'       => $orderDetails[0]->status,

                'items' => $orderDetails->map(function ($item) {
                    // ✅ Image logic
                    if ($item->type === 'custome') {
                        $imageUrl = $item->custom_image
                            ? url($item->custom_image)
                            : url('images/no-image.png');
                    } else {
                        // Get image from product_images table
                        $image = DB::table('product_images')
                            ->where('variation_id', $item->variant_id)
                            ->whereNull('deleted_at')
                            ->first();

                        $imageUrl = ($image && !empty($image->image))
                            ? url('uploads/product_variations/' . $image->image)
                            : url('images/no-image.png');
                    }

                    $resolvedSize = null;
                    $rawSize = $item->size;
                    if (!empty($rawSize)) {
                        $rawSizeStr = trim((string) $rawSize);
                        $maybeIds = preg_split('/\s*,\s*/', $rawSizeStr, -1, PREG_SPLIT_NO_EMPTY);
                        $allNumeric = !empty($maybeIds) && collect($maybeIds)->every(function ($v) {
                            return is_numeric($v);
                        });

                        if ($allNumeric) {
                            $sizeNames = DB::table('sizes')
                                ->whereIn('id', $maybeIds)
                                ->pluck('name')
                                ->filter()
                                ->values()
                                ->toArray();
                            $resolvedSize = !empty($sizeNames) ? implode(', ', $sizeNames) : $rawSizeStr;
                        } else {
                            $resolvedSize = $rawSizeStr;
                        }
                    } elseif (!empty($item->variation_size_ids)) {
                        $variationSizeIds = preg_split('/\s*,\s*/', (string) $item->variation_size_ids, -1, PREG_SPLIT_NO_EMPTY);
                        $variationSizeIds = array_values(array_filter($variationSizeIds, function ($v) {
                            return is_numeric($v);
                        }));

                        if (!empty($variationSizeIds)) {
                            $sizeNames = DB::table('sizes')
                                ->whereIn('id', $variationSizeIds)
                                ->pluck('name')
                                ->filter()
                                ->values()
                                ->toArray();
                            $resolvedSize = !empty($sizeNames) ? implode(', ', $sizeNames) : null;
                        }
                    }

                    // Fetch ALL mockup and design images if customizable
                    $mockupImages = [];

                    if (!empty($item->mockup_id)) {
                        $mockupDataAll = DB::table('product_mockups')
                            ->where('mockup_id', $item->mockup_id)
                            ->get();  // Get ALL records, not just first

                        foreach ($mockupDataAll as $mockupData) {
                            $mockupImages[] = [
                                'mockup_image'  => $mockupData->mockup_image ? url($mockupData->mockup_image) : null,
                                'design_image'  => $mockupData->design_image ? url($mockupData->design_image) : null,
                            ];
                        }
                    }

                    return [
                        'product_id'    => $item->product_id,
                        'product_name'  => $item->product_name,
                        'price'         => $item->product_price,
                        'quantity'      => $item->qty,
                        'color'         => $item->color_name,
                        'size'          => $resolvedSize,
                        'image'         => $imageUrl,
                        'subtotal'      => $item->subtotal,
                        'customizable'  => $item->customizable ?? 'no',
                        'mockup_images' => $mockupImages,  // Now returns array of all designs
                        'is_reviewed'   => (bool) $item->is_reviewed,
                        'review'        => $item->review,
                        'review_date'   => $item->review_date,
                        'review_rating' => $item->review_rating ?? 0,
                    ];
                }),

                'status_history' => $statusHistory->map(function ($s) {
                    return [
                        'status'     => $s->new_status,
                        'changed_at' => $s->changed_at,
                    ];
                }),
            ];

            // 4️⃣ Response
            return response()->json([
                'status' => true,
                'message' => 'Order details fetched successfully',
                'data' => $groupedOrder
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching order details',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
