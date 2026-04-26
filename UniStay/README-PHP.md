# UniStay - PHP Version

A modern student accommodation discovery platform built with PHP. This is a full conversion from the original React/Node.js application to pure PHP with a consolidated file structure.

## Features

- **Browse Listings** - Search and filter student accommodation
- **Verified Properties** - Admin-verified listings ensure quality
- **Reviews & Ratings** - Student feedback and ratings
- **Direct Messaging** - Contact landlords directly
- **Favorites** - Save favorite listings
- **Landlord Dashboard** - Manage properties and inquiries
- **Admin Panel** - Moderation and verification tools
- **Multi-University Support** - Search by campus location

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Authentication**: Session-based with JWT tokens for API

## Project Structure

```
UniStay/
├── index.php                 # Main router
├── config.php               # Configuration
├── setup.php                # Database initialization
├── classes/
│   └── Database.php         # Database connection class
├── includes/
│   ├── functions.php        # Utility functions
│   ├── ui-components.php    # Reusable UI templates
│   └── layout.php           # Page layout templates
├── api/
│   ├── auth.php            # Authentication endpoints
│   ├── listings.php        # Listings CRUD
│   ├── favorites.php       # Favorites management
│   ├── reviews.php         # Reviews management
│   ├── inquiries.php       # Inquiries management
│   ├── messages.php        # Messaging
│   └── users.php           # User profiles
├── pages/
│   ├── home.php            # Home page
│   ├── browse-listings.php # Listings grid
│   ├── listing-details.php # Single listing
│   ├── favorites.php       # Favorites page
│   ├── messages.php        # Messaging UI
│   ├── landlord-dashboard.php # Landlord tools
│   ├── add-property.php    # Property management
│   ├── admin-panel.php     # Admin tools
│   ├── login.php           # Login page
│   ├── register.php        # Registration page
│   └── 404.php             # Error page
├── css/
│   └── main.css            # Consolidated stylesheet
├── js/
│   └── main.js             # Client-side utilities
└── uploads/                # User uploads directory
```

## Installation

### 1. Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB)
- Web server (Apache, Nginx, etc.)

### 2. Setup

```bash
# Clone/extract project
cd UniStay

# Configure database (edit config.php)
nano config.php
# Update DB_HOST, DB_NAME, DB_USER, DB_PASS

# Initialize database
php setup.php

# Run development server
php -S localhost:8000
```

### 3. Database Initialization

Access `http://localhost:8000/setup.php?init=1` or run:

```bash
php setup.php
```

This creates all necessary tables:
- users
- listings
- reviews
- favorites
- inquiries
- messages
- reports

## Usage

### For Students

1. **Register** at `/register` as a "Student"
2. **Browse** listings at `/browse`
3. **Filter** by university, room type, price
4. **Save favorites** for later
5. **Leave reviews** on properties
6. **Message landlords** directly
7. **View messages** at `/messages`

### For Landlords

1. **Register** at `/register` as a "Landlord"
2. **Add properties** via `/add-property`
3. **Manage listings** at `/dashboard`
4. **View inquiries** and respond
5. **Monitor reviews** and ratings
6. **Edit/delete** properties

### For Admin

1. **Login** with admin account
2. **Access** `/admin` panel
3. **Verify** pending listings
4. **Review** reported listings
5. **Manage** user accounts
6. **View** platform statistics

## API Endpoints

All endpoints return JSON and support Bearer token authentication.

### Authentication
- `POST /api/auth/register` - Create account
- `POST /api/auth/login` - Sign in
- `POST /api/auth/logout` - Sign out
- `GET /api/auth/me` - Current user

### Listings
- `GET /api/listings` - List all
- `GET /api/listings/{id}` - Get single
- `POST /api/listings` - Create (landlord only)
- `PUT /api/listings/{id}` - Update
- `DELETE /api/listings/{id}` - Delete

### Favorites
- `GET /api/favorites` - Get user favorites
- `POST /api/favorites` - Toggle favorite

### Reviews
- `GET /api/reviews?listing_id={id}` - Get reviews
- `POST /api/reviews` - Create review

### Inquiries
- `GET /api/inquiries` - List inquiries
- `POST /api/inquiries` - Create inquiry
- `PUT /api/inquiries/{id}` - Update status

### Messages
- `GET /api/messages?contact={email}` - Get conversation
- `POST /api/messages` - Send message

### Users
- `GET /api/users` - Get current profile
- `GET /api/users/{id}` - Get public profile
- `PUT /api/users` - Update profile
- `POST /api/users/change-password` - Change password

## Configuration

Edit `config.php` to customize:

```php
// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'unistay_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Security
define('JWT_SECRET', 'your_jwt_secret_key_change_this');
define('SESSION_TIMEOUT', 3600);

// Universities
define('UNIVERSITIES', [
    'University of Limpopo',
    'University of Venda',
    'University of Johannesburg'
]);
```

## Styling

The application uses a custom CSS framework defined in `css/main.css`. Tailwind CSS utility classes have been converted to standard CSS with custom properties (CSS variables).

Main color variables:
- `--primary: #2563eb` (Blue)
- `--success: #10b981` (Green)
- `--danger: #ef4444` (Red)
- `--warning: #f59e0b` (Orange)

## Security

The application includes:
- Password hashing with bcrypt
- Session-based authentication
- CSRF protection via form tokens (recommended to add)
- SQL injection prevention via parameterized queries
- Input sanitization and validation
- Role-based access control (RBAC)

## Database Schema

### Users
- Stores user profiles with roles (student, landlord, admin)
- Password hashing for security
- Email verification status

### Listings
- Property details with verification status
- Geographic coordinates for mapping
- Amenities stored as JSON
- Verification status tracking

### Reviews
- 1-5 star ratings
- Student reviews of properties
- Average rating calculations

### Favorites
- Many-to-many relationship between users and listings
- Unique constraint to prevent duplicates

### Inquiries
- Communication between students and landlords
- Status tracking (pending, approved, rejected, completed)

### Messages
- Direct messaging between users
- Read status tracking

## Performance Considerations

- Database indexes on frequently searched columns
- Full-text search on listings (title, description, address)
- Pagination for large result sets
- Session-based caching for user data

## Development Tips

### Adding a New Page

1. Create PHP file in `pages/` folder
2. Include layout: `require_once __DIR__ . '/../includes/layout.php';`
3. Start page: `startPage('Page Title');`
4. End page: `endPage();`
5. Add route to `index.php`

### Creating an API Endpoint

1. Create file in `api/` folder
2. Handle methods with `$_SERVER['REQUEST_METHOD']`
3. Use `requireAuth()` for protected endpoints
4. Return JSON with `jsonResponse()`

### Using Database

```php
$db = Database::getInstance();

// Query
$results = $db->fetchAll("SELECT * FROM listings");

// Single row
$listing = $db->fetchOne("SELECT * FROM listings WHERE id = ?");

// Insert
$db->execute("INSERT INTO listings ...");

// Escape input
$safe = $db->escape($userInput);
```

## Future Enhancements

- [ ] Image upload for properties
- [ ] Email notifications
- [ ] SMS integration
- [ ] Payment processing
- [ ] Advanced search filters
- [ ] Property availability calendar
- [ ] API rate limiting
- [ ] Caching layer
- [ ] Analytics dashboard

## Troubleshooting

### Database Connection Error
- Check `config.php` database credentials
- Ensure MySQL is running
- Verify database exists

### Pages Not Loading
- Check `.htaccess` mod_rewrite is enabled
- Verify PHP error logging is on
- Check `error_log` for PHP errors

### 404 Errors
- Ensure `mod_rewrite` is enabled in Apache
- Check URL routing in `index.php`
- Verify file permissions

## License

This project is licensed under the MIT License.

## Support

For issues or questions, please check the documentation or review the code comments.
