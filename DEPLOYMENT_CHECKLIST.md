# Quick Deployment Checklist

Use this checklist when deploying to shared hosting:

## Pre-Deployment

- [ ] Build frontend: `cd frontend && npm run build`
- [ ] Test locally to ensure everything works
- [ ] Backup any existing files on server

## File Upload

- [ ] Upload `api/` folder to `public_html/api/`
- [ ] Upload `frontend/dist/` contents to `public_html/frontend/dist/`
- [ ] Upload root `.htaccess` to `public_html/`
- [ ] Verify all `.htaccess` files are uploaded

## Database Setup

- [ ] Create database in cPanel/phpMyAdmin
- [ ] Create database user and grant privileges
- [ ] Update `api/config.php` with database credentials
- [ ] Update `api/config.php` with your domain URL
- [ ] Run `api/setup_db.php` via browser
- [ ] Run `api/migrate_db.php` via browser

## Permissions

- [ ] Set `api/uploads/` directory to 755 or 775 (writable)
- [ ] Set PHP files to 644
- [ ] Set directories to 755

## Security

- [ ] Change admin password (default: admin/admin)
- [ ] Delete or protect `setup_db.php`
- [ ] Delete or protect `migrate_db.php`
- [ ] Delete or protect `add_products.php`
- [ ] Verify `config.php` is protected by `.htaccess`
- [ ] Enable HTTPS/SSL if available

## Testing

- [ ] Visit homepage - should load correctly
- [ ] Test shop page - products should display
- [ ] Test product details page
- [ ] Test admin login
- [ ] Test adding/editing products
- [ ] Test image uploads
- [ ] Test cart functionality

## Post-Deployment

- [ ] Update CORS in `api/.htaccess` to restrict to your domain (optional)
- [ ] Check browser console for errors
- [ ] Check PHP error logs in cPanel
- [ ] Test on mobile devices
- [ ] Verify all images load correctly

## Optional Enhancements

- [ ] Set up environment variables for API URL
- [ ] Configure CDN for static assets (if needed)
- [ ] Set up automated backups
- [ ] Configure email notifications (if needed)

