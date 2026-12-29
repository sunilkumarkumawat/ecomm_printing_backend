import React, { useState, useEffect } from 'react';
import {
  View,
  Image,
  StyleSheet,
  Dimensions,
  TouchableOpacity,
  Text,
  ScrollView,
  Alert
} from 'react-native';
import FastImage from 'react-native-fast-image';

// Import the design areas configuration
import designAreas from '../templates/design-areas.json';

const { width: screenWidth, height: screenHeight } = Dimensions.get('window');

const MockupViewer = ({ 
  productType = 'tshirts', 
  variant = 'regular-tshirt', 
  userDesign = null,
  onDesignChange 
}) => {
  const [currentView, setCurrentView] = useState('front');
  const [mockupLoaded, setMockupLoaded] = useState(false);
  const [designLoaded, setDesignLoaded] = useState(false);

  // Get available views for the current product
  const getAvailableViews = () => {
    const config = designAreas[productType]?.[variant];
    return config ? Object.keys(config) : ['front'];
  };

  // Get mockup image path
  const getMockupPath = () => {
    const basePath = `../mockups/${productType}/`;
    const fileName = `${variant}-${currentView}.png`;
    return basePath + fileName;
  };

  // Get design area configuration
  const getDesignConfig = () => {
    return designAreas[productType]?.[variant]?.[currentView];
  };

  // Calculate responsive dimensions
  const getResponsiveDimensions = () => {
    const baseWidth = 400; // Base mockup width
    const scale = (screenWidth * 0.9) / baseWidth;
    return {
      scale,
      mockupWidth: baseWidth * scale,
      mockupHeight: 500 * scale
    };
  };

  const { scale, mockupWidth, mockupHeight } = getResponsiveDimensions();
  const designConfig = getDesignConfig();
  const availableViews = getAvailableViews();

  return (
    <View style={styles.container}>
      {/* View Selector */}
      <ScrollView 
        horizontal 
        showsHorizontalScrollIndicator={false}
        style={styles.viewSelector}
        contentContainerStyle={styles.viewSelectorContent}
      >
        {availableViews.map((view) => (
          <TouchableOpacity
            key={view}
            style={[
              styles.viewButton,
              currentView === view && styles.activeViewButton
            ]}
            onPress={() => setCurrentView(view)}
          >
            <Text style={[
              styles.viewButtonText,
              currentView === view && styles.activeViewButtonText
            ]}>
              {view.charAt(0).toUpperCase() + view.slice(1)}
            </Text>
          </TouchableOpacity>
        ))}
      </ScrollView>

      {/* Mockup Display */}
      <View style={styles.mockupContainer}>
        <View style={[styles.mockupWrapper, { width: mockupWidth, height: mockupHeight }]}>
          {/* Base Mockup */}
          <FastImage
            source={{ uri: getMockupPath() }}
            style={styles.mockupImage}
            onLoad={() => setMockupLoaded(true)}
            onError={(error) => {
              console.warn('Mockup load error:', error);
              Alert.alert('Error', 'Failed to load mockup image');
            }}
            resizeMode={FastImage.resizeMode.contain}
          />

          {/* User Design Overlay */}
          {userDesign && designConfig && mockupLoaded && (
            <DesignOverlay
              userDesign={userDesign}
              config={designConfig}
              scale={scale}
              onLoad={() => setDesignLoaded(true)}
            />
          )}

          {/* Loading Indicator */}
          {!mockupLoaded && (
            <View style={styles.loadingContainer}>
              <Text style={styles.loadingText}>Loading mockup...</Text>
            </View>
          )}
        </View>
      </View>

      {/* Product Info */}
      <View style={styles.infoContainer}>
        <Text style={styles.productTitle}>
          {variant.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}
        </Text>
        <Text style={styles.viewInfo}>
          Current View: {currentView.charAt(0).toUpperCase() + currentView.slice(1)}
        </Text>
        {designConfig && (
          <Text style={styles.designInfo}>
            Design Area: {designConfig.width} × {designConfig.height}px
          </Text>
        )}
      </View>
    </View>
  );
};

// Component for rendering user design with proper positioning
const DesignOverlay = ({ userDesign, config, scale, onLoad }) => {
  const [imageError, setImageError] = useState(false);

  if (!config || imageError) return null;

  const overlayStyle = {
    position: 'absolute',
    left: config.x * scale,
    top: config.y * scale,
    width: config.width * scale,
    height: config.height * scale,
    transform: [
      { rotate: `${config.rotation || 0}deg` }
    ]
  };

  // Apply perspective effects
  if (config.perspective === 'curved') {
    overlayStyle.transform.push({ perspective: 1000 });
    overlayStyle.transform.push({ rotateY: '15deg' });
  } else if (config.perspective === 'cylindrical') {
    overlayStyle.transform.push({ perspective: 1000 });
    overlayStyle.transform.push({ rotateY: '25deg' });
    overlayStyle.transform.push({ scaleX: 0.9 });
  }

  return (
    <FastImage
      source={{ uri: userDesign }}
      style={overlayStyle}
      onLoad={onLoad}
      onError={() => setImageError(true)}
      resizeMode={FastImage.resizeMode.contain}
    />
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  viewSelector: {
    backgroundColor: '#fff',
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: '#e0e0e0',
  },
  viewSelectorContent: {
    paddingHorizontal: 15,
  },
  viewButton: {
    paddingHorizontal: 20,
    paddingVertical: 8,
    marginRight: 10,
    backgroundColor: '#f0f0f0',
    borderRadius: 20,
  },
  activeViewButton: {
    backgroundColor: '#007AFF',
  },
  viewButtonText: {
    fontSize: 14,
    color: '#666',
    fontWeight: '500',
  },
  activeViewButtonText: {
    color: '#fff',
  },
  mockupContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    padding: 20,
  },
  mockupWrapper: {
    position: 'relative',
    backgroundColor: '#fff',
    borderRadius: 10,
    shadowColor: '#000',
    shadowOffset: {
      width: 0,
      height: 2,
    },
    shadowOpacity: 0.25,
    shadowRadius: 3.84,
    elevation: 5,
  },
  mockupImage: {
    width: '100%',
    height: '100%',
    borderRadius: 10,
  },
  loadingContainer: {
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    bottom: 0,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: 'rgba(255, 255, 255, 0.8)',
    borderRadius: 10,
  },
  loadingText: {
    fontSize: 16,
    color: '#666',
  },
  infoContainer: {
    backgroundColor: '#fff',
    padding: 20,
    borderTopWidth: 1,
    borderTopColor: '#e0e0e0',
  },
  productTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 5,
  },
  viewInfo: {
    fontSize: 14,
    color: '#666',
    marginBottom: 3,
  },
  designInfo: {
    fontSize: 12,
    color: '#999',
  },
});

export default MockupViewer;