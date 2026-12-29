import React, { useState, useRef } from 'react';
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  ScrollView,
  Alert,
  Animated,
  PanResponder,
  Dimensions
} from 'react-native';
import { launchImageLibrary } from 'react-native-image-picker';
import MockupViewer from './MockupViewer';

const { width: screenWidth } = Dimensions.get('window');

const ProductCustomizer = ({ 
  initialProduct = { type: 'tshirts', variant: 'regular-tshirt' },
  onSaveDesign 
}) => {
  const [selectedProduct, setSelectedProduct] = useState(initialProduct);
  const [userDesign, setUserDesign] = useState(null);
  const [designPosition, setDesignPosition] = useState({ x: 0, y: 0 });
  const [designScale, setDesignScale] = useState(1);
  const [isEditMode, setIsEditMode] = useState(false);

  // Animation values
  const pan = useRef(new Animated.ValueXY()).current;
  const scale = useRef(new Animated.Value(1)).current;

  // Product categories and variants
  const productCategories = {
    tshirts: {
      name: 'T-Shirts',
      variants: [
        { id: 'regular-tshirt', name: 'Regular T-Shirt', price: 599 },
        { id: 'polo-shirt', name: 'Polo Shirt', price: 799 },
        { id: 'hoodie', name: 'Hoodie', price: 1299 }
      ]
    },
    cups: {
      name: 'Mugs',
      variants: [
        { id: 'ceramic-mug', name: 'Ceramic Mug', price: 299 },
        { id: 'travel-mug', name: 'Travel Mug', price: 599 },
        { id: 'magic-mug', name: 'Magic Mug', price: 499 }
      ]
    },
    'mobile-cases': {
      name: 'Mobile Cases',
      variants: [
        { id: 'iphone-case', name: 'iPhone Case', price: 1299 },
        { id: 'samsung-case', name: 'Samsung Case', price: 1199 },
        { id: 'generic-case', name: 'Universal Case', price: 999 }
      ]
    }
  };

  // Pan responder for design manipulation
  const panResponder = useRef(
    PanResponder.create({
      onMoveShouldSetPanResponder: () => isEditMode,
      onPanResponderGrant: () => {
        pan.setOffset({
          x: pan.x._value,
          y: pan.y._value,
        });
      },
      onPanResponderMove: Animated.event(
        [null, { dx: pan.x, dy: pan.y }],
        { useNativeDriver: false }
      ),
      onPanResponderRelease: () => {
        pan.flattenOffset();
      },
    })
  ).current;

  // Handle image selection
  const selectImage = () => {
    const options = {
      mediaType: 'photo',
      includeBase64: false,
      maxHeight: 2000,
      maxWidth: 2000,
      quality: 0.8,
    };

    launchImageLibrary(options, (response) => {
      if (response.didCancel || response.error) {
        return;
      }

      if (response.assets && response.assets[0]) {
        setUserDesign(response.assets[0].uri);
        setIsEditMode(true);
      }
    });
  };

  // Handle product selection
  const selectProduct = (type, variant) => {
    setSelectedProduct({ type, variant });
  };

  // Save design configuration
  const saveDesign = () => {
    if (!userDesign) {
      Alert.alert('Error', 'Please select a design first');
      return;
    }

    const designConfig = {
      product: selectedProduct,
      design: userDesign,
      position: designPosition,
      scale: designScale,
      timestamp: new Date().toISOString()
    };

    onSaveDesign?.(designConfig);
    Alert.alert('Success', 'Design saved successfully!');
  };

  // Reset design
  const resetDesign = () => {
    setUserDesign(null);
    setDesignPosition({ x: 0, y: 0 });
    setDesignScale(1);
    setIsEditMode(false);
    pan.setValue({ x: 0, y: 0 });
    scale.setValue(1);
  };

  // Get current product info
  const getCurrentProduct = () => {
    const category = productCategories[selectedProduct.type];
    const variant = category?.variants.find(v => v.id === selectedProduct.variant);
    return { category, variant };
  };

  const { category, variant } = getCurrentProduct();

  return (
    <View style={styles.container}>
      {/* Header */}
      <View style={styles.header}>
        <Text style={styles.headerTitle}>Product Customizer</Text>
        <TouchableOpacity 
          style={styles.editButton}
          onPress={() => setIsEditMode(!isEditMode)}
        >
          <Text style={styles.editButtonText}>
            {isEditMode ? 'Done' : 'Edit'}
          </Text>
        </TouchableOpacity>
      </View>

      {/* Product Selector */}
      <ScrollView 
        horizontal 
        showsHorizontalScrollIndicator={false}
        style={styles.productSelector}
        contentContainerStyle={styles.productSelectorContent}
      >
        {Object.entries(productCategories).map(([type, categoryData]) => (
          <View key={type} style={styles.categoryContainer}>
            <Text style={styles.categoryTitle}>{categoryData.name}</Text>
            {categoryData.variants.map((variantData) => (
              <TouchableOpacity
                key={variantData.id}
                style={[
                  styles.productButton,
                  selectedProduct.type === type && 
                  selectedProduct.variant === variantData.id && 
                  styles.selectedProductButton
                ]}
                onPress={() => selectProduct(type, variantData.id)}
              >
                <Text style={[
                  styles.productButtonText,
                  selectedProduct.type === type && 
                  selectedProduct.variant === variantData.id && 
                  styles.selectedProductButtonText
                ]}>
                  {variantData.name}
                </Text>
                <Text style={styles.priceText}>₹{variantData.price}</Text>
              </TouchableOpacity>
            ))}
          </View>
        ))}
      </ScrollView>

      {/* Mockup Viewer */}
      <View style={styles.mockupSection}>
        <MockupViewer
          productType={selectedProduct.type}
          variant={selectedProduct.variant}
          userDesign={userDesign}
          onDesignChange={setUserDesign}
        />
        
        {/* Edit Mode Overlay */}
        {isEditMode && userDesign && (
          <View style={styles.editOverlay}>
            <Text style={styles.editInstructions}>
              Drag to move • Pinch to resize
            </Text>
          </View>
        )}
      </View>

      {/* Action Buttons */}
      <View style={styles.actionButtons}>
        <TouchableOpacity 
          style={styles.selectImageButton}
          onPress={selectImage}
        >
          <Text style={styles.buttonText}>
            {userDesign ? 'Change Design' : 'Select Design'}
          </Text>
        </TouchableOpacity>

        {userDesign && (
          <>
            <TouchableOpacity 
              style={styles.resetButton}
              onPress={resetDesign}
            >
              <Text style={styles.buttonText}>Reset</Text>
            </TouchableOpacity>

            <TouchableOpacity 
              style={styles.saveButton}
              onPress={saveDesign}
            >
              <Text style={styles.buttonText}>Save Design</Text>
            </TouchableOpacity>
          </>
        )}
      </View>

      {/* Product Info */}
      {variant && (
        <View style={styles.productInfo}>
          <Text style={styles.productName}>{variant.name}</Text>
          <Text style={styles.productPrice}>₹{variant.price}</Text>
          <Text style={styles.productDescription}>
            Customize this {category.name.toLowerCase().slice(0, -1)} with your own design
          </Text>
        </View>
      )}
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    padding: 20,
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e0e0e0',
  },
  headerTitle: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#333',
  },
  editButton: {
    paddingHorizontal: 15,
    paddingVertical: 8,
    backgroundColor: '#007AFF',
    borderRadius: 15,
  },
  editButtonText: {
    color: '#fff',
    fontSize: 14,
    fontWeight: '500',
  },
  productSelector: {
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e0e0e0',
  },
  productSelectorContent: {
    padding: 15,
  },
  categoryContainer: {
    marginRight: 20,
  },
  categoryTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 10,
  },
  productButton: {
    paddingHorizontal: 15,
    paddingVertical: 10,
    backgroundColor: '#f0f0f0',
    borderRadius: 8,
    marginBottom: 8,
    minWidth: 120,
  },
  selectedProductButton: {
    backgroundColor: '#007AFF',
  },
  productButtonText: {
    fontSize: 14,
    color: '#666',
    fontWeight: '500',
  },
  selectedProductButtonText: {
    color: '#fff',
  },
  priceText: {
    fontSize: 12,
    color: '#999',
    marginTop: 2,
  },
  mockupSection: {
    flex: 1,
    position: 'relative',
  },
  editOverlay: {
    position: 'absolute',
    top: 20,
    left: 20,
    right: 20,
    backgroundColor: 'rgba(0, 0, 0, 0.7)',
    padding: 10,
    borderRadius: 8,
  },
  editInstructions: {
    color: '#fff',
    textAlign: 'center',
    fontSize: 14,
  },
  actionButtons: {
    flexDirection: 'row',
    padding: 20,
    backgroundColor: '#fff',
    borderTopWidth: 1,
    borderTopColor: '#e0e0e0',
  },
  selectImageButton: {
    flex: 1,
    backgroundColor: '#007AFF',
    paddingVertical: 15,
    borderRadius: 8,
    marginRight: 10,
  },
  resetButton: {
    backgroundColor: '#FF3B30',
    paddingHorizontal: 20,
    paddingVertical: 15,
    borderRadius: 8,
    marginRight: 10,
  },
  saveButton: {
    backgroundColor: '#34C759',
    paddingHorizontal: 20,
    paddingVertical: 15,
    borderRadius: 8,
  },
  buttonText: {
    color: '#fff',
    textAlign: 'center',
    fontSize: 16,
    fontWeight: '600',
  },
  productInfo: {
    backgroundColor: '#fff',
    padding: 20,
    borderTopWidth: 1,
    borderTopColor: '#e0e0e0',
  },
  productName: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 5,
  },
  productPrice: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#007AFF',
    marginBottom: 10,
  },
  productDescription: {
    fontSize: 14,
    color: '#666',
    lineHeight: 20,
  },
});

export default ProductCustomizer;