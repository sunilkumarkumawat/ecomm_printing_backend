# Product Mockup Variants System

## Overview
This system allows users to select multiple product variants (colors) and sizes with quantities when saving mockup designs. The selected variants are stored in the `product_mockup_variants` table for later use during order creation.

## Database Structure

### Table: `product_mockup_variants`
```sql
- id (Primary Key)
- mockup_id (String) - Unique identifier for the mockup batch
- product_id (Integer) - Reference to the product
- variation_id (Integer, Nullable) - Reference to product variation
- variant_name (String) - Color name like "Red", "Blue"
- variant_color_hex (String, Nullable) - Color hex code
- size (String) - Size like "S", "M", "L", "XL"
- quantity (Integer) - Quantity for this size
- created_at, updated_at (Timestamps)
```

## Frontend Usage

### 1. Variant Selection Interface
The mockup editor now includes:
- **Variant Categories**: Grouped by color with expandable sections
- **Size Selection**: Checkboxes for each available size
- **Quantity Input**: Number input for each selected size
- **Select All Options**: 
  - Global "Select All" and "Clear All" buttons
  - Individual "Select All Sizes" checkbox per variant
- **Real-time Summary**: Shows selected items and total quantities

### 2. JavaScript Data Structure
```javascript
selectedVariants = {
  "Red": {
    "variantId": "variant_1",
    "sizes": {
      "S": { "sizeId": "variant_1_S", "quantity": 2 },
      "M": { "sizeId": "variant_1_M", "quantity": 1 },
      "L": { "sizeId": "variant_1_L", "quantity": 3 }
    }
  },
  "Blue": {
    "variantId": "variant_2", 
    "sizes": {
      "M": { "sizeId": "variant_2_M", "quantity": 1 }
    }
  }
}
```

### 3. Save Functionality
When saving designs, the system sends:
```javascript
{
  product_id: 123,
  user_id: 456,
  selected_variants: selectedVariants,
  total_quantity: getTotalQuantity(),
  mockups: [...] // Existing mockup data
}
```

## Backend Implementation

### 1. Controller Method: `saveMockupImages()`
- Handles both multiple mockups and single mockup cases
- Saves variant data to `product_mockup_variants` table
- Returns mockup_id for reference

### 2. Controller Method: `getMockupVariants($mockupId)`
- Retrieves saved variants for a specific mockup
- Groups variants by color with size details
- Returns structured data for frontend consumption

### 3. Model: `ProductMockupVariant`
- Fillable fields for mass assignment
- Relationships to Product model
- Proper casting for integer fields

## API Endpoints

### Save Mockup with Variants
```
POST /save-mockup-design
Content-Type: application/json

{
  "product_id": 123,
  "user_id": 456,
  "selected_variants": {...},
  "total_quantity": 7,
  "mockups": [...]
}
```

### Get Mockup Variants
```
GET /mockup-variants/{mockupId}

Response:
{
  "success": true,
  "data": {
    "Red": {
      "variant_name": "Red",
      "variant_color_hex": "#ff0000",
      "variation_id": 1,
      "sizes": [
        {"size": "S", "quantity": 2},
        {"size": "M", "quantity": 1}
      ],
      "total_quantity": 3
    }
  },
  "total_variants": 2,
  "total_items": 7
}
```

## Usage in Order Creation

The saved variants can be retrieved using the mockup_id and used to:
1. **Pre-populate Order Items**: Create order items based on selected variants and quantities
2. **Inventory Management**: Check stock availability for selected sizes
3. **Pricing Calculation**: Calculate total price based on quantities
4. **Order Validation**: Ensure selected variants are still available

### Example Usage:
```php
// Get variants for a mockup
$variants = ProductMockupVariant::where('mockup_id', $mockupId)->get();

// Create order items
foreach ($variants as $variant) {
    OrderItem::create([
        'order_id' => $orderId,
        'product_id' => $variant->product_id,
        'variant_id' => $variant->variation_id,
        'size' => $variant->size,
        'quantity' => $variant->quantity,
        'price' => $productPrice
    ]);
}
```

## Features

### User Experience
- ✅ **Multi-variant Selection**: Select multiple colors and sizes
- ✅ **Quantity Management**: Set quantities for each size
- ✅ **Visual Feedback**: Color dots, selected states, real-time summary
- ✅ **Bulk Actions**: Select all or clear all with one click
- ✅ **Smart Dependencies**: Selecting sizes automatically enables variants
- ✅ **Three-state Checkboxes**: Clear indication of partial selections

### Technical Features
- ✅ **Database Storage**: Persistent storage of variant selections
- ✅ **API Integration**: RESTful endpoints for data management
- ✅ **Error Handling**: Comprehensive error handling and validation
- ✅ **Scalable Design**: Supports unlimited variants and sizes
- ✅ **Order Integration Ready**: Structured for easy order creation

## Future Enhancements

1. **Stock Validation**: Check inventory before allowing selection
2. **Price Display**: Show individual and total prices
3. **Variant Images**: Display variant-specific product images
4. **Bulk Import**: Import variant selections from CSV/Excel
5. **Analytics**: Track popular variant combinations