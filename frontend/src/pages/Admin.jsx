import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api } from '../api';

const Admin = () => {
  const [products, setProducts] = useState([]);
  const [editingProduct, setEditingProduct] = useState(null);
  const [formData, setFormData] = useState({ title: '', price: '', description: '', image: '', is_featured: false, sku: '', stock: 0 });
  const [imageFile, setImageFile] = useState(null);
  const [passwordData, setPasswordData] = useState({ oldPassword: '', newPassword: '' });
  const [message, setMessage] = useState(null);
  const navigate = useNavigate();

  useEffect(() => {
    loadProducts();
  }, []);

  const loadProducts = () => {
    api.getProducts()
      .then(setProducts)
      .catch(error => {
        console.error('Error loading products:', error);
        setMessage(`Error loading products: ${error.message}`);
        setProducts([]);
      });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    // Prepare data
    let dataToSend;
    if (imageFile) {
        dataToSend = new FormData();
        dataToSend.append('title', formData.title);
        dataToSend.append('price', formData.price);
        dataToSend.append('description', formData.description);
        dataToSend.append('image', formData.image); // URL fallback
        dataToSend.append('image_file', imageFile);
        dataToSend.append('is_featured', formData.is_featured ? 1 : 0);
        dataToSend.append('sku', formData.sku || '');
        dataToSend.append('stock', formData.stock || 0);
        if (editingProduct) dataToSend.append('id', editingProduct.id);
    } else {
        dataToSend = { ...formData, is_featured: formData.is_featured ? 1 : 0, stock: parseInt(formData.stock) || 0 };
        if (editingProduct) dataToSend.id = editingProduct.id;
    }

    if (editingProduct) {
      await api.updateProduct(dataToSend);
    } else {
      await api.addProduct(dataToSend);
    }
    
    setEditingProduct(null);
    setFormData({ title: '', price: '', description: '', image: '', is_featured: false, sku: '', stock: 0 });
    setImageFile(null);
    loadProducts();
  };

  const handleEdit = (product) => {
    setEditingProduct(product);
    setFormData({ 
        title: product.title, 
        price: product.price, 
        description: product.description, 
        image: product.image,
        is_featured: product.is_featured == 1,
        sku: product.sku || '',
        stock: product.stock || 0
    });
    setImageFile(null);
    window.scrollTo(0, 0);
  };

  const handleDelete = async (id) => {
    if(window.confirm('Are you sure?')) {
      await api.deleteProduct(id);
      loadProducts();
    }
  };

  const handlePasswordChange = async (e) => {
      e.preventDefault();
      const username = 'admin'; // Hardcoded for now, or get from local storage if stored
      const res = await api.changePassword(username, passwordData.oldPassword, passwordData.newPassword);
      setMessage(res.message);
      setPasswordData({ oldPassword: '', newPassword: '' });
  };

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div className="flex justify-between items-center mb-8">
        <h1 className="text-3xl font-bold text-primary">Admin Dashboard</h1>
        <button 
          onClick={() => {
            setEditingProduct(null);
            setFormData({ title: '', price: '', description: '', image: '', is_featured: false, sku: '', stock: 0 });
            setImageFile(null);
          }}
          className="bg-accent text-white px-4 py-2 rounded-lg hover:bg-accent-hover transition-colors cursor-pointer"
        >
          Add New Product
        </button>
      </div>
      
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {/* Form Section */}
        <div className="lg:col-span-1 space-y-8">
          <div className="bg-white shadow-lg rounded-xl p-6">
            <h2 className="text-xl font-bold mb-6 text-gray-800 border-b pb-2">
              {editingProduct ? 'Edit Product' : 'Add New Product'}
            </h2>
            <form onSubmit={handleSubmit} className="space-y-5">
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input
                  type="text"
                  value={formData.title}
                  onChange={(e) => setFormData({ ...formData, title: e.target.value })}
                  className="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm border p-2.5 bg-gray-50"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Price</label>
                <input
                  type="number"
                  step="0.01"
                  value={formData.price}
                  onChange={(e) => setFormData({ ...formData, price: e.target.value })}
                  className="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm border p-2.5 bg-gray-50"
                  required
                />
              </div>
              
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                <input
                  type="text"
                  value={formData.sku}
                  onChange={(e) => setFormData({ ...formData, sku: e.target.value })}
                  className="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm border p-2.5 bg-gray-50"
                  placeholder="e.g., PROD-001"
                />
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Stock Availability</label>
                <input
                  type="number"
                  min="0"
                  step="1"
                  value={formData.stock}
                  onChange={(e) => setFormData({ ...formData, stock: parseInt(e.target.value) || 0 })}
                  className="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm border p-2.5 bg-gray-50"
                  placeholder="0"
                />
              </div>
              
              {/* Image Selection */}
              <div className="space-y-3">
                  <label className="block text-sm font-medium text-gray-700">Image</label>
                  
                  {/* File Upload */}
                  <div>
                      <span className="text-xs text-gray-500 block mb-1">Upload File</span>
                      <input 
                          type="file" 
                          accept="image/*"
                          onChange={(e) => setImageFile(e.target.files[0])}
                          className="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                      />
                  </div>

                  <div className="text-center text-xs text-gray-400">- OR -</div>

                  {/* URL Input */}
                  <div>
                      <span className="text-xs text-gray-500 block mb-1">Image URL</span>
                      <input
                        type="url"
                        value={formData.image}
                        onChange={(e) => setFormData({ ...formData, image: e.target.value })}
                        className="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm border p-2.5 bg-gray-50"
                        placeholder="https://..."
                      />
                  </div>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea
                  value={formData.description}
                  onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                  className="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm border p-2.5 bg-gray-50"
                  rows="4"
                />
              </div>

              <div className="flex items-center">
                  <input
                      type="checkbox"
                      id="is_featured"
                      checked={formData.is_featured}
                      onChange={(e) => setFormData({ ...formData, is_featured: e.target.checked })}
                      className="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                  />
                  <label htmlFor="is_featured" className="ml-2 block text-sm text-gray-900">
                      Featured Product
                  </label>
              </div>

              <div className="flex space-x-3 pt-2">
                <button
                  type="submit"
                  className="flex-1 bg-accent text-white px-4 py-2.5 rounded-lg hover:bg-accent-hover font-medium shadow-md transition-all cursor-pointer"
                >
                  {editingProduct ? 'Update' : 'Create'}
                </button>
                {editingProduct && (
                  <button
                    type="button"
                    onClick={() => {
                      setEditingProduct(null);
                      setFormData({ title: '', price: '', description: '', image: '', is_featured: false, sku: '', stock: 0 });
                      setImageFile(null);
                    }}
                    className="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-200 font-medium transition-all cursor-pointer"
                  >
                    Cancel
                  </button>
                )}
              </div>
            </form>
          </div>

          {/* Change Password Section */}
          <div className="bg-white shadow-lg rounded-xl p-6">
              <h2 className="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Change Password</h2>
              {message && <div className={`mb-4 p-2 text-sm rounded ${message.includes('success') ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700'}`}>{message}</div>}
              <form onSubmit={handlePasswordChange} className="space-y-4">
                  <div>
                      <label className="block text-sm font-medium text-gray-700">Old Password</label>
                      <input
                          type="password"
                          value={passwordData.oldPassword}
                          onChange={(e) => setPasswordData({ ...passwordData, oldPassword: e.target.value })}
                          className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2"
                          required
                      />
                  </div>
                  <div>
                      <label className="block text-sm font-medium text-gray-700">New Password</label>
                      <input
                          type="password"
                          value={passwordData.newPassword}
                          onChange={(e) => setPasswordData({ ...passwordData, newPassword: e.target.value })}
                          className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2"
                          required
                      />
                  </div>
                  <button type="submit" className="w-full bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-900 cursor-pointer">Change Password</button>
              </form>
          </div>
        </div>

        {/* List Section */}
        <div className="lg:col-span-2">
          <div className="bg-white shadow-lg rounded-xl overflow-hidden">
            <div className="overflow-x-auto">
              <table className="min-w-full divide-y divide-gray-200">
                <thead className="bg-gray-50">
                  <tr>
                    <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
                    <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">SKU</th>
                    <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                    <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stock</th>
                    <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th className="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody className="bg-white divide-y divide-gray-200">
                  {products.map((product) => (
                    <tr key={product.id} className="hover:bg-gray-50 transition-colors">
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="flex items-center">
                          <div className="h-12 w-12 flex-shrink-0 rounded-lg overflow-hidden border border-gray-200">
                            <img className="h-full w-full object-cover" src={product.image} alt="" />
                          </div>
                          <div className="ml-4">
                            <div className="text-sm font-medium text-gray-900">{product.title}</div>
                            <div className="text-xs text-gray-500 truncate max-w-xs">{product.description?.substring(0, 50)}...</div>
                          </div>
                        </div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="text-sm text-gray-500">{product.sku || '-'}</div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="text-sm font-bold text-gray-900">${product.price}</div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="text-sm font-medium">
                          {product.stock > 0 ? (
                            <span className="text-green-600">{product.stock} in stock</span>
                          ) : (
                            <span className="text-red-600">Out of stock</span>
                          )}
                        </div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        {product.is_featured == 1 && (
                            <span className="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Featured
                            </span>
                        )}
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button onClick={() => handleEdit(product)} className="text-indigo-600 hover:text-indigo-900 mr-4 bg-indigo-50 px-3 py-1 rounded-md cursor-pointer">Edit</button>
                        <button onClick={() => handleDelete(product.id)} className="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded-md cursor-pointer">Delete</button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Admin;
