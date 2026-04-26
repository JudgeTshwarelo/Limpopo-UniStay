# UniStay PHP - Quick Start Guide

## ⚡ 5-Minute Setup

### Prerequisites
- PHP 7.4+ installed
- MySQL 5.7+ installed and running
- Windows/Mac/Linux

### Step 1: Configure Database

Edit `config.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'unistay_db');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
define('DB_PORT', 3306);
```

### Step 2: Initialize Database

```bash
cd c:\Users\250005414\Desktop\UniStay
php setup.php
```

Output should show: **"Database setup completed successfully!"**

### Step 3: Start Development Server

```bash
php -S localhost:8000
```

### Step 4: Access Application

Open browser to: **http://localhost:8000**

---

## 🚀 First Actions

### As a Student
1. Go to `/register` → Choose "Student" role
2. Select your university (required for students)
3. Browse listings at `/browse`
4. Click a listing to see details, reviews, and message landlord
5. Add to favorites with the heart icon
6. Leave reviews after viewing a property

### As a Landlord
1. Go to `/register` → Choose "Landlord" role
2. Go to `/dashboard`
3. Click "+ Add New Property"
4. Fill in property details and submit
5. Monitor inquiries and messages
6. Edit/delete properties from dashboard

### As Admin
1. Create user account with `role = 'admin'` in database
2. Go to `/admin`
3. Verify pending listings
4. Review reported listings
5. Manage user accounts

---

## 📁 Project Structure

```
api/              → API endpoints (JSON responses)
classes/          → Database class
css/              → Consolidated stylesheet
includes/         → Functions, UI components, layout
js/               → Client-side utilities
pages/            → Individual page files
uploads/          → User uploads (create this folder)
logs/             → Activity logs (create this folder)
config.php        → Configuration
index.php         → Main router
setup.php         → Database initialization
.htaccess         → URL rewriting
```

---

## 🔗 Important URLs

| Page | URL |
|------|-----|
| Home | `/` |
| Browse | `/browse` |
| Listing Details | `/listing/{id}` |
| Favorites | `/favorites` |
| Messages | `/messages` |
| Landlord Dashboard | `/dashboard` |
| Add Property | `/add-property` |
| Admin Panel | `/admin` |
| Login | `/login` |
| Register | `/register` |
| Logout | `/logout` |

---

## 🔑 API Endpoints

All API calls require `Content-Type: application/json`

### Example: List Listings
```bash
curl http://localhost:8000/api/listings
```

### Example: Create Listing (Landlord)
```bash
curl -X POST http://localhost:8000/api/listings \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "title": "2 Bedroom Apartment",
    "price_per_month": 3000,
    "room_type": "apartment",
    "university": "University of Johannesburg",
    "address": "123 Main St"
  }'
```

### Example: Leave Review
```bash
curl -X POST http://localhost:8000/api/reviews \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "listing_id": "abc123",
    "rating": 5,
    "comment": "Great place!"
  }'
```

---

## 📝 Database Tables

### users
- id, email, name, password_hash, role, university, phone, bio, avatar_url

### listings
- id, landlord_email, title, description, price_per_month, room_type, university, address, latitude, longitude, verification_status, availability_status

### reviews
- id, listing_id, reviewer_email, rating, comment, created_at

### favorites
- id, listing_id, user_email, created_at

### inquiries
- id, listing_id, student_email, landlord_email, message, inquiry_type, status

### messages
- id, sender_email, receiver_email, content, is_read, created_at

### reports
- id, listing_id, reporter_email, reason, status, created_at

---

## 🔐 User Roles

### Student
- Browse and filter listings
- Leave reviews and ratings
- Message landlords
- Save favorites
- View inquiry status

### Landlord
- Add/edit/delete properties
- Receive inquiries from students
- Respond to messages
- View reviews and ratings
- Access analytics dashboard

### Admin
- Verify pending listings
- Review reported listings
- Manage user accounts
- View platform statistics
- Reject inappropriate content

---

## 🛠️ Common Tasks

### Add Test Listings

```sql
INSERT INTO listings (id, landlord_email, title, description, price_per_month, room_type, university, address, rooms_available, verification_status) 
VALUES 
('list001', 'landlord@test.com', 'Cozy 1-Bedroom', 'Near campus', 2500, 'single_room', 'University of Johannesburg', '123 Main St', 1, 'pending'),
('list002', 'landlord@test.com', '2-Bed Apartment', 'Modern amenities', 4000, 'apartment', 'University of Limpopo', '456 Oak Ave', 2, 'pending');
```

### Create Test User

```sql
INSERT INTO users (id, email, name, password_hash, role, university) 
VALUES 
('user001', 'student@test.com', 'John Student', '$2y$10$...', 'student', 'University of Johannesburg');
```

### Verify a Listing

```sql
UPDATE listings SET verification_status = 'verified' WHERE id = 'list001';
```

---

## 🐛 Troubleshooting

### "Database connection failed"
- Check credentials in `config.php`
- Ensure MySQL is running: `mysql -u root -p`
- Run `setup.php` again

### "Page not found (404)"
- Check `.htaccess` is in root directory
- Enable `mod_rewrite` in Apache config
- Try adding `index.php` to URL explicitly

### "Permission denied" on uploads
- Create `uploads/` folder: `mkdir uploads`
- Set permissions: `chmod 755 uploads`
- Same for `logs/` and `temp/` folders

### "Blank page or errors"
- Check browser console (F12)
- Check PHP error log
- Enable error display in config

---

## 📊 Features Overview

✅ **Complete Features**
- User authentication (register/login)
- Property listing management
- Advanced search and filtering
- Review and rating system
- Direct messaging
- Favorites/wishlist
- Admin verification system
- User roles (student, landlord, admin)
- Responsive design
- Database logging

🔄 **Optional Enhancements**
- Image uploads for properties
- Email notifications
- Payment integration
- Real-time notifications
- Advanced analytics
- Mobile app

---

## 📚 Documentation

- **README-PHP.md** - Complete API and feature documentation
- **CONVERSION-SUMMARY.md** - Details of React → PHP conversion
- **config.php** - Configuration options
- **includes/functions.php** - Utility function reference
- **includes/ui-components.php** - Template component reference

---

## 💡 Tips for Development

1. **Add logging** - Use `logAction()` function to track user activities
2. **Database queries** - Always use `$db->escape()` to prevent SQL injection
3. **Authentication** - Use `requireAuth()` for protected endpoints
4. **Error handling** - Use try-catch blocks in API endpoints
5. **CSS styling** - Modify `css/main.css` for custom styling
6. **Templates** - Add functions to `includes/ui-components.php` for reusable HTML

---

## 🚀 Deployment Checklist

- [ ] Update `config.php` with production database
- [ ] Change `JWT_SECRET` in config.php
- [ ] Set `DB_HOST` to production server
- [ ] Create `uploads/`, `logs/`, `temp/` directories
- [ ] Set proper file permissions (755 for dirs, 644 for files)
- [ ] Enable HTTPS
- [ ] Set up SSL certificate
- [ ] Configure email sending (optional)
- [ ] Review security settings in `.htaccess`
- [ ] Set up database backups
- [ ] Test all pages and API endpoints

---

## 📞 Support

For issues:
1. Check browser console for JavaScript errors
2. Check PHP error logs
3. Verify database credentials
4. Review the included documentation
5. Check that all required directories exist

---

**Happy Building! 🎉**

Questions? Check the README-PHP.md file for detailed documentation.
