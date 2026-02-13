# Security Hardening Guide

## 1. Environment Configuration

### Production .env Settings
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:GENERATE_NEW_KEY_HERE

# Session Security
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=strict

# Database
DB_PASSWORD=STRONG_PASSWORD_HERE

# Disable unnecessary features
TELESCOPE_ENABLED=false
```

## 2. File Permissions

```bash
# Set proper permissions
chmod -R 755 storage bootstrap/cache
chmod -R 644 .env

# Protect sensitive files
chmod 600 .env
chmod 600 config/database.php
```

## 3. Security Headers

Already implemented in `SecurityHeaders` middleware:
- X-Frame-Options: DENY
- X-Content-Type-Options: nosniff
- X-XSS-Protection: 1; mode=block
- Content-Security-Policy
- Referrer-Policy
- HSTS (production only)

## 4. Input Validation

Always validate user input:
```php
$request->validate([
    'email' => 'required|email|max:255',
    'password' => 'required|min:8|confirmed',
    'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
]);
```

## 5. SQL Injection Prevention

✅ Use Eloquent ORM (already implemented)
✅ Use prepared statements
✅ Never use raw queries with user input

```php
// Good
User::where('email', $email)->first();

// Bad
DB::select("SELECT * FROM users WHERE email = '$email'");
```

## 6. XSS Prevention

✅ Blade templates auto-escape (already implemented)
✅ Use `{{ }}` instead of `{!! !!}`

```blade
{{-- Good --}}
<p>{{ $user->name }}</p>

{{-- Bad --}}
<p>{!! $user->name !!}</p>
```

## 7. CSRF Protection

✅ Already enabled for all POST/PUT/DELETE requests
✅ Use `@csrf` in forms

```blade
<form method="POST">
    @csrf
    <!-- form fields -->
</form>
```

## 8. Authentication Security

### Password Requirements
```php
// In User model
protected $fillable = ['name', 'email', 'password'];

protected $hidden = ['password', 'remember_token'];

protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
];
```

### Rate Limiting
```php
// In routes/web.php
Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});
```

## 9. File Upload Security

```php
public function upload(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB
    ]);
    
    $file = $request->file('file');
    
    // Generate unique filename
    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
    
    // Store in private directory
    $path = $file->storeAs('documents', $filename, 'private');
    
    return $path;
}
```

## 10. API Security

```php
// Use Sanctum for API authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
```

## 11. Database Security

### Backup Strategy
```bash
# Daily backups
0 2 * * * mysqldump -u root -p database_name > /backups/db_$(date +\%Y\%m\%d).sql

# Keep last 30 days
find /backups -name "db_*.sql" -mtime +30 -delete
```

### Encryption
```php
// Encrypt sensitive data
use Illuminate\Support\Facades\Crypt;

$encrypted = Crypt::encryptString('sensitive data');
$decrypted = Crypt::decryptString($encrypted);
```

## 12. Logging & Monitoring

```php
// Log security events
Log::channel('security')->warning('Failed login attempt', [
    'email' => $request->email,
    'ip' => $request->ip(),
    'user_agent' => $request->userAgent(),
]);
```

## 13. Regular Updates

```bash
# Update dependencies regularly
composer update
npm update

# Check for security vulnerabilities
composer audit
npm audit
```

## 14. Security Checklist

- [ ] Change default APP_KEY
- [ ] Set APP_DEBUG=false in production
- [ ] Use HTTPS only
- [ ] Enable HSTS
- [ ] Implement rate limiting
- [ ] Validate all user input
- [ ] Use prepared statements
- [ ] Enable CSRF protection
- [ ] Implement proper authentication
- [ ] Use strong passwords (min 8 chars)
- [ ] Encrypt sensitive data
- [ ] Set proper file permissions
- [ ] Disable directory listing
- [ ] Hide server information
- [ ] Implement logging
- [ ] Regular backups
- [ ] Keep dependencies updated
- [ ] Use security headers
- [ ] Implement 2FA (optional)
- [ ] Regular security audits

## 15. Incident Response Plan

1. Identify the breach
2. Contain the damage
3. Assess the impact
4. Notify affected users
5. Fix the vulnerability
6. Document the incident
7. Review and improve security

## 16. Useful Commands

```bash
# Generate new APP_KEY
php artisan key:generate

# Clear all caches
php artisan optimize:clear

# Run security tests
php artisan test --filter SecurityTest

# Check for vulnerabilities
composer audit
npm audit

# Update all packages
composer update
npm update
```

## 17. Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Laravel Security Best Practices](https://laravel.com/docs/security)
- [PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)
