import { ShoppingBag } from 'lucide-react';
import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api';
import Hero from '../components/Hero';

const Home = () => {
  const [products, setProducts] = useState([]);
  const [featuredProducts, setFeaturedProducts] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchData = async () => {
        const allProducts = await api.getProducts();
        const featured = await api.getProducts(true); // Fetch featured
        setProducts(allProducts);
        setFeaturedProducts(featured);
        setLoading(false);
    };
    fetchData();
  }, []);

  if (loading) return <div className="flex justify-center items-center h-screen"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-accent"></div></div>;

  const newArrivals = products.slice(0, 8);
  // featuredProducts is now state-managed

  const ProductGrid = ({ items }) => (
    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      {items.map(product => (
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
  );

  return (
    <div className="bg-bg-light min-h-screen">
      <Hero />
      
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {/* Featured Section */}
        <div className="flex justify-between items-end mb-8">
          <h2 className="text-3xl font-bold text-primary">Featured Products</h2>
          <Link to="/shop" className="text-accent hover:text-accent-hover font-medium">View all &rarr;</Link>
        </div>
        <ProductGrid items={featuredProducts} />

        {/* New Arrivals Section */}
        <div className="flex justify-between items-end mb-8 mt-16">
          <h2 className="text-3xl font-bold text-primary">New Arrivals</h2>
          <Link to="/shop" className="text-accent hover:text-accent-hover font-medium">View all &rarr;</Link>
        </div>
        <ProductGrid items={newArrivals} />
      </div>
    </div>
  );
};

export default Home;
