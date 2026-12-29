<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

use App\Models\CategoryModel;
use App\Models\DeliveryAddress;
use App\Models\Cart;
use App\Models\User;
use App\Models\Orderd;
use App\Models\OrderItem;
use App\Models\TermAndCondition;
use App\Models\ProductReview;
use App\Models\Setting;
use App\Models\ProductMockupVariant;
use App\Models\SubSubCategory;
use Hash;
use File;
use App;
use URL;
use Image;
use Carbon\Carbon;
use Mail;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller as Controller;
use Helper;
class ApiController extends Controller
{


    public function addAddress(Request $request)
    {
        $address = DeliveryAddress::create([
            'user_id'           => $request->user_id,
            'house_no'          => $request->house_no,
            'road_area_colony'  => $request->road_area_colony,
            'city'              => $request->city,
            'state'             => $request->state,
            'pincode'           => $request->pincode,
            'status'            => $request->status ?? 1,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Address saved successfully',
            'data'    => $address
        ], 200);
    }

public function getSubSubcategories($id)
{
    try {
        $subSubcategories = SubSubCategory::where('subcategory_id', $id)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->orderBy('order_by', 'asc')
            ->get(['id', 'name', 'subcategory_id']);

        if ($subSubcategories->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No sub sub categories found.',
                'data' => []
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Sub Sub Categories fetched successfully.',
            'data' => $subSubcategories
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}

      public function getUserAddresses($user_id)
    {
        $addresses = DeliveryAddress::where('user_id', $user_id)
            ->orderBy('id', 'desc')
            ->get([
                'id',
                'user_id',
                'house_no',
                'road_area_colony',
                'city',
                'state',
                'pincode',
                'status',
                'created_at',
                'updated_at',
            ]);

        return response()->json([
            'status' => true,
            'data'   => $addresses
        ], 200);
    }


    public function getCategory()
    {
    try {
        // Fetch categories where category_id = 0 and status = 1
        $categories = CategoryModel::where('category_id', 0)
            ->where('status', 1)
            ->get(['id', 'name', 'icon', 'status']); // Changed mobile_image to icon

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No categories found.',
                'data' => []
            ], 404);
        }

        // Attach full icon URL using APP_URL dynamically
        $categories = $categories->map(function ($item) {
            $item->icon = $item->icon
                ? url('public/uploads/category/' . $item->icon)
                : null;
            return $item;
        });

        return response()->json([
            'status' => true,
            'message' => 'Categories fetched successfully.',
            'data' => $categories
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}

    // API method for React Native - Categories with Icons
    public function getCategoriesWithIcons()
    {
        try {
            $categories = CategoryModel::where('category_id', 0)
                ->where('status', 1)
                ->orderBy('order_by', 'asc')
                ->get(['id', 'name', 'description', 'category_type', 'icon', 'desktop_image', 'mobile_image']);

            if ($categories->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No categories found.',
                    'data' => []
                ], 404);
            }

            $categoriesWithIcons = $categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'category_type' => $category->category_type,
                    'icon_name' => $this->getCategoryIconName($category->category_type ?? $category->name),
                    'icon_type' => 'MaterialIcons',
                    'image' => $category->desktop_image ? url('uploads/category/' . $category->desktop_image) : null,
                    'mobile_image' => $category->mobile_image ? url('uploads/category/' . $category->mobile_image) : null,
                ];
            });

            return response()->json([
                'status' => true,
                'message' => 'Categories with icons fetched successfully.',
                'data' => $categoriesWithIcons
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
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
    public function getSubcategories($id)
    {
    try {
        // Fetch categories where category_id = 0 and status = 1
        $categories = CategoryModel::where('category_id', $id)
            ->where('status', 1)
            ->get(['id', 'name', 'icon', 'mobile_image']); // Only required fields

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No sub categories found.',
                'data' => []
            ], 404);
        }

            $categories = $categories->map(function ($item) {
                $item->icon = $item->icon
                    ? url('public/uploads/category/' . $item->icon)
                    : null;
                $item->mobile_image = $item->mobile_image
                    ? url('uploads/category/' . $item->mobile_image)
                    : null;
                return $item;
            });
        return response()->json([
            'status' => true,
            'message' => 'Sub Categories fetched successfully.',
            'data' => $categories
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}

   public function getProduct(Request $request)
{
    try {
        // ✅ Normalize category_id (prevents "null", "", 0 issues)
        $categoryId = ($request->filled('category_id') && is_numeric($request->category_id))
            ? (int) $request->category_id
            : null;

        $subcategoryId = ($request->filled('subcategory_id') && is_numeric($request->subcategory_id))
            ? (int) $request->subcategory_id
            : null;

        $subSubcategoryId = ($request->filled('subsubcategory_id') && is_numeric($request->subsubcategory_id))
            ? (int) $request->subsubcategory_id
            : null;

        // ✅ Get user_id from request (for cart status check)
        $userId = $request->input('user_id') ?? null;

        $query = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->leftJoin('categories as sc', 'p.subcategory_id', '=', 'sc.id')
            ->leftJoin('sub_subcategories as ssc', 'p.subsubcategory_id', '=', 'ssc.id')
            ->leftJoin('product_reviews as pr', 'p.id', '=', 'pr.product_id')

            ->select(
                'p.id',
                'p.name',
                'p.status',
                'p.category_id',
                'p.description',
                'p.price',
                'p.discount_price',
                'p.subcategory_id',
                'p.subsubcategory_id',
                'p.thumbnail_image',
                'p.customizable',
                'c.name as category_name',
                'sc.name as subcategory_name',
                'ssc.name as subsubcategory_name',

                // ✅ Review fields
                DB::raw('ROUND(AVG(pr.rating), 1) as avg_rating'),
                DB::raw('COUNT(pr.id) as review_count')
            )
            ->where('p.status', 1)
            ->whereNull('p.deleted_at')
            // ✅ Only get products from active categories
            ->where('c.status', 1);

        // ✅ Apply category filter ONLY when valid category_id exists
        if (!is_null($categoryId)) {
            $query->where(function ($q) use ($categoryId) {
                $q->where('p.category_id', $categoryId)
                  ->orWhere('p.subcategory_id', $categoryId);
            });
        }

        if (!is_null($subcategoryId)) {
            $query->where('p.subcategory_id', $subcategoryId);
        }

        if (!is_null($subSubcategoryId)) {
            $query->where('p.subsubcategory_id', $subSubcategoryId);
        }

        // ✅ Required because of aggregate functions
        $query->groupBy(
            'p.id',
            'p.name',
            'p.status',
            'p.category_id',
            'p.description',
            'p.price',
            'p.discount_price',
            'p.subcategory_id',
            'p.subsubcategory_id',
            'p.thumbnail_image',
            'p.customizable',
            'c.name',
            'sc.name',
            'ssc.name'
        )
        // ✅ Order by customizable first (yes before no), then by product id
        ->orderByRaw("CASE WHEN p.customizable = 'yes' THEN 0 ELSE 1 END")
        ->orderBy('p.id', 'desc');

        $products = $query->get();

        if ($products->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No products found.',
                'data' => []
            ], 404);
        }

        // ✅ Attach first variant image + normalize rating values + convert customizable + check cart status
        $products->transform(function ($item) use ($userId) {

            // ✅ Get first image from product_images table (new structure)
            $image = DB::table('product_images as pi')
                ->join('product_variations as pv', 'pi.variation_id', '=', 'pv.id')
                ->where('pv.product_id', $item->id)
                ->whereNull('pi.deleted_at')
                ->select('pi.image')
                ->first();

            $item->image = ($image && !empty($image->image))
                ? url('uploads/product_variations/' . $image->image)
                : asset('images/no-image.png');

            // ✅ Defaults if no reviews exist
            $item->avg_rating   = $item->avg_rating ? (float) $item->avg_rating : 0;
            $item->review_count = (int) $item->review_count;

            // ✅ Convert customizable to "yes" or "no"
            $item->customizable = $item->customizable ?? 'no';

            // ✅ Check if product is in user's cart
            $item->in_cart = false;
            if (!empty($userId)) {
                $cartItem = DB::table('carts')
                    ->where('user_id', $userId)
                    ->where('product_id', $item->id)
                    ->exists();
                $item->in_cart = (bool) $cartItem;
            }

            return $item;
        });

        return response()->json([
            'status' => true,
            'message' => 'Products fetched successfully.',
            'data' => $products
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}


 public function getProductDetail(Request $request)
{
    try {
        // ✅ Validate product_id
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $productId = $request->product_id;

        // ✅ Fetch product with category & subcategory names + ratings
        $product = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->leftJoin('categories as sc', 'p.subcategory_id', '=', 'sc.id')
            ->leftJoin('product_reviews as pr', 'p.id', '=', 'pr.product_id')
            ->select(
                'p.id',
                'p.name',
                'p.description',
                'p.price',
                'p.discount_price',
                'p.status',
                'p.category_id',
                'p.subcategory_id',
                'c.name as category_name',
                'sc.name as subcategory_name',
                DB::raw('ROUND(AVG(pr.rating), 1) as avg_rating'),
                DB::raw('COUNT(pr.id) as review_count')
            )
            ->where('p.id', $productId)
            ->where('p.status', 1)
            ->groupBy(
                'p.id',
                'p.name',
                'p.description',
                'p.price',
                'p.discount_price',
                'p.status',
                'p.category_id',
                'p.subcategory_id',
                'c.name',
                'sc.name'
            )
            ->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
                'data' => null
            ], 404);
        }

        // ✅ Set default rating values
        $product->avg_rating = $product->avg_rating ? (float) $product->avg_rating : 0;
        $product->review_count = (int) $product->review_count;

        // ✅ Get product variants with images from product_images table
        $variants = DB::table('product_variations as pv')
            ->leftJoin('colors as col', 'pv.color_id', '=', 'col.id')
            ->leftJoin('sizes as s', function ($join) {
                $join->on(DB::raw("FIND_IN_SET(s.id, pv.size_id)"), ">", DB::raw("0"));
            })
            ->where('pv.product_id', $product->id)
            ->select(
                'pv.id',
                'pv.product_id',
                'pv.mrp',
                'pv.color_id',
                'col.name as color_name',
                DB::raw("GROUP_CONCAT(DISTINCT s.name ORDER BY s.name SEPARATOR ', ') as size_names")
            )
            ->groupBy(
                'pv.id',
                'pv.product_id',
                'pv.mrp',
                'pv.color_id',
                'col.name'
            )
            ->get()
            ->map(function ($variant) {

                // ✅ Get images from product_images table
                $images = DB::table('product_images')
                    ->where('variation_id', $variant->id)
                    ->whereNull('deleted_at')
                    ->pluck('image')
                    ->toArray();

                // ✅ Variant images (multiple images support)
                $variant->images = !empty($images)
                    ? array_map(function($img) {
                        return url('uploads/product_variations/' . $img);
                    }, $images)
                    : [url('images/no-image.png')];

                // ✅ First image for backward compatibility
                $variant->image = $variant->images[0];

                return $variant;
            });

        $product->variants = $variants;

      // ====================================================
// ✅ Fetch product reviews with proper user name
$reviews = DB::table('product_reviews as pr')
    ->leftJoin('users as u', 'pr.user_id', '=', 'u.id')
    ->where('pr.product_id', $productId)
    ->select(
        DB::raw('COALESCE(u.full_name, u.user_name, u.email) as user_name'),
        'pr.review',
        'pr.rating',
        'pr.created_at as review_date'
    )
    ->orderBy('pr.created_at', 'desc')
    ->get();

// Attach reviews safely
$product->reviews = $reviews;

        // ✅ Response
        return response()->json([
            'status' => true,
            'message' => 'Product details fetched successfully.',
            'data' => $product
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}




    public function editProfile(Request $request)
    {
        try {
    // dd($request);
            // ✅ Find user by ID
            $user = User::find($request->id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // ✅ Update fields if provided
            if ($request->has('name')) {
                $user->full_name = $request->name;
            }

            if ($request->has('email')) {
                $user->email = $request->email;
            }

            if ($request->has('mobile')) {
                $user->mobile = $request->mobile;
            }

            if ($request->has('address')) {
                $user->address = $request->address;
            }


            if ($request->hasFile('profileImage')) {
                $file = $request->file('profileImage');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/users'), $filename);

                $user->photo = $filename;
            }

            // ✅ Save user
            $user->save();

            // ✅ Return response with full image URL
            // $profileImageUrl = $user->profile_image
            //     ? url('uploads/profile/' . $user->photo)
            //     : null;

            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully.',
                'user   ' => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function addToCart(Request $request)
    {

        $userId = $request->user_id;
        $productId = $request->product_id;
        $variantId = $request->variant_id;
        $sizeName = $request->size_name;
        $qty = $request->qty ?? 1; // ✅ Get quantity from request, default to 1

        try {
            // ✅ Check if this product variant and size is already in cart
            $cartItem = Cart::where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('variant_id', $variantId)
                ->where('size_name', $sizeName)
                ->first();

            if ($cartItem) {
                // ✅ If already exists, just update the quantity
                $cartItem->qty = ($cartItem->qty ?? 1) + $qty;
                $cartItem->save();

                return response()->json([
                    'status' => true,
                    'message' => 'Cart item quantity updated',
                    'cart' => $cartItem,
                ]);
            } else {
                // ✅ Add new cart item with quantity
                $newCartItem = Cart::create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'size_name' => $sizeName,
                    'qty' => $qty, // ✅ Store the quantity
                ]);

                return response()->json([
                    'status' => true,
                    'message' => 'Item added to cart successfully',
                    'cart' => $newCartItem,
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong: '.$e->getMessage(),
            ], 500);
        }
    }

    public function showCart(Request $request, $id)
    {
        try {
            // ✅ Validate that the user exists
            $user = User::find($id);
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // ✅ Fetch user's cart items
            $cartItems = Cart::select('carts.*','products.name as product_name','product_variations.mrp as price','colors.name as color_name')
                ->leftjoin('products','products.id','carts.product_id')
                ->leftjoin('product_variations','product_variations.id','carts.variant_id')
                ->leftjoin('colors','colors.id','product_variations.color_id')
                ->where('carts.user_id', $id)
                ->get();

            // ✅ Check if the cart is empty
            if ($cartItems->isEmpty()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Cart is empty',
                    'data' => []
                ], 200);
            }

            // ✅ Get images from product_images table
            $cartItems->transform(function ($item) {
                // Get first image for this variation
                $image = DB::table('product_images')
                    ->where('variation_id', $item->variant_id)
                    ->whereNull('deleted_at')
                    ->first();

                $item->product_image = ($image && !empty($image->image))
                    ? url('uploads/product_variations/' . $image->image)
                    : asset('images/no-image.png');

                return $item;
            });

            // ✅ Return response
            return response()->json([
                'status' => true,
                'message' => 'Cart data retrieved successfully',
                'data' => [
                    'items' => $cartItems,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function cartRemove(Request $request)
    {
        Cart::where('id', $request->cart_id)->delete();
        return response()->json(['status' => true, 'message' => 'Item removed']);
    }

//     public function placeQrOrder(Request $request)
//     {
//     DB::beginTransaction();
//     try {
//         // 1️⃣ Decode order data from JSON string
//         $orderData = json_decode($request->input('orderData'), true);

//         if (!$orderData) {
//             return response()->json([
//                 'status' => false,
//                 'message' => 'Invalid order data',
//             ], 400);
//         }

//         // 2️⃣ Handle screenshot upload
//         // if ($request->hasFile('screenshot')) {
//         //     $file = $request->file('screenshot');
//         //     $filename = time() . '_' . $file->getClientOriginalName();
//         //     $file->move(public_path('payments'), $filename);
//         //     $screenshotPath = 'payments/' . $filename;
//         // } else {
//         //     return response()->json([
//         //         'status' => false,
//         //         'message' => 'Payment screenshot is required',
//         //     ], 400);
//         // }

//           // 3️⃣ Upload FINAL DESIGN IMAGE (React Native -> final_design)
//         $finalDesignPath = null;

//         if ($request->hasFile('final_design')) {
//             $design = $request->file('final_design');
//             $designName = time() . '_' . uniqid() . '_' . $design->getClientOriginalName();
//             $design->move(public_path('custom_image'), $designName);

//             $finalDesignPath = 'custom_image/' . $designName;
//         }

//         // 3️⃣ Create Order
//         $order = Orderd::create([
//             'user_id' => $orderData['user_id'],
//             'order_id' => 'ORD-' . time() . '-' . \Str::upper(\Str::random(4)),
//             'payment_method' => $orderData['payment_method'],
//             'razorpay_payment_id' => $orderData['razorpay_payment_id'],
//             'total_amount' => $orderData['total'],
//             'payment_screenshot' => $screenshotPath,
//             'status' => 1,
//         ]);

//         // 4️⃣ Create Order Items
//          foreach ($orderData['items'] as $index => $item) {

//             OrderItem::create([
//                 'order_id' => $order->id,
//                 'product_id' => $item['product_id'],
//                 'variant_id' => $item['variant_id'] ?? null,
//                 'size' => $item['size_name'] ?? null,
//                 'qty' => $item['qty'],
//                 'price' => $item['price'],
//                 'type' => $item['product_type'],
//                   'image' => $finalDesignPath,
//             ]);


//         }

//         DB::commit();

//         return response()->json([
//             'status' => true,
//             'message' => 'Order placed successfully',
//             'order_id' => $order->id,
//         ]);

//     } catch (\Exception $e) {
//         DB::rollBack();
//         return response()->json([
//             'status' => false,
//             'message' => 'Something went wrong: ' . $e->getMessage(),
//         ], 500);
//     }
// }

public function placeQrOrder(Request $request)
{
    DB::beginTransaction();

    try {
        // Read JSON data
        $orderData = $request->all();

        Log::info('[Order Debug] placeQrOrder received:', [
            'mockup_id' => $orderData['mockup_id'] ?? 'NOT PROVIDED',
            'address_id' => $orderData['address_id'] ?? 'NOT PROVIDED',
            'user_id' => $orderData['user_id'] ?? 'NOT PROVIDED',
            'items_count' => count($orderData['items'] ?? []),
        ]);

        if (
            !$orderData ||
            !isset($orderData['user_id']) ||
            !isset($orderData['address_id'])
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid order data',
            ], 400);
        }

        // Screenshot (optional)
        $screenshotPath = null;

        // Final design file upload
        $finalDesignPath = null;
        if ($request->hasFile('final_design')) {
            $design = $request->file('final_design');
            $designName = time() . '_' . uniqid() . '_' . $design->getClientOriginalName();
            $design->move(public_path('custom_image'), $designName);
            $finalDesignPath = 'custom_image/' . $designName;
        }

        // ✅ Create order WITH address_id
        $order = Orderd::create([
            'user_id' => $orderData['user_id'],
            'address_id' => $orderData['address_id'], // ✅ ADDED
            'order_id' => 'ORD-' . time() . '-' . Str::upper(Str::random(4)),
            'payment_method' => $orderData['payment_method'],
            'razorpay_payment_id' => $orderData['razorpay_payment_id'] ?? null,
            'total_amount' => $orderData['total'],
            'payment_screenshot' => $screenshotPath,
            'status' => 1,
        ]);

        // Store product IDs to remove from cart
        $productIds = [];

        // Create order items
        foreach ($orderData['items'] as $item) {

            $mockupId = $item['mockup_id'] ?? ($orderData['mockup_id'] ?? null);

            if (!empty($mockupId)) {
                $mockupVariants = ProductMockupVariant::where('mockup_id', $mockupId)
                    ->where('product_id', $item['product_id'])
                    ->get();

                if ($mockupVariants->isNotEmpty()) {
                    foreach ($mockupVariants as $mv) {
                        $orderItemData = [
                            'order_id' => $order->id,
                            'product_id' => $item['product_id'],
                            'variant_id' => $mv->variation_id ?? null,
                            'size' => $mv->size ?? null,
                            'color' => $mv->variant_name ?? null,
                            'qty' => $mv->quantity ?? 0,
                            'price' => $item['price'],
                            'type' => $item['product_type'],
                            'image' => $finalDesignPath,
                            'mockup_id' => $mockupId,
                        ];

                        Log::info('[Order Debug] Creating OrderItem from mockup variants with:', $orderItemData);
                        OrderItem::create($orderItemData);
                    }

                    $productIds[] = $item['product_id'];
                    continue;
                }
            }

            $orderItemData = [
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'size' => $item['size_name'] ?? null,
                'qty' => $item['qty'],
                'price' => $item['price'],
                'type' => $item['product_type'],
                'image' => $finalDesignPath,
                'mockup_id' => $mockupId,
            ];

            Log::info('[Order Debug] Creating OrderItem with:', $orderItemData);
            OrderItem::create($orderItemData);
            $productIds[] = $item['product_id'];
        }

        // Remove ordered products from cart for the same user
        Cart::where('user_id', $orderData['user_id'])
            ->whereIn('product_id', $productIds)
            ->delete();

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Order placed successfully',
            'order_id' => $order->id,
        ], 200);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage(),
        ], 500);
    }
}


public function getUserOrders($user_id)
{
    try {
        $orders = Orderd::select(
            'orders.id',
            'orders.order_id',
            'orders.user_id',
            'orders.total_amount',
            'orders.status',
            'orders.created_at',

            // ✅ Comma separated product names
            DB::raw("
                GROUP_CONCAT(DISTINCT products.name SEPARATOR ', ') as product_name
            "),

            // ✅ Total quantity of all items in order
            DB::raw("
                SUM(order_items.qty) as total_qty
            ")
        )
        ->leftJoin('order_items', 'order_items.order_id', '=', 'orders.id')
        ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
        ->where('orders.user_id', $user_id)
        ->groupBy(
            'orders.id',
            'orders.order_id',
            'orders.user_id',
            'orders.total_amount',
            'orders.status',
            'orders.created_at'
        )
        ->orderBy('orders.created_at', 'desc')
        ->get();

        // ✅ Get first image for each order
        $orders->transform(function ($order) {
            // Get first order item image
            $firstItem = DB::table('order_items')
                ->where('order_id', $order->id)
                ->first();

            if ($firstItem && $firstItem->image) {
                // If custom image exists in order_items
                $order->image = url($firstItem->image);
            } else {
                // Otherwise get from product_images
                $image = DB::table('order_items as oi')
                    ->join('product_images as pi', 'pi.variation_id', '=', 'oi.variant_id')
                    ->where('oi.order_id', $order->id)
                    ->whereNull('pi.deleted_at')
                    ->select('pi.image')
                    ->first();

                $order->image = ($image && !empty($image->image))
                    ? url('uploads/product_variations/' . $image->image)
                    : asset('images/no-image.png');
            }

            return $order;
        });

        return response()->json([
            'status' => true,
            'message' => 'Orders fetched successfully',
            'orders' => $orders
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}


   public function getOrderDetail($orderId)
{
    // 1️⃣ Fetch main order + item details + review data per item
    $orderDetails = DB::table('orders')
        ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
        ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
        ->leftJoin('product_variations', 'order_items.variant_id', '=', 'product_variations.id')
        ->leftJoin('colors', 'product_variations.color_id', '=', 'colors.id')
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')

        // ✅ Join delivery_addresses using address_id
        ->leftJoin('delivery_addresses as da', 'da.id', '=', 'orders.address_id')

        // ✅ Join product_reviews per product + user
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

            // ✅ Proper formatted address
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

            'colors.name as color_name',

            // ✅ Review related fields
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
                'size'          => $item->size,
                'image'         => $imageUrl,
                'subtotal'      => $item->subtotal,
                'customizable'  => $item->customizable ?? 'no',
                'mockup_images' => $mockupImages,  // Now returns array of all designs

                // ✅ Review info per item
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
}


        public function getTermCondition()
        {
            try {
                $terms = TermAndCondition::where('status', 1)->first();

                return response()->json([
                    'status' => true,
                    'data' => $terms,
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => false,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        public function prooductReview(Request $request)
        {
            // ✅ 1. Validate the request
            // $request->validate([
            //     'user_id' => 'required|integer|exists:users,id',
            //     'product_id' => 'required|integer|exists:products,id',
            //     'rating' => 'required|numeric|min:1|max:5',
            //     'review' => 'required|string',
            // ]);

            try {
                // ✅ 2. Create the review record
                if (is_array($request->product_id)) {

                    foreach ($request->product_id as $pid) {

                        ProductReview::create([
                            'user_id'    => $request->user_id,
                            'product_id' => $pid,
                            'rating'     => $request->rating,
                            'review'     => $request->review,
                        ]);
                    }

                } else {

                    // If only one product_id comes
                    ProductReview::create([
                        'user_id'    => $request->user_id,
                        'product_id' => $request->product_id,
                        'rating'     => $request->rating,
                        'review'     => $request->review,
                    ]);
                }
                // ✅ 3. Return a success response
                return response()->json([
                    'status' => true,
                    'message' => 'Review submitted successfully',

                ], 201);

            } catch (\Exception $e) {
                // ❌ 4. Handle any error
                return response()->json([
                    'status' => false,
                    'message' => 'Something went wrong: ' . $e->getMessage(),
                ], 500);
            }
        }


        public function productReviews($product_id)
        {
            try {
                // Fetch all reviews for this product (latest first)
                $reviews = ProductReview::select('product_reviews.*','users.full_name as user_name')
                    ->where('product_id', $product_id)
                    ->leftJoin('users', 'product_reviews.user_id', '=', 'users.id')
                    ->orderBy('created_at', 'desc')
                    ->get();

                // Calculate average rating
                $averageRating = round($reviews->avg('rating'), 1);
                $totalReviews = $reviews->count();

                return response()->json([
                    'status' => true,
                    'average_rating' => $averageRating ?? 0,
                    'total_reviews' => $totalReviews,
                    'reviews' => $reviews->map(function ($review) {
                        return [
                            'user_name' => $review->user_name ?? 'Anonymous',
                            'rating' => $review->rating,
                            'review' => $review->review,
                            'created_at' => $review->created_at->diffForHumans(),
                        ];
                    }),
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to fetch reviews: ' . $e->getMessage(),
                ], 500);
            }
        }

        public function getQrImage()
        {
            // Fetch the first or specific setting record
            $setting = Setting::first(['upi_id', 'qr_code']);

            if (!$setting) {
                return response()->json([
                    'status' => false,
                    'message' => 'Settings not found'
                ], 404);
            }

            // Make full image URL
            $qrImageUrl = $setting->qr_code
                ? url($setting->qr_code)
                : null;

            return response()->json([
                'status' => true,
                'data' => [
                    'upi_id' => $setting->upi_id,
                    'qr_image' => $qrImageUrl,
                ]
            ]);
        }

public function getProductsByCategory($categoryId)
{
    try {
        $products = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->leftJoin('categories as sc', 'p.subcategory_id', '=', 'sc.id')
            ->leftJoin('product_reviews as pr', 'p.id', '=', 'pr.product_id')

            ->select(
                'p.id',
                'p.name',
                'p.description', // ✅ ADDED
                'p.status',
                'p.category_id',
                'p.price',
                'p.discount_price',
                'p.subcategory_id',
                'p.thumbnail_image',
                'p.customizable',
                'c.name as category_name',
                'sc.name as subcategory_name',

                // ✅ Review data
                DB::raw('ROUND(AVG(pr.rating), 1) as avg_rating'),
                DB::raw('COUNT(pr.id) as review_count')
            )
            ->where('p.status', 1)
            ->where('p.category_id', $categoryId)
            ->whereNull('p.deleted_at')
            ->groupBy(
                'p.id',
                'p.name',
                'p.description', // ✅ ADDED
                'p.status',
                'p.category_id',
                'p.price',
                'p.discount_price',
                'p.subcategory_id',
                'p.thumbnail_image',
                'p.customizable',
                'c.name',
                'sc.name'
            )
            ->inRandomOrder()
            ->limit(5)
            ->get();

        // ✅ Attach first variant image from product_images table
        $products->transform(function ($item) {

            // ✅ Get first image from product_images table (new structure)
            $image = DB::table('product_images as pi')
                ->join('product_variations as pv', 'pi.variation_id', '=', 'pv.id')
                ->where('pv.product_id', $item->id)
                ->whereNull('pi.deleted_at')
                ->select('pi.image')
                ->first();

            if ($image && !empty($image->image)) {
                $item->image = url('uploads/product_variations/' . $image->image);
            } else {
                $item->image = asset('images/no-image.png');
            }

            // ✅ Safe defaults
            $item->avg_rating = $item->avg_rating ? (float) $item->avg_rating : 0;
            $item->review_count = (int) $item->review_count;

            // ✅ Convert customizable to "yes" or "no"
            $item->customizable = $item->customizable ? 'yes' : 'no';

            return $item;
        });

        return response()->json([
            'status' => true,
            'data' => $products,
            'message' => 'Category products fetched successfully',
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong while fetching category products',
            'error' => $e->getMessage(),
        ], 500);
    }
}

public function getMockupDetails(Request $request)
{
    try {
        $mockupId = $request->mockup_id;

        if (!$mockupId) {
            return response()->json([
                'status' => false,
                'message' => 'Mockup ID is required'
            ], 400);
        }

        // Fetch only mockup_image field for this mockup_id (exclude null values)
        $images = DB::table('product_mockups')
            ->where('mockup_id', $mockupId)
            ->whereNotNull('mockup_image')
            ->pluck('mockup_image')
            ->map(function ($image) {
                // Return direct URL to custom_images folder
                return url('/' . $image);
            })
            ->values()
            ->toArray();

        if (empty($images)) {
            return response()->json([
                'status' => false,
                'message' => 'No mockups found for this ID'
            ], 404);
        }

        // Fetch saved variants for this mockup
        $variants = ProductMockupVariant::where('mockup_id', $mockupId)
            ->orderBy('variant_name')
            ->orderBy('size')
            ->get();

        // Get product information from the first variant (if exists)
        $productInfo = null;
        if ($variants->isNotEmpty()) {
            $firstVariant = $variants->first();
            $product = DB::table('products')
                ->where('id', $firstVariant->product_id)
                ->select('id', 'name', 'price', 'discount_price', 'description')
                ->first();
            
            if ($product) {
                $productInfo = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'discount_price' => $product->discount_price,
                    'description' => $product->description
                ];
            }
        }

        // Group variants by variant name
        $groupedVariants = $variants->groupBy('variant_name')->map(function ($variantSizes) {
            $first = $variantSizes->first();

            $mrp = null;
            if (!empty($first->product_id) && !empty($first->variation_id)) {
                $mrpQuery = DB::table('product_variations')
                    ->where('product_id', $first->product_id)
                    ->where('id', $first->variation_id);

                if (!empty($first->color_id)) {
                    $mrpQuery->where('color_id', $first->color_id);
                }

                $mrp = $mrpQuery->value('mrp');
            }

            return [
                'variant_name' => $first->variant_name,
                'variant_color_hex' => $first->variant_color_hex,
                'variation_id' => $first->variation_id,
                'variant_id' => $first->variation_id,
                'product_id' => $first->product_id,
                'color_id' => $first->color_id,
                'mrp' => $mrp,
                'sizes' => $variantSizes->map(function ($size) {
                    return [
                        'size_id' => $size->size_id,
                        'size' => $size->size,
                        'quantity' => $size->quantity
                    ];
                })->toArray(),
                'total_quantity' => $variantSizes->sum('quantity')
            ];
        })->values()->toArray();

        // Calculate total quantities across all variants
        $totalItems = $variants->sum('quantity');
        $totalVariants = count($groupedVariants);

        // Get creation timestamp from the first variant
        $createdAt = $variants->isNotEmpty() ? $variants->first()->created_at : null;

        return response()->json([
            'status' => true,
            'message' => 'Mockup details retrieved successfully',
            'data' => [
                'mockup_id' => $mockupId,
                'product' => $productInfo,
                'images' => $images,
                'images_count' => count($images),
                'variants' => $groupedVariants,
                'variants_summary' => [
                    'total_variants' => $totalVariants,
                    'total_items' => $totalItems,
                    'has_variants' => $totalVariants > 0
                ],
                'metadata' => [
                    'created_at' => $createdAt,
                    'is_ready_for_order' => $totalVariants > 0 && count($images) > 0
                ]
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Error fetching mockup details: ' . $e->getMessage()
        ], 500);
    }
}

}
