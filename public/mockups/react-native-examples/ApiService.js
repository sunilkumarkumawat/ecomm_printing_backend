import AsyncStorage from '@react-native-async-storage/async-storage';

class ApiService {
  constructor() {
    // Replace with your actual Laravel backend URL
    this.baseURL = 'https://your-domain.com/api';
    this.token = null;
  }

  // Initialize service with stored token
  async init() {
    try {
      this.token = await AsyncStorage.getItem('auth_token');
    } catch (error) {
      console.error('Failed to load auth token:', error);
    }
  }

  // Set authentication token
  setToken(token) {
    this.token = token;
    AsyncStorage.setItem('auth_token', token);
  }

  // Clear authentication token
  clearToken() {
    this.token = null;
    AsyncStorage.removeItem('auth_token');
  }

  // Generic request method
  async request(endpoint, options = {}) {
    const url = `${this.baseURL}${endpoint}`;
    const config = {
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(this.token && { 'Authorization': `Bearer ${this.token}` }),
        ...options.headers,
      },
      ...options,
    };

    try {
      const response = await fetch(url, config);
      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || `HTTP error! status: ${response.status}`);
      }

      return data;
    } catch (error) {
      console.error('API request failed:', error);
      throw error;
    }
  }

  // Authentication methods
  async login(email, password) {
    const response = await this.request('/auth/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    });

    if (response.token) {
      this.setToken(response.token);
    }

    return response;
  }

  async register(userData) {
    return this.request('/auth/register', {
      method: 'POST',
      body: JSON.stringify(userData),
    });
  }

  async logout() {
    try {
      await this.request('/auth/logout', { method: 'POST' });
    } finally {
      this.clearToken();
    }
  }

  // Product methods
  async getProducts(filters = {}) {
    const queryParams = new URLSearchParams(filters).toString();
    const endpoint = `/products${queryParams ? `?${queryParams}` : ''}`;
    return this.request(endpoint);
  }

  async getProduct(id) {
    return this.request(`/products/${id}`);
  }

  async getCategories() {
    return this.request('/categories');
  }

  async getBrands() {
    return this.request('/brands');
  }

  async getColors() {
    return this.request('/colors');
  }

  async getSizes() {
    return this.request('/sizes');
  }

  // Custom product methods
  async uploadDesign(imageUri, productId) {
    const formData = new FormData();
    formData.append('design', {
      uri: imageUri,
      type: 'image/jpeg',
      name: 'design.jpg',
    });
    formData.append('product_id', productId);

    return this.request('/custom-products/upload-design', {
      method: 'POST',
      headers: {
        'Content-Type': 'multipart/form-data',
        ...(this.token && { 'Authorization': `Bearer ${this.token}` }),
      },
      body: formData,
    });
  }

  async createCustomProduct(productData) {
    return this.request('/custom-products', {
      method: 'POST',
      body: JSON.stringify(productData),
    });
  }

  async getCustomProducts() {
    return this.request('/custom-products');
  }

  async updateCustomProduct(id, productData) {
    return this.request(`/custom-products/${id}`, {
      method: 'PUT',
      body: JSON.stringify(productData),
    });
  }

  async deleteCustomProduct(id) {
    return this.request(`/custom-products/${id}`, {
      method: 'DELETE',
    });
  }

  // Cart methods
  async getCart() {
    return this.request('/cart');
  }

  async addToCart(productId, quantity = 1, customizations = {}) {
    return this.request('/cart/add', {
      method: 'POST',
      body: JSON.stringify({
        product_id: productId,
        quantity,
        customizations,
      }),
    });
  }

  async updateCartItem(itemId, quantity) {
    return this.request(`/cart/items/${itemId}`, {
      method: 'PUT',
      body: JSON.stringify({ quantity }),
    });
  }

  async removeFromCart(itemId) {
    return this.request(`/cart/items/${itemId}`, {
      method: 'DELETE',
    });
  }

  async clearCart() {
    return this.request('/cart/clear', {
      method: 'DELETE',
    });
  }

  // Order methods
  async createOrder(orderData) {
    return this.request('/orders', {
      method: 'POST',
      body: JSON.stringify(orderData),
    });
  }

  async getOrders() {
    return this.request('/orders');
  }

  async getOrder(id) {
    return this.request(`/orders/${id}`);
  }

  async updateOrderStatus(id, status) {
    return this.request(`/orders/${id}/status`, {
      method: 'PUT',
      body: JSON.stringify({ status }),
    });
  }

  // User profile methods
  async getProfile() {
    return this.request('/user/profile');
  }

  async updateProfile(profileData) {
    return this.request('/user/profile', {
      method: 'PUT',
      body: JSON.stringify(profileData),
    });
  }

  async updatePassword(currentPassword, newPassword) {
    return this.request('/user/password', {
      method: 'PUT',
      body: JSON.stringify({
        current_password: currentPassword,
        new_password: newPassword,
      }),
    });
  }

  // Address methods
  async getAddresses() {
    return this.request('/user/addresses');
  }

  async addAddress(addressData) {
    return this.request('/user/addresses', {
      method: 'POST',
      body: JSON.stringify(addressData),
    });
  }

  async updateAddress(id, addressData) {
    return this.request(`/user/addresses/${id}`, {
      method: 'PUT',
      body: JSON.stringify(addressData),
    });
  }

  async deleteAddress(id) {
    return this.request(`/user/addresses/${id}`, {
      method: 'DELETE',
    });
  }

  // Mockup and design methods
  async getMockupConfig(productType, variant) {
    return this.request(`/mockups/config/${productType}/${variant}`);
  }

  async generateMockup(productId, designUrl, view = 'front') {
    return this.request('/mockups/generate', {
      method: 'POST',
      body: JSON.stringify({
        product_id: productId,
        design_url: designUrl,
        view,
      }),
    });
  }

  // Utility methods
  async uploadImage(imageUri, folder = 'designs') {
    const formData = new FormData();
    formData.append('image', {
      uri: imageUri,
      type: 'image/jpeg',
      name: 'image.jpg',
    });
    formData.append('folder', folder);

    return this.request('/upload/image', {
      method: 'POST',
      headers: {
        'Content-Type': 'multipart/form-data',
        ...(this.token && { 'Authorization': `Bearer ${this.token}` }),
      },
      body: formData,
    });
  }

  // Search methods
  async searchProducts(query, filters = {}) {
    return this.request('/search/products', {
      method: 'POST',
      body: JSON.stringify({
        query,
        filters,
      }),
    });
  }

  // Wishlist methods
  async getWishlist() {
    return this.request('/wishlist');
  }

  async addToWishlist(productId) {
    return this.request('/wishlist/add', {
      method: 'POST',
      body: JSON.stringify({ product_id: productId }),
    });
  }

  async removeFromWishlist(productId) {
    return this.request(`/wishlist/remove/${productId}`, {
      method: 'DELETE',
    });
  }

  // Review methods
  async getProductReviews(productId) {
    return this.request(`/products/${productId}/reviews`);
  }

  async addReview(productId, rating, comment) {
    return this.request('/reviews', {
      method: 'POST',
      body: JSON.stringify({
        product_id: productId,
        rating,
        comment,
      }),
    });
  }

  // Notification methods
  async getNotifications() {
    return this.request('/notifications');
  }

  async markNotificationAsRead(id) {
    return this.request(`/notifications/${id}/read`, {
      method: 'PUT',
    });
  }

  // Analytics methods (for tracking user behavior)
  async trackEvent(eventName, eventData = {}) {
    return this.request('/analytics/track', {
      method: 'POST',
      body: JSON.stringify({
        event: eventName,
        data: eventData,
        timestamp: new Date().toISOString(),
      }),
    });
  }
}

// Create and export a singleton instance
const apiService = new ApiService();

// Initialize the service
apiService.init();

export default apiService;