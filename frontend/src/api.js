// Use relative URL for production, or set absolute URL for development
// In development (localhost), use full URL. In production, use relative URL
const getApiBaseUrl = () => {
  if (import.meta.env.VITE_API_URL) {
    return import.meta.env.VITE_API_URL;
  }
  // Check if we're in development (localhost)
  if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
    return 'http://localhost/reactecom/api';
  }
  // Production - use relative URL
  return '/api';
};

const API_BASE_URL = getApiBaseUrl();

export const api = {
  getProducts: async (featured = false) => {
    const url = featured ? `${API_BASE_URL}/products.php?featured=true` : `${API_BASE_URL}/products.php`;
    const response = await fetch(url);
    const contentType = response.headers.get('content-type') || '';
    
    if (!contentType.includes('application/json')) {
      const text = await response.text();
      throw new Error(`Expected JSON but got ${contentType}. URL: ${url}. Response: ${text.substring(0, 300)}`);
    }
    
    if (!response.ok) {
      const data = await response.json().catch(() => ({ message: 'Unknown error' }));
      throw new Error(`API Error: ${response.status} - ${data.message || 'Request failed'}`);
    }
    
    return response.json();
  },
  getProduct: async (id) => {
    const response = await fetch(`${API_BASE_URL}/products.php?id=${id}`);
    const contentType = response.headers.get('content-type') || '';
    
    if (!contentType.includes('application/json')) {
      const text = await response.text();
      throw new Error(`Expected JSON but got ${contentType}. Response: ${text.substring(0, 300)}`);
    }
    
    if (!response.ok) {
      const data = await response.json().catch(() => ({ message: 'Unknown error' }));
      throw new Error(`API Error: ${response.status} - ${data.message || 'Request failed'}`);
    }
    
    return response.json();
  },
  addProduct: async (productData) => {
    // Check if we're sending FormData (file upload) or JSON
    const isFormData = productData instanceof FormData;
    const options = {
      method: 'POST',
      body: isFormData ? productData : JSON.stringify(productData),
    };
    // Don't set Content-Type for FormData, browser does it
    if (!isFormData) {
      options.headers = { 'Content-Type': 'application/json' };
    }
    
    const response = await fetch(`${API_BASE_URL}/products.php`, options);
    if (!response.ok) {
      const text = await response.text();
      throw new Error(`API Error: ${response.status} - ${text.substring(0, 100)}`);
    }
    return response.json();
  },
  updateProduct: async (product) => {
    const response = await fetch(`${API_BASE_URL}/products.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(product),
    });
    if (!response.ok) {
      const text = await response.text();
      throw new Error(`API Error: ${response.status} - ${text.substring(0, 100)}`);
    }
    return response.json();
  },
  deleteProduct: async (id) => {
    const response = await fetch(`${API_BASE_URL}/products.php`, {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    if (!response.ok) {
      const text = await response.text();
      throw new Error(`API Error: ${response.status} - ${text.substring(0, 100)}`);
    }
    return response.json();
  },
  login: async (username, password) => {
    const response = await fetch(`${API_BASE_URL}/auth.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'login', username, password }),
    });
    const contentType = response.headers.get('content-type') || '';
    
    if (!contentType.includes('application/json')) {
      const text = await response.text();
      throw new Error(`Expected JSON but got ${contentType}. Response: ${text.substring(0, 300)}`);
    }
    
    if (!response.ok) {
      const data = await response.json().catch(() => ({ message: 'Unknown error' }));
      throw new Error(`API Error: ${response.status} - ${data.message || 'Request failed'}`);
    }
    
    return response.json();
  },
  changePassword: async (username, oldPassword, newPassword) => {
    const response = await fetch(`${API_BASE_URL}/auth.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'change_password', username, old_password: oldPassword, new_password: newPassword }),
    });
    if (!response.ok) {
      const text = await response.text();
      throw new Error(`API Error: ${response.status} - ${text.substring(0, 100)}`);
    }
    return response.json();
  },
};
