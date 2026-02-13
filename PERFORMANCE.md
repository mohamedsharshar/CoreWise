# Performance Optimization Guide

## 1. Server Configuration

### PHP Configuration (php.ini)
```ini
memory_limit = 256M
max_execution_time = 60
upload_max_filesize = 20M
post_max_size = 25M
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 10000
opcache.revalidate_freq = 2
```

### MySQL Configuration
```ini
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
max_connections = 200
query_cache_size = 64M
```

## 2. Laravel Optimization Commands

Run these commands in production:

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Clear all caches
php artisan optimize:clear

# Run all optimizations
php artisan optimize
```

## 3. Database Optimization

### Add Indexes
```sql
-- Users table
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_created_at ON users(created_at);

-- Documents table
CREATE INDEX idx_documents_user_id ON documents(user_id);
CREATE INDEX idx_documents_folder_id ON documents(folder_id);
CREATE INDEX idx_documents_created_at ON documents(created_at);

-- Attendance table
CREATE INDEX idx_attendance_user_id ON attendances(user_id);
CREATE INDEX idx_attendance_date ON attendances(date);
```

### Enable Query Caching
Add to `.env`:
```
DB_CACHE_ENABLED=true
CACHE_DRIVER=redis
```

## 4. Asset Optimization

### Minify CSS and JS
```bash
npm install -g clean-css-cli uglify-js

# Minify CSS
cleancss -o public/css/app.min.css public/css/app.css

# Minify JS
uglifyjs public/js/app.js -o public/js/app.min.js -c -m
```

### Image Optimization
```bash
# Install image optimization tools
npm install -g imagemin-cli

# Optimize images
imagemin public/images/* --out-dir=public/images/optimized
```

## 5. CDN Configuration

Use CDN for static assets:
- Images: Cloudflare, AWS CloudFront
- CSS/JS: jsDelivr, cdnjs
- Fonts: Google Fonts CDN

## 6. Caching Strategy

### Redis Configuration
```env
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### Cache Important Queries
```php
// Cache for 1 hour
$users = Cache::remember('users.all', 3600, function () {
    return User::all();
});
```

## 7. Lazy Loading

Implement lazy loading for:
- Images
- Videos
- Heavy components
- Off-screen content

## 8. Monitoring

### Install Laravel Telescope (Development Only)
```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

### Performance Monitoring Tools
- New Relic
- Blackfire.io
- Laravel Debugbar (dev only)

## 9. Load Testing

```bash
# Install Apache Bench
apt-get install apache2-utils

# Run load test
ab -n 1000 -c 10 http://yourdomain.com/
```

## 10. Checklist

- [ ] Enable OPcache
- [ ] Use Redis for caching
- [ ] Optimize database queries
- [ ] Add database indexes
- [ ] Minify CSS/JS
- [ ] Optimize images
- [ ] Enable Gzip compression
- [ ] Use CDN for static assets
- [ ] Implement lazy loading
- [ ] Cache configuration/routes/views
- [ ] Use queue for heavy tasks
- [ ] Enable HTTP/2
- [ ] Use asset versioning
- [ ] Implement browser caching
- [ ] Monitor performance regularly
