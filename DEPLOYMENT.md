# Deployment Guide for Shared Hosting

This guide will help you deploy the React E-commerce application to a shared hosting server.

## Prerequisites

- Shared hosting account with PHP 7.4+ and MySQL
- FTP/cPanel File Manager access
- Database credentials from your hosting provider
- Domain name (optional, can use subdomain)

## Step 1: Prepare Files for Upload

### Build the Frontend

1. Navigate to the frontend directory:

```bash
cd frontend
```

2. Install dependencies (if not already done):

```bash
npm install
```

3. Build for production:

```bash
npm run build
```

This will create a `dist` folder with optimized production files.

## Step 2: Upload Files to Server

### Recommended Directory Structure on Server:

```
public_html/
├── api/
│   ├── .htaccess
│   ├── config.php
│   ├── db.php
│   ├── products.php
│   ├── auth.php
│   ├── setup_db.php
│   ├── migrate_db.php
│   └── uploads/
│       └── .htaccess
├── frontend/
│   └── dist/
│       ├── .htaccess
│       ├── index.html
│       └── assets/
└── .htaccess
```

### Upload Process:

1. **Upload API files:**

   - Upload the entire `api` folder to `public_html/api/`
   - Make sure `api/uploads/` directory exists and is writable (chmod 755 or 775)

2. **Upload Frontend:**

   - Upload the contents of `frontend/dist/` to `public_html/frontend/dist/`
   - Or upload the entire `frontend` folder if you prefer

3. **Upload Root Files:**
   - Upload `.htaccess` to `public_html/`

## Step 3: Configure Database

### Option A: Using cPanel

1. Log into cPanel
2. Go to "MySQL Databases"
3. Create a new database (e.g., `yourusername_reactecom`)
4. Create a database user and assign it to the database
5. Note down the database name, username, and password

### Option B: Using phpMyAdmin

1. Access phpMyAdmin from cPanel
2. Create a new database
3. Create a new user and grant privileges

## Step 4: Update Configuration

1. Edit `api/config.php` on your server:

```php
// Update these values with your hosting credentials
define('DB_HOST', 'localhost'); // Usually localhost on shared hosting
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');

// Update with your domain
define('BASE_URL', 'https://yourdomain.com');
// Or use relative path:
// define('BASE_URL', '');
```

2. **Important:** Make sure `config.php` is not publicly accessible. The `.htaccess` file in the `api` directory should protect it.

## Step 5: Set Up Database

1. Access your database setup script via browser:

   ```
   https://yourdomain.com/api/setup_db.php
   ```

2. Run the migration script:

   ```
   https://yourdomain.com/api/migrate_db.php
   ```

3. **Security:** After setup, delete or protect these files:

   - `setup_db.php`
   - `migrate_db.php`
   - `add_products.php`

   You can rename them or add password protection.

## Step 6: Set Permissions

Set proper file permissions via FTP or cPanel File Manager:

- **Directories:** 755
- **PHP Files:** 644
- **uploads/ directory:** 755 or 775 (must be writable)

## Step 7: Test the Application

1. Visit your domain: `https://yourdomain.com`
2. Test the shop page
3. Test admin login (default: admin/admin)
4. **Important:** Change the admin password immediately after first login!

## Step 8: Security Checklist

- [ ] Change admin password
- [ ] Delete or protect setup scripts (`setup_db.php`, `migrate_db.php`)
- [ ] Verify `config.php` is protected by `.htaccess`
- [ ] Enable HTTPS/SSL certificate
- [ ] Update CORS settings in `api/.htaccess` if needed (restrict to your domain)
- [ ] Set proper file permissions
- [ ] Remove any test/demo files

## Step 9: Environment Variables (Optional)

If you want to use environment variables for the frontend API URL:

1. Create a `.env.production` file in the `frontend` directory:

```
VITE_API_URL=https://yourdomain.com/api
```

2. Rebuild the frontend:

```bash
npm run build
```

## Troubleshooting

### Images not loading:

- Check `api/uploads/` directory permissions (should be 755 or 775)
- Verify the path in `config.php` is correct
- Check that `.htaccess` in uploads allows image files

### API not working:

- Check database credentials in `config.php`
- Verify database connection
- Check PHP error logs in cPanel
- Ensure `.htaccess` files are uploaded correctly

### React Router not working:

- Ensure `.htaccess` in `frontend/dist/` is present
- Verify rewrite rules are enabled on your server
- Check that all routes redirect to `index.html`

### CORS errors:

- Update `api/.htaccess` to restrict CORS to your domain
- Check that API files have proper headers

## File Structure Summary

```
public_html/
├── .htaccess                    # Main routing
├── api/
│   ├── .htaccess               # API CORS and security
│   ├── config.php              # Database config (PROTECTED)
│   ├── db.php
│   ├── products.php
│   ├── auth.php
│   └── uploads/
│       ├── .htaccess          # Uploads directory
│       └── (uploaded images)
└── frontend/
    └── dist/
        ├── .htaccess          # SPA routing
        ├── index.html
        └── assets/
            ├── (JS files)
            └── (CSS files)
```

## Support

If you encounter issues:

1. Check PHP error logs in cPanel
2. Check browser console for frontend errors
3. Verify all file paths and permissions
4. Test API endpoints directly in browser

## Notes

- The application uses relative URLs by default, so it should work on any domain
- Make sure your hosting supports PHP 7.4+ and MySQL
- Some shared hosts may have restrictions on file uploads - check with your provider
- Always backup your database before making changes
