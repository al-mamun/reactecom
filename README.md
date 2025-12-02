# React E-commerce Application

A modern e-commerce application built with React and PHP, featuring a complete admin dashboard, shopping cart, and product management system.

## Features

- 🛍️ **Product Catalog** - Browse and search products
- 🛒 **Shopping Cart** - Add to cart with quantity management
- 👤 **Admin Dashboard** - Full CRUD operations for products
- 🔐 **Admin Authentication** - Secure login system
- 📦 **Product Management** - Add, edit, delete products with images
- 🏷️ **SKU & Stock Tracking** - Manage inventory
- ⭐ **Featured Products** - Highlight special products
- 📱 **Responsive Design** - Works on all devices
- 🎨 **Modern UI** - Built with Tailwind CSS

## Tech Stack

### Frontend
- React 19.2
- React Router DOM 7.9
- Vite 7.2
- Tailwind CSS 4.1
- Lucide React (Icons)

### Backend
- PHP 7.4+
- MySQL
- PDO for database operations

## Installation

### Prerequisites
- Node.js 16+ and npm
- PHP 7.4+
- MySQL 5.7+
- WAMP/XAMPP (for local development) or Shared Hosting

### Local Development Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/al-mamun/reactecom.git
   cd reactecom
   ```

2. **Set up the database:**
   ```bash
   # Access via browser: http://localhost/reactecom/api/setup_db.php
   # Then run: http://localhost/reactecom/api/migrate_db.php
   ```

3. **Configure database:**
   - Edit `api/config.php`
   - Update database credentials if needed

4. **Install frontend dependencies:**
   ```bash
   cd frontend
   npm install
   ```

5. **Start development server:**
   ```bash
   npm run dev
   ```

6. **Access the application:**
   - Frontend: http://localhost:5173 (or port shown in terminal)
   - API: http://localhost/reactecom/api/

## Production Deployment

See [DEPLOYMENT.md](./DEPLOYMENT.md) for detailed deployment instructions to shared hosting.

### Quick Steps:
1. Build frontend: `cd frontend && npm run build`
2. Upload files to server
3. Configure database in `api/config.php`
4. Run setup scripts
5. Set proper file permissions

## Project Structure

```
reactecom/
├── api/                    # PHP Backend API
│   ├── config.php         # Database configuration
│   ├── db.php             # Database connection
│   ├── products.php       # Product CRUD endpoints
│   ├── auth.php           # Authentication endpoints
│   ├── setup_db.php       # Initial database setup
│   ├── migrate_db.php     # Database migrations
│   └── uploads/           # Product image uploads
├── frontend/              # React Frontend
│   ├── src/
│   │   ├── components/   # Reusable components
│   │   ├── pages/        # Page components
│   │   ├── api.js        # API client
│   │   └── App.jsx       # Main app
│   └── dist/             # Production build
└── .htaccess             # Apache configuration
```

## Default Credentials

- **Username:** admin
- **Password:** admin

⚠️ **Important:** Change the admin password immediately after first login!

## API Endpoints

- `GET /api/products.php` - Get all products
- `GET /api/products.php?featured=true` - Get featured products
- `GET /api/products.php?id={id}` - Get single product
- `POST /api/products.php` - Create product
- `PUT /api/products.php` - Update product
- `DELETE /api/products.php` - Delete product
- `POST /api/auth.php` - Admin login/password change

## Configuration

### Database Configuration
Edit `api/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'reactecom');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('BASE_URL', 'https://yourdomain.com');
```

### Frontend API URL
The frontend uses relative URLs by default. To use absolute URLs, create `.env.production`:
```
VITE_API_URL=https://yourdomain.com/api
```

## Security Notes

- Change default admin password
- Protect `config.php` (already protected by `.htaccess`)
- Delete setup scripts after deployment
- Use HTTPS in production
- Regularly update dependencies

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

This project is open source and available for personal and commercial use.

## Support

For deployment issues, refer to [DEPLOYMENT.md](./DEPLOYMENT.md) or check the troubleshooting section.

## Contributing

Feel free to submit issues and enhancement requests!

