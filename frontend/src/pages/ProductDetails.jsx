import { ShieldCheck, Star, Truck } from 'lucide-react';
import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api } from '../api';

const ProductDetails = ({ addToCart }) => {
  const { id } = useParams();
  const navigate = useNavigate();
  const [product, setProduct] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api.getProduct(id).then(data => {
      setProduct(data);
      setLoading(false);
    });
  }, [id]);

  if (loading) return <div className="flex justify-center items-center h-screen"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-accent"></div></div>;
  if (!product) return <div className="text-center py-20 text-xl">Product not found</div>;

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div className="lg:grid lg:grid-cols-2 lg:gap-x-12 lg:items-start">
        {/* Image Gallery */}
        <div className="w-full aspect-w-1 aspect-h-1 bg-gray-100 rounded-2xl overflow-hidden sm:aspect-w-2 sm:aspect-h-3 shadow-lg">
          <img
            src={product.image}
            alt={product.title}
            className="w-full h-full object-center object-cover"
          />
        </div>

        {/* Product Info */}
        <div className="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
          <h1 className="text-4xl font-extrabold tracking-tight text-primary">{product.title}</h1>
          
          <div className="mt-4 flex items-center">
            <div className="flex items-center text-yellow-400">
              {[...Array(5)].map((_, i) => (
                <Star key={i} size={20} fill="currentColor" />
              ))}
            </div>
            <p className="ml-3 text-sm text-gray-500">117 reviews</p>
          </div>

          <div className="mt-6">
            <h2 className="sr-only">Product information</h2>
            <p className="text-4xl font-bold text-accent">${product.price}</p>
          </div>

          <div className="mt-6">
            <h3 className="sr-only">Description</h3>
            <div className="text-base text-gray-700 space-y-6 leading-relaxed" dangerouslySetInnerHTML={{ __html: product.description }} />
          </div>

          <div className="mt-8 border-t border-gray-200 pt-8">
            <div className="flex items-center space-x-6 mb-6">
              <div className="flex items-center text-gray-600">
                <Truck size={20} className="mr-2 text-accent" />
                <span className="text-sm">Free Shipping</span>
              </div>
              <div className="flex items-center text-gray-600">
                <ShieldCheck size={20} className="mr-2 text-accent" />
                <span className="text-sm">2 Year Warranty</span>
              </div>
            </div>

            <button
              onClick={() => {
                addToCart(product);
                navigate('/cart');
              }}
              className="w-full bg-accent border border-transparent rounded-lg py-4 px-8 flex items-center justify-center text-lg font-medium text-white hover:bg-accent-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 cursor-pointer"
            >
              Add to Cart
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};

export default ProductDetails;
