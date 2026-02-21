# AI Prompt Manager - Installation Guide

## Quick Start (5 minutes)

### Step 1: Database Setup

1. **Create the database:**
   ```bash
   mysql -u root -p
   ```
   
   Then in MySQL:
   ```sql
   CREATE DATABASE ai_prompt_manager;
   EXIT;
   ```

2. **Import the schema:**
   ```bash
   mysql -u root -p ai_prompt_manager < database/schema.sql
   ```

3. **[Optional] Import sample data:**
   ```bash
   mysql -u root -p ai_prompt_manager < database/sample_data.sql
   ```

### Step 2: Configure the Application

1. **Edit database configuration:**
   Open `config/database.php` and update:
   ```php
   private $host = 'localhost';
   private $db_name = 'ai_prompt_manager';
   private $username = 'root';         // Your MySQL username
   private $password = '';              // Your MySQL password
   ```

2. **Edit application configuration:**
   Open `config/config.php` and update:
   ```php
   define('BASE_URL', 'http://localhost/ai-prompt-manager/public');
   define('SECRET_KEY', 'your-random-secret-key-here'); // Change this!
   ```

### Step 3: Web Server Configuration

#### Option A: Using Apache (Recommended)

1. **Enable mod_rewrite:**
   ```bash
   sudo a2enmod rewrite
   sudo service apache2 restart
   ```

2. **The .htaccess file is already configured** in the `public/` directory

3. **Set your DocumentRoot** to point to the `public/` folder, or access via:
   ```
   http://localhost/ai-prompt-manager/public
   ```

#### Option B: Using PHP Built-in Server (Development Only)

```bash
cd ai-prompt-manager/public
php -S localhost:8000
```

Then access: `http://localhost:8000`

Note: Update BASE_URL to `http://localhost:8000` when using PHP built-in server

#### Option C: Using Nginx

Add to your Nginx configuration:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/ai-prompt-manager/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Step 4: Test the Installation

1. **Navigate to your application URL**
   - Apache: `http://localhost/ai-prompt-manager/public`
   - PHP server: `http://localhost:8000`

2. **Create a test account:**
   - Click "Register"
   - Fill in the form
   - Login

3. **Test features:**
   - Create a prompt
   - Add tags
   - Search for prompts
   - Create a collection

## Default Test Accounts (if you imported sample data)

- **Username:** john_doe | **Email:** john@example.com | **Password:** password123
- **Username:** jane_smith | **Email:** jane@example.com | **Password:** password123
- **Username:** ai_enthusiast | **Email:** ai@example.com | **Password:** password123

## Troubleshooting

### Problem: "Connection Error" message

**Solution:**
1. Check MySQL is running: `sudo service mysql status`
2. Verify database credentials in `config/database.php`
3. Ensure database exists: `SHOW DATABASES;` in MySQL

### Problem: 404 errors on all pages except homepage

**Solution:**
1. Enable mod_rewrite: `sudo a2enmod rewrite`
2. Check .htaccess exists in public/ directory
3. Ensure Apache AllowOverride is set to All

### Problem: Blank page after login

**Solution:**
1. Check PHP error logs: `/var/log/apache2/error.log`
2. Enable error display in `config/config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
3. Check session directory permissions

### Problem: CSS/JS not loading

**Solution:**
1. Verify BASE_URL in `config/config.php` is correct
2. Check file permissions: `chmod 644 assets/css/* assets/js/*`
3. Clear browser cache

## Production Deployment Checklist

Before deploying to production:

- [ ] Change SECRET_KEY to a random string
- [ ] Disable error display in config.php
- [ ] Use strong database password
- [ ] Enable HTTPS
- [ ] Set up regular database backups
- [ ] Configure proper file permissions (755 for directories, 644 for files)
- [ ] Update BASE_URL to your domain
- [ ] Enable PHP opcache for better performance
- [ ] Set up log rotation
- [ ] Configure firewall rules

## Performance Tips

1. **Enable OpCache** in php.ini:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.interned_strings_buffer=8
   opcache.max_accelerated_files=4000
   ```

2. **Use connection pooling** for database

3. **Enable browser caching** in .htaccess:
   ```apache
   <IfModule mod_expires.c>
       ExpiresActive On
       ExpiresByType text/css "access plus 1 month"
       ExpiresByType application/javascript "access plus 1 month"
   </IfModule>
   ```

## Security Recommendations

1. Keep PHP updated to the latest version
2. Use prepared statements (already implemented)
3. Validate all user input (already implemented)
4. Use HTTPS in production
5. Implement rate limiting for API endpoints
6. Regular security audits
7. Keep database credentials secure
8. Implement strong password policies

## Support

For issues, questions, or feature requests:
- Check the README.md file
- Review the code comments
- Create an issue in the repository

## Next Steps

After installation:
1. Customize the design in `assets/css/style.css`
2. Add more features in `src/Controllers/`
3. Extend the database schema as needed
4. Configure email notifications (future feature)
5. Set up automated backups

Enjoy your AI Prompt Manager! 🚀
