# Quick Start Guide

Get the React E-commerce application up and running in minutes!

## Prerequisites

- Node.js 16+ installed
- PHP 7.4+ installed
- MySQL 5.7+ installed
- WAMP/XAMPP (for Windows) or similar local server

## Installation Steps

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/reactecom.git
cd reactecom
```

### 2. Database Setup

1. Start your MySQL server (via WAMP/XAMPP)
2. Open your browser and navigate to:
   ```
   http://localhost/reactecom/api/setup_db.php
   ```
3. Then run the migration:
   ```
   http://localhost/reactecom/api/migrate_db.php
   ```

### 3. Configure Database

1. Copy the example config file:
   ```bash
   cp api/config.example.php api/config.php
   ```

2. Edit `api/config.php` and update if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'reactecom');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

### 4. Install Frontend Dependencies

```bash
cd frontend
npm install
```

### 5. Start Development Server

```bash
npm run dev
```

The app will be available at `http://localhost:5173`

### 6. Access the Application

- **Frontend:** http://localhost:5173
- **Admin Login:** http://localhost:5173/login
  - Username: `admin`
  - Password: `admin`

⚠️ **Important:** Change the admin password after first login!

## Building for Production

```bash
cd frontend
npm run build
```

The production files will be in `frontend/dist/`

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running
- Check database credentials in `api/config.php`
- Verify database `reactecom` exists

### Port Already in Use
- Change the port in `vite.config.js` or use: `npm run dev -- --port 3000`

### CORS Errors
- Ensure API is accessible at `http://localhost/reactecom/api/`
- Check that PHP files have proper CORS headers

## Next Steps

- Read [README.md](./README.md) for detailed documentation
- Check [DEPLOYMENT.md](./DEPLOYMENT.md) for production deployment
- See [CONTRIBUTING.md](./CONTRIBUTING.md) to contribute

## Support

If you encounter issues, please open an issue on GitHub with:
- Error messages
- Steps to reproduce
- Your environment (OS, PHP version, Node version)

Happy coding! 🚀

