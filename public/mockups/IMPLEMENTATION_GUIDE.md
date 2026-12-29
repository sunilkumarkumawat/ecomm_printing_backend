# React Native Mockup Implementation Guide

This guide explains how to implement the mockup system in your React Native app for custom product visualization.

## 📁 File Structure

```
your-react-native-app/
├── src/
│   ├── components/
│   │   ├── MockupViewer.js
│   │   ├── ProductCustomizer.js
│   │   └── DesignOverlay.js
│   ├── services/
│   │   ├── ApiService.js
│   │   └── MockupService.js
│   ├── assets/
│   │   ├── mockups/
│   │   │   ├── cups/
│   │   │   ├── tshirts/
│   │   │   └── mobile-cases/
│   │   └── templates/
│   │       └── design-areas.json
│   └── utils/
│       ├── imageUtils.js
│       └── mockupUtils.js
```

## 🚀 Installation

### Required Dependencies

```bash
npm install react-native-fast-image
npm install react-native-image-picker
npm install @react-native-async-storage/async-storage
npm install react-native-svg
npm install react-native-gesture-handler
```

### iOS Setup (if using image picker)

Add to `ios/YourApp/Info.plist`:

```xml
<key>NSCameraUsageDescription</key>
<string>This app needs access to camera to take photos for custom designs</string>
<key>NSPhotoLibraryUsageDescription</key>
<string>This app needs access to photo library to select images for custom designs</string>
```

### Android Setup

Add to `android/app/src/main/AndroidManifest.xml`:

```xml
<uses-permission android:name="android.permission.CAMERA" />
<uses-permission android:name="android.permission.WRITE_EXTERNAL_STORAGE" />
```

## 🎨 Mockup Assets

### 1. Create Mockup Images

Create high-quality mockup images for each product:

**T-Shirts:**
- `tshirt-front-male.png` (600x800px)
- `tshirt-back-male.png` (600x800px)
- `tshirt-front-female.png` (600x800px)
- `polo-shirt-front.png` (600x800px)
- `hoodie-front.png` (600x800px)

**Mugs:**
- `ceramic-mug-front.png` (500x600px)
- `ceramic-mug-side.png` (500x600px)
- `travel-mug-front.png` (400x700px)
- `magic-mug-transform.png` (500x600px)

**Mobile Cases:**
- `iphone-case-clear.png` (300x600px)
- `samsung-case-clear.png` (320x640px)
- `generic-case-clear.png` (300x600px)

### 2. Design Areas Configuration

Update `design-areas.json` with precise coordinates for each mockup:

```json
{
  "tshirts": {
    "regular-tshirt": {
      "front": {
        "x": 180,
        "y": 150,
        "width": 240,
        "height": 280,
        "rotation": 0,
        "perspective": "flat"
      }
    }
  }
}
```

## 🔧 Implementation Steps

### Step 1: Setup API Service

```javascript
// services/ApiService.js
import ApiService from './ApiService';

// Initialize in your app
const api = new ApiService();
await api.init();
```

### Step 2: Implement MockupViewer Component

```javascript
// components/MockupViewer.js
import MockupViewer from './MockupViewer';

const MyComponent = () => {
  return (
    <MockupViewer
      productType="tshirts"
      variant="regular-tshirt"
      userDesign="https://example.com/user-design.jpg"
    />
  );
};
```

### Step 3: Implement Product Customizer

```javascript
// components/ProductCustomizer.js
import ProductCustomizer from './ProductCustomizer';

const CustomizerScreen = () => {
  const handleSaveDesign = async (designConfig) => {
    // Save to backend
    const result = await api.createCustomProduct(designConfig);
    console.log('Design saved:', result);
  };

  return (
    <ProductCustomizer
      initialProduct={{ type: 'tshirts', variant: 'regular-tshirt' }}
      onSaveDesign={handleSaveDesign}
    />
  );
};
```

### Step 4: Handle Image Upload

```javascript
// utils/imageUtils.js
export const uploadDesignImage = async (imageUri) => {
  const formData = new FormData();
  formData.append('design', {
    uri: imageUri,
    type: 'image/jpeg',
    name: 'design.jpg',
  });

  const response = await fetch('YOUR_API_ENDPOINT/upload', {
    method: 'POST',
    body: formData,
    headers: {
      'Content-Type': 'multipart/form-data',
    },
  });

  return response.json();
};
```

## 🎯 Advanced Features

### 1. Real-time Preview

```javascript
const RealTimePreview = ({ userDesign, productConfig }) => {
  const [previewImage, setPreviewImage] = useState(null);

  useEffect(() => {
    if (userDesign && productConfig) {
      generatePreview(userDesign, productConfig)
        .then(setPreviewImage);
    }
  }, [userDesign, productConfig]);

  return (
    <Image source={{ uri: previewImage }} style={styles.preview} />
  );
};
```

### 2. Design Manipulation

```javascript
const DesignEditor = ({ design, onUpdate }) => {
  const [position, setPosition] = useState({ x: 0, y: 0 });
  const [scale, setScale] = useState(1);
  const [rotation, setRotation] = useState(0);

  const panResponder = PanResponder.create({
    onPanResponderMove: (evt, gestureState) => {
      setPosition({
        x: gestureState.dx,
        y: gestureState.dy,
      });
    },
  });

  return (
    <View {...panResponder.panHandlers}>
      <Animated.Image
        source={{ uri: design }}
        style={{
          transform: [
            { translateX: position.x },
            { translateY: position.y },
            { scale },
            { rotate: `${rotation}deg` },
          ],
        }}
      />
    </View>
  );
};
```

### 3. Color Customization

```javascript
const ColorCustomizer = ({ baseColor, onColorChange }) => {
  const colors = ['#FF0000', '#00FF00', '#0000FF', '#FFFF00'];

  return (
    <View style={styles.colorPicker}>
      {colors.map(color => (
        <TouchableOpacity
          key={color}
          style={[styles.colorOption, { backgroundColor: color }]}
          onPress={() => onColorChange(color)}
        />
      ))}
    </View>
  );
};
```

## 📱 Integration with Laravel Backend

### 1. API Endpoints

Ensure your Laravel backend has these endpoints:

```php
// routes/api.php
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/custom-products', [ProductController::class, 'createCustom']);
    Route::post('/upload/design', [UploadController::class, 'uploadDesign']);
    Route::get('/mockups/config/{type}/{variant}', [MockupController::class, 'getConfig']);
});
```

### 2. Custom Product Model

```php
// app/Models/CustomProduct.php
class CustomProduct extends Model
{
    protected $fillable = [
        'user_id',
        'base_product_id',
        'design_url',
        'design_position',
        'design_scale',
        'design_rotation',
        'custom_options',
        'price',
        'status'
    ];

    protected $casts = [
        'design_position' => 'array',
        'custom_options' => 'array'
    ];
}
```

### 3. Upload Controller

```php
// app/Http/Controllers/UploadController.php
class UploadController extends Controller
{
    public function uploadDesign(Request $request)
    {
        $request->validate([
            'design' => 'required|image|max:5120', // 5MB max
        ]);

        $path = $request->file('design')->store('designs', 'public');
        
        return response()->json([
            'url' => Storage::url($path),
            'path' => $path
        ]);
    }
}
```

## 🔍 Testing

### Unit Tests

```javascript
// __tests__/MockupViewer.test.js
import { render } from '@testing-library/react-native';
import MockupViewer from '../src/components/MockupViewer';

describe('MockupViewer', () => {
  it('renders correctly', () => {
    const { getByTestId } = render(
      <MockupViewer
        productType="tshirts"
        variant="regular-tshirt"
        userDesign="test-design.jpg"
      />
    );
    
    expect(getByTestId('mockup-container')).toBeTruthy();
  });
});
```

### Integration Tests

```javascript
// __tests__/ProductCustomizer.test.js
import { render, fireEvent } from '@testing-library/react-native';
import ProductCustomizer from '../src/components/ProductCustomizer';

describe('ProductCustomizer', () => {
  it('handles design upload', async () => {
    const mockSaveDesign = jest.fn();
    const { getByText } = render(
      <ProductCustomizer onSaveDesign={mockSaveDesign} />
    );
    
    fireEvent.press(getByText('Select Design'));
    // Test image picker functionality
  });
});
```

## 🚀 Performance Optimization

### 1. Image Caching

```javascript
// utils/imageCache.js
import FastImage from 'react-native-fast-image';

export const preloadImages = (imageUrls) => {
  FastImage.preload(
    imageUrls.map(url => ({ uri: url, priority: FastImage.priority.normal }))
  );
};
```

### 2. Lazy Loading

```javascript
const LazyMockup = ({ productType, variant, userDesign }) => {
  const [isVisible, setIsVisible] = useState(false);

  return (
    <View onLayout={() => setIsVisible(true)}>
      {isVisible && (
        <MockupViewer
          productType={productType}
          variant={variant}
          userDesign={userDesign}
        />
      )}
    </View>
  );
};
```

### 3. Memory Management

```javascript
// Clean up resources when component unmounts
useEffect(() => {
  return () => {
    // Clear image cache
    FastImage.clearMemoryCache();
    // Cancel any pending requests
    cancelPendingRequests();
  };
}, []);
```

## 📊 Analytics & Tracking

```javascript
// Track user interactions
const trackDesignEvent = (eventName, properties) => {
  analytics.track(eventName, {
    ...properties,
    timestamp: new Date().toISOString(),
    user_id: user?.id,
  });
};

// Usage
trackDesignEvent('design_uploaded', {
  product_type: 'tshirts',
  design_size: imageSize,
});
```

## 🔒 Security Considerations

1. **Image Validation**: Validate uploaded images on both client and server
2. **File Size Limits**: Implement reasonable file size limits
3. **Content Filtering**: Check for inappropriate content
4. **Rate Limiting**: Prevent abuse of upload endpoints
5. **Authentication**: Ensure proper user authentication for custom products

## 📝 Troubleshooting

### Common Issues

1. **Images not loading**: Check file paths and permissions
2. **Design positioning incorrect**: Verify design-areas.json coordinates
3. **Upload failures**: Check network connectivity and file formats
4. **Performance issues**: Implement image optimization and caching

### Debug Mode

```javascript
const DEBUG_MODE = __DEV__;

if (DEBUG_MODE) {
  console.log('Mockup config:', mockupConfig);
  console.log('Design position:', designPosition);
}
```

This implementation guide provides a complete foundation for integrating mockup functionality into your React Native app with your Laravel backend.