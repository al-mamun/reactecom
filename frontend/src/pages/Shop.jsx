import { Filter, ShoppingBag } from 'lucide-react';
import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api';

const Shop = () => {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api.getProducts().then(data => {
      setProducts(data);
      setLoading(false);
    });
  }, []);

  if (loading) return <div className="flex justify-center items-center h-screen"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-accent"></div></div>;

  return (
    <div className="bg-bg-light min-h-screen">
      <div className="bg-primary py-12 mb-8">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h1 className="text-4xl font-extrabold text-white tracking-tight">Shop All Products</h1>
          <p className="mt-4 text-xl text-gray-300">Explore our complete collection of premium items.</p>
        </div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div className="flex justify-between items-center mb-8 border-b border-gray-200 pb-4">
          <span className="text-gray-500">{products.length} Products</span>
          <button className="flex items-center text-gray-600 hover:text-primary cursor-pointer">
            <Filter size={20} className="mr-2" />
            Filter
          </button>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          {products.map(product => (
            <Link key={product.id} to={`/product/${product.id}`} className="group">
              <div className="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div className="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-100 xl:aspect-w-7 xl:aspect-h-8 relative">
                  <img
                    src={product.image}
                    alt={product.title}
                    className="h-72 w-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                  />
                  <div className="absolute top-3 right-3 bg-white p-2 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity">
                    <ShoppingBag size={18} className="text-primary" />
                  </div>
                </div>
                <div className="p-5">
                  <p className="text-sm text-gray-500 mb-1">Collection</p>
                  <h3 className="text-lg font-bold text-primary mb-2 truncate">{product.title}</h3>
                  <div className="flex justify-between items-center">
                    <p className="text-xl font-bold text-accent">${product.price}</p>
                    <span className="text-xs font-medium text-gray-400">In Stock</span>
                  </div>
                </div>
              </div>
            </Link>
          ))}
        </div>
      </div>
    </div>
  );
};

export default Shop;
