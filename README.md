# AI Prompt Manager

A comprehensive web application for storing, organizing, and sharing AI prompts built with PHP and MySQL.

## Features

✅ **User Authentication**
- User registration and login
- Secure password hashing
- Session management

✅ **Prompt Management**
- Create, edit, and delete prompts
- Public/private prompt visibility
- Rich text prompt content
- View counter

✅ **Tagging System**
- Add multiple tags to prompts
- Tag-based search and filtering
- Popular tags display

✅ **Search & Discovery**
- Full-text search across prompts
- Filter by tags
- Browse public prompts

✅ **Rating System**
- 5-star rating system
- User reviews
- Average rating display

✅ **Collections**
- Create prompt collections
- Organize prompts into groups
- Export collections to JSON

✅ **Responsive Design**
- Mobile-friendly interface
- Modern gradient UI
- Clean and intuitive layout

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional, for future dependencies)

### Setup Steps

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd ai-prompt-manager
   ```

2. **Configure database**
   - Create a MySQL database named `ai_prompt_manager`
   - Import the schema:
   ```bash
   mysql -u root -p ai_prompt_manager < database/schema.sql
   ```

3. **Update database credentials**
   - Edit `config/database.php` and update:
     - `$host` (default: localhost)
     - `$username` (default: root)
     - `$password` (default: empty)
     - `$db_name` (default: ai_prompt_manager)

4. **Configure application settings**
   - Edit `config/config.php` and update:
     - `BASE_URL` to match your server path
     - `SECRET_KEY` to a random secure string

5. **Set up web server**

   **For Apache:**
   - Copy `.htaccess` to the public directory
   - Ensure mod_rewrite is enabled
   - Point your DocumentRoot to `/path/to/ai-prompt-manager/public`

   **For Nginx:**
   Add this to your server configuration:
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```

6. **Set permissions**
   ```bash
   chmod 755 public
   chmod 644 public/index.php
   ```

7. **Access the application**
   - Navigate to `http://localhost/ai-prompt-manager/public` in your browser
   - Or your configured domain/subdomain

## Directory Structure

```
ai-prompt-manager/
├── config/                 # Configuration files
│   ├── config.php         # Application configuration
│   └── database.php       # Database connection
├── database/              # Database files
│   └── schema.sql         # Database schema
├── public/                # Public web directory
│   ├── index.php         # Application entry point
│   └── assets/           # Static assets
│       ├── css/
│       └── js/
├── src/                   # Application source code
│   ├── Controllers/      # Request handlers
│   └── Models/           # Database models
├── templates/             # View templates
│   ├── auth/            # Authentication views
│   ├── prompts/         # Prompt views
│   ├── collections/     # Collection views
│   ├── header.php       # Page header
│   ├── footer.php       # Page footer
│   └── home.php         # Homepage
└── README.md             # This file
```

## Usage

### Creating an Account
1. Click "Register" in the navigation
2. Fill in username, email, and password
3. Submit to create your account

### Managing Prompts
1. Login to your account
2. Click "Create Prompt"
3. Enter title, description, and prompt content
4. Add tags (comma-separated)
5. Choose public/private visibility
6. Submit to save

### Organizing with Collections
1. Go to "Collections" in the navigation
2. Click "Create Collection"
3. Name your collection and add description
4. View collections to see contained prompts
5. Export collections as JSON

### Rating Prompts
1. View any public prompt
2. Click on the star rating (1-5 stars)
3. Optionally add a review
4. Submit your rating

## Security Features

- CSRF token protection
- SQL injection prevention via prepared statements
- XSS protection via output escaping
- Secure password hashing (bcrypt)
- Input validation and sanitization

## Database Schema

### Tables
- `users` - User accounts
- `prompts` - Prompt storage
- `tags` - Tag definitions
- `prompt_tags` - Prompt-tag relationships
- `ratings` - Prompt ratings and reviews
- `collections` - Prompt collections
- `collection_prompts` - Collection-prompt relationships

## Customization

### Changing Colors
Edit `assets/css/style.css` and modify the gradient colors in:
- `.navbar` background
- `.btn-primary` background
- `.hero h1` gradient

### Adding Features
1. Create new model in `src/Models/`
2. Create controller in `src/Controllers/`
3. Add route in `public/index.php`
4. Create template in `templates/`

## Troubleshooting

### "Connection Error" message
- Check database credentials in `config/database.php`
- Ensure MySQL server is running
- Verify database exists

### 404 errors
- Check Apache mod_rewrite is enabled
- Verify .htaccess file in public directory
- Check BASE_URL in config.php

### Blank page after login
- Check session.save_path permissions
- Enable error reporting in config.php
- Check PHP error logs

## Contributing

Contributions are welcome! Please feel free to submit pull requests or open issues for bugs and feature requests.

## License

This project is open source and available under the MIT License.

## Credits

Built with PHP, MySQL, and modern web technologies.
