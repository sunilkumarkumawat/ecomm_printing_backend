import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  StyleSheet,
  SafeAreaView,
  StatusBar,
  Alert,
  ActivityIndicator,
} from 'react-native';
import ProductCustomizer from './ProductCustomizer';
import MockupViewer from './MockupViewer';
import apiService from './ApiService';

const App = () => {
  const [isLoading, setIsLoading] = useState(true);
  const [user, setUser] = useState(null);
  const [products, setProducts] = useState([]);
  const [currentScreen, setCurrentScreen] = useState('customizer'); // 'customizer' | 'viewer'

  useEffect(() => {
    initializeApp();
  }, []);

  const initializeApp = async () => {
    try {
      setIsLoading(true);
      
      // Initialize API service
      await apiService.init();
      
      // Load initial data
      await loadProducts();
      
      // Check if user is logged in
      try {
        const profile = await apiService.getProfile();
        setUser(profile);
      } catch (error) {
        // User not logged in, that's okay
        console.log('User not logged in');
      }
      
    } catch (error) {
      console.error('App initialization failed:', error);
      Alert.alert('Error', 'Failed to initialize app. Please try again.');
    } finally {
      setIsLoading(false);
    }
  };

  const loadProducts = async () => {
    try {
      const response = await apiService.getProducts({
        status: 1, // Only active products
        limit: 50,
      });
      setProducts(response.data || response);
    } catch (error) {
      console.error('Failed to load products:', error);
      Alert.alert('Error', 'Failed to load products');
    }
  };

  const handleSaveDesign = async (designConfig) => {
    try {
      setIsLoading(true);
      
      // Upload the design image first
      const uploadResponse = await apiService.uploadImage(
        designConfig.design,
        'custom-designs'
      );
      
      // Create custom product with the uploaded design
      const customProductData = {
        base_product_id: getProductId(designConfig.product),
        design_url: uploadResponse.url,
        design_position: designConfig.position,
        design_scale: designConfig.scale,
        custom_product: 'yes',
        name: `Custom ${designConfig.product.variant.replace('-', ' ')}`,
        price: getProductPrice(designConfig.product) + 100, // Add customization fee
      };
      
      const customProduct = await apiService.createCustomProduct(customProductData);
      
      Alert.alert(
        'Success',
        'Your custom design has been saved!',
        [
          {
            text: 'Add to Cart',
            onPress: () => addToCart(customProduct.id),
          },
          {
            text: 'OK',
            style: 'default',
          },
        ]
      );
      
      // Track the event for analytics
      await apiService.trackEvent('custom_design_created', {
        product_type: designConfig.product.type,
        product_variant: designConfig.product.variant,
      });
      
    } catch (error) {
      console.error('Failed to save design:', error);
      Alert.alert('Error', 'Failed to save your design. Please try again.');
    } finally {
      setIsLoading(false);
    }
  };

  const addToCart = async (productId, quantity = 1) => {
    try {
      if (!user) {
        Alert.alert('Login Required', 'Please login to add items to cart');
        return;
      }
      
      await apiService.addToCart(productId, quantity);
      Alert.alert('Success', 'Item added to cart!');
      
      // Track the event
      await apiService.trackEvent('add_to_cart', {
        product_id: productId,
        quantity,
      });
      
    } catch (error) {
      console.error('Failed to add to cart:', error);
      Alert.alert('Error', 'Failed to add item to cart');
    }
  };

  const getProductId = (product) => {
    // Find the product ID based on type and variant
    const foundProduct = products.find(p => 
      p.type === product.type && 
      p.name.toLowerCase().includes(product.variant.replace('-', ' '))
    );
    return foundProduct?.id || 1;
  };

  const getProductPrice = (product) => {
    // Get base price for the product
    const priceMap = {
      'tshirts': {
        'regular-tshirt': 599,
        'polo-shirt': 799,
        'hoodie': 1299,
      },
      'cups': {
        'ceramic-mug': 299,
        'travel-mug': 599,
        'magic-mug': 499,
      },
      'mobile-cases': {
        'iphone-case': 1299,
        'samsung-case': 1199,
        'generic-case': 999,
      },
    };
    
    return priceMap[product.type]?.[product.variant] || 599;
  };

  if (isLoading) {
    return (
      <SafeAreaView style={styles.loadingContainer}>
        <StatusBar barStyle="dark-content" backgroundColor="#f5f5f5" />
        <ActivityIndicator size="large" color="#007AFF" />
        <Text style={styles.loadingText}>Loading...</Text>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.container}>
      <StatusBar barStyle="dark-content" backgroundColor="#f5f5f5" />
      
      {currentScreen === 'customizer' ? (
        <ProductCustomizer
          initialProduct={{ type: 'tshirts', variant: 'regular-tshirt' }}
          onSaveDesign={handleSaveDesign}
        />
      ) : (
        <MockupViewer
          productType="tshirts"
          variant="regular-tshirt"
          userDesign={null}
        />
      )}
      
      {/* You can add navigation here */}
    </SafeAreaView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  loadingContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#f5f5f5',
  },
  loadingText: {
    marginTop: 10,
    fontSize: 16,
    color: '#666',
  },
});

export default App;