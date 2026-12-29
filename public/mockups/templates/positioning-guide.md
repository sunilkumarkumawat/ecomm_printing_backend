# Mockup Positioning Guide

## How to Use Design Areas in React Native

### 1. Loading Mockup Data

```javascript
import designAreas from './design-areas.json';

const getMockupConfig = (productType, variant, view) => {
  return designAreas[productType]?.[variant]?.[view];
};
```

### 2. Positioning User Design

```javascript
const DesignOverlay = ({ userImage, productType, variant, view }) => {
  const config = getMockupConfig(productType, variant, view);
  
  if (!config) return null;
  
  return (
    <Image
      source={{ uri: userImage }}
      style={{
        position: 'absolute',
        left: config.x,
        top: config.y,
        width: config.width,
        height: config.height,
        transform: [
          { rotate: `${config.rotation}deg` }
        ],
        // Apply perspective effects based on config.perspective
        ...(config.perspective === 'curved' && {
          transform: [
            { perspective: 1000 },
            { rotateY: '15deg' }
          ]
        })
      }}
      resizeMode="contain"
    />
  );
};
```

### 3. Handling Different Perspectives

#### Flat Perspective
- Direct overlay with no transformation
- Used for front views of t-shirts and flat surfaces

#### Curved Perspective
- Apply slight rotation and perspective
- Used for mug sides and rounded surfaces

#### Cylindrical Perspective
- Wrap-around effect for mugs
- May require multiple image segments

### 4. Exclusion Areas (Mobile Cases)

```javascript
const hasExclusion = (config) => config.type === 'exclusion';

// Create mask for camera cutouts
const createMask = (exclusions) => {
  // Implementation for creating SVG mask or using react-native-svg
};
```

### 5. Color Variations

For different colored products, you can modify the mockup:

```javascript
const applyColorFilter = (baseColor) => ({
  tintColor: baseColor, // For simple color changes
  // Or use ColorMatrix for complex color adjustments
});
```

### 6. Quality Guidelines

- **Resolution**: Use @2x and @3x variants for different screen densities
- **Format**: PNG with transparency for overlays
- **Size**: Optimize for mobile (keep under 500KB per mockup)
- **Aspect Ratio**: Maintain consistent ratios across variants

### 7. Animation Support

For interactive previews:

```javascript
const AnimatedMockup = () => {
  const rotateValue = useRef(new Animated.Value(0)).current;
  
  const rotate360 = () => {
    Animated.timing(rotateValue, {
      toValue: 1,
      duration: 2000,
      useNativeDriver: true,
    }).start();
  };
  
  return (
    <Animated.View
      style={{
        transform: [{
          rotateY: rotateValue.interpolate({
            inputRange: [0, 1],
            outputRange: ['0deg', '360deg']
          })
        }]
      }}
    >
      {/* Mockup content */}
    </Animated.View>
  );
};
```

### 8. Best Practices

1. **Preload mockups** for smooth user experience
2. **Cache processed images** to avoid repeated calculations
3. **Use appropriate image compression** for different quality needs
4. **Implement fallback mockups** for unsupported combinations
5. **Test on different screen sizes** and orientations

### 9. Error Handling

```javascript
const SafeMockup = ({ productType, variant, view, userDesign }) => {
  const [mockupError, setMockupError] = useState(false);
  
  return (
    <View>
      {!mockupError ? (
        <MockupWithDesign {...props} 
          onError={() => setMockupError(true)} 
        />
      ) : (
        <FallbackMockup productType={productType} />
      )}
    </View>
  );
};
```

### 10. Performance Optimization

- Use `react-native-fast-image` for better image performance
- Implement lazy loading for mockup galleries
- Use image caching strategies
- Consider using WebP format where supported