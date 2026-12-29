# getMockupDetails API - Updated Response Format

## Endpoint
```
POST /api/getMockupDetails
```

## Request Body
```json
{
  "mockup_id": "mockup_696fb3f6b6ebe9.88459770"
}
```

## Updated Response Format

### Success Response
```json
{
  "status": true,
  "message": "Mockup details retrieved successfully",
  "data": {
    "mockup_id": "mockup_696fb3f6b6ebe9.88459770",
    "product": {
      "product_id": 28,
      "product_name": "Custom T-Shirt",
      "price": 25.99,
      "discount_price": 19.99,
      "description": "High quality custom t-shirt"
    },
    "images": [
      "http://localhost/custom_images/mockup_149_1642678945.png",
      "http://localhost/custom_images/mockup_150_1642678946.png"
    ],
    "images_count": 2,
    "variants": [
      {
        "variant_name": "Red",
        "variant_color_hex": "#ff0000",
        "variation_id": 149,
        "sizes": [
          {
            "size": "S",
            "quantity": 2
          },
          {
            "size": "M",
            "quantity": 1
          },
          {
            "size": "L",
            "quantity": 3
          }
        ],
        "total_quantity": 6
      },
      {
        "variant_name": "Blue",
        "variant_color_hex": "#0000ff",
        "variation_id": 150,
        "sizes": [
          {
            "size": "M",
            "quantity": 1
          },
          {
            "size": "L",
            "quantity": 2
          }
        ],
        "total_quantity": 3
      }
    ],
    "variants_summary": {
      "total_variants": 2,
      "total_items": 9,
      "has_variants": true
    },
    "metadata": {
      "created_at": "2026-01-20T16:57:26.000000Z",
      "is_ready_for_order": true
    }
  }
}
```

### Error Response (No Mockup Found)
```json
{
  "status": false,
  "message": "No mockups found for this ID"
}
```

### Error Response (Missing Mockup ID)
```json
{
  "status": false,
  "message": "Mockup ID is required"
}
```

## Response Fields Explanation

### Root Level
- `status` (boolean): Success/failure status
- `message` (string): Response message
- `data` (object): Main response data

### Data Object
- `mockup_id` (string): The requested mockup ID
- `product` (object|null): Product information (if variants exist)
- `images` (array): Array of mockup image URLs
- `images_count` (integer): Number of mockup images
- `variants` (array): Array of selected variants with sizes
- `variants_summary` (object): Summary of variant data
- `metadata` (object): Additional metadata

### Product Object
- `product_id` (integer): Product ID
- `product_name` (string): Product name
- `price` (float): Original price
- `discount_price` (float|null): Discounted price
- `description` (string|null): Product description

### Variant Object
- `variant_name` (string): Color/variant name (e.g., "Red", "Blue")
- `variant_color_hex` (string|null): Hex color code
- `variation_id` (integer|null): Database variation ID
- `sizes` (array): Array of selected sizes with quantities
- `total_quantity` (integer): Total quantity for this variant

### Size Object
- `size` (string): Size name (e.g., "S", "M", "L", "XL")
- `quantity` (integer): Quantity for this size

### Variants Summary
- `total_variants` (integer): Number of different variants/colors
- `total_items` (integer): Total quantity across all variants and sizes
- `has_variants` (boolean): Whether any variants are selected

### Metadata
- `created_at` (string|null): Timestamp when variants were created
- `is_ready_for_order` (boolean): Whether mockup has both images and variants

## Usage Examples

### For Order Creation
```javascript
// Check if mockup is ready for order
if (response.data.metadata.is_ready_for_order) {
  // Create order items from variants
  response.data.variants.forEach(variant => {
    variant.sizes.forEach(size => {
      createOrderItem({
        product_id: response.data.product.product_id,
        variation_id: variant.variation_id,
        size: size.size,
        quantity: size.quantity,
        mockup_id: response.data.mockup_id
      });
    });
  });
}
```

### For Display in UI
```javascript
// Display variant summary
const summary = response.data.variants_summary;
console.log(`${summary.total_variants} variants, ${summary.total_items} total items`);

// Display each variant
response.data.variants.forEach(variant => {
  console.log(`${variant.variant_name}: ${variant.total_quantity} items`);
  variant.sizes.forEach(size => {
    console.log(`  ${size.size}: ${size.quantity}`);
  });
});
```

### For Inventory Check
```javascript
// Check stock for each variant/size combination
response.data.variants.forEach(variant => {
  variant.sizes.forEach(size => {
    checkStock(variant.variation_id, size.size, size.quantity);
  });
});
```

## Backward Compatibility

The API maintains backward compatibility:
- Original `images` and `images_count` fields are preserved
- New fields are added without breaking existing functionality
- If no variants exist, `variants` will be an empty array
- `product` will be `null` if no variants exist

## Changes Made

### Added Fields
- `product`: Product information
- `variants`: Detailed variant and size data
- `variants_summary`: Summary statistics
- `metadata`: Additional metadata including creation time and order readiness

### Enhanced Data
- Grouped variants by color/name
- Calculated totals and summaries
- Added product context
- Included order readiness indicator

This enhanced API response provides all the information needed for order creation, inventory management, and user interface display.