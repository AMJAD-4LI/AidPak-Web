# First Aid Emergency Information System

A professional, responsive website that provides first aid instructions for different emergencies with an admin panel to manage content.

## Tech Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Backend**: PHP (Core PHP, no frameworks)
- **Database**: MySQL
- **Development Environment**: XAMPP compatible

## Features

### User Frontend
- **Home Page** (`index.php`): Hero section, emergency cards, search bar
- **Categories Page** (`categories.php`): Browse emergencies by category
- **Detail Page** (`detail.php`): Full first aid instructions with symptoms, steps, and guidelines
- **Search Page** (`search.php`): Search emergencies by title, symptoms, or category
- **About Page** (`about.php`): Information about the system

### Admin Panel
- **Secure Login** (`admin/login.php`): Username/password authentication
- **Dashboard** (`admin/dashboard.php`): Overview with statistics and recent emergencies
- **Add Emergency** (`admin/add.php`): Create new emergency entries
- **Edit Emergency** (`admin/edit.php`): Update existing emergency information
- **Delete Emergency** (`admin/delete.php`): Remove emergencies
- **Manage Categories** (`admin/categories.php`): Add and manage emergency categories

## Database Design

### Tables

1. **users**: Admin user accounts
   - id (PK)
   - username
   - password (hashed)
   - created_at

2. **categories**: Emergency categories
   - id (PK)
   - name
   - description
   - created_at

3. **emergencies**: Emergency information
   - id (PK)
   - title
   - description
   - symptoms
   - steps (long text)
   - image
   - category_id (FK)
   - created_at

## Installation Instructions

### Prerequisites
- XAMPP (or any PHP/MySQL server)
- Web browser

### Step 1: Setup XAMPP
1. Download and install XAMPP from https://www.apachefriends.org/
2. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on "New" to create a new database
3. Name the database: `first_aid_db`
4. Click "Create"

### Step 3: Import Database Schema
1. Select the `first_aid_db` database
2. Click on "Import" tab
3. Choose the `database.sql` file from the project root
4. Click "Go" to import

**Alternatively**, you can run the SQL commands directly:
```bash
# Open MySQL command line or use phpMyAdmin SQL tab
mysql -u root -p < database.sql
```

### Step 4: Deploy Project Files
1. Copy the entire project folder to XAMPP htdocs:
   - Windows: `C:\xampp\htdocs\aidpak\`
   - Mac/Linux: `/Applications/XAMPP/htdocs/aidpak/`

### Step 5: Configure Database Connection
The `config.php` file is pre-configured for XAMPP defaults:
- Host: localhost
- Username: root
- Password: (empty)
- Database: first_aid_db

If your MySQL credentials are different, edit `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'first_aid_db');
```

### Step 6: Access the Application
- **Frontend**: http://localhost/aidpak/
- **Admin Panel**: http://localhost/aidpak/admin/login.php

## Default Admin Credentials

- **Username**: admin
- **Password**: admin123

**Important**: Change the default password after first login for security.

## Sample Data

The `database.sql` file includes:
- 1 admin user (admin/admin123)
- 6 categories
- 6 sample emergencies with complete information

## Project Structure

```
/aidpak
├── index.php              # Home page
├── categories.php         # Categories page
├── detail.php             # Emergency detail page
├── search.php             # Search page
├── about.php              # About page
├── config.php             # Database configuration
├── database.sql           # Database schema and sample data
├── /admin
│   ├── login.php          # Admin login
│   ├── dashboard.php      # Admin dashboard
│   ├── add.php            # Add emergency
│   ├── edit.php           # Edit emergency
│   ├── delete.php         # Delete emergency
│   ├── categories.php     # Manage categories
│   └── logout.php         # Logout
└── /assets
    ├── css/
    │   └── style.css      # Custom styles
    └── images/            # Emergency images (add your images here)
```

## Usage

### For Users
1. Visit the homepage to see featured emergencies
2. Use the search bar to find specific emergencies
3. Browse categories to see all emergencies
4. Click on any emergency to view detailed first aid instructions
5. Follow the step-by-step instructions in emergency situations

### For Admins
1. Login to the admin panel using credentials
2. View dashboard statistics and recent emergencies
3. Add new emergencies with complete information
4. Edit existing emergency information
5. Delete outdated emergencies
6. Manage emergency categories
7. Always call emergency services (911) in real emergencies

## Security Features

- Password hashing using PHP's password_hash()
- SQL injection prevention using prepared statements
- Session-based authentication
- Input validation and sanitization
- XSS prevention with htmlspecialchars()

## Customization

### Adding Images
1. Place emergency images in `/assets/images/` folder
2. When adding/editing emergencies, enter the image filename (e.g., `heart_attack.jpg`)
3. Images will be displayed on the detail page

### Modifying Styles
Edit `/assets/css/style.css` to customize:
- Color scheme
- Layout
- Typography
- Responsive breakpoints

### Adding More Categories
Use the admin panel at `admin/categories.php` to add new categories.

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Mobile browsers (iOS Safari, Chrome Mobile)

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config.php`
- Verify database name is `first_aid_db`

### Page Not Found (404)
- Ensure project is in correct htdocs folder
- Check URL is correct: `http://localhost/aidpak/`
- Verify Apache is running in XAMPP

### Admin Login Not Working
- Verify admin user exists in database
- Check password is correct (default: admin123)
- Clear browser cookies and try again

## Important Notice

This website provides general first aid information and is NOT a substitute for:
- Professional medical training
- Emergency medical services
- Certified first aid courses

**In a real emergency, always call emergency services (911 or your local emergency number) first.**

## License

This project is for educational purposes. Use it responsibly and always prioritize professional medical help in emergency situations.

## Support

For issues or questions:
- Check the troubleshooting section above
- Verify all installation steps were followed correctly
- Ensure XAMPP services are running

## Credits

Developed as a complete First Aid Emergency Information System with PHP, MySQL, and Bootstrap 5.
