# EventFlow - Modern Event Ticketing System

A modern, responsive event ticketing web application built with PHP, MySQL, HTML, and CSS.

## Features

### Authentication System
- User registration and login
- Role-based access (User, Organizer, Admin)
- Secure password hashing with PHP's password_hash()

### Home Page
- Modern event cards with hover effects
- Responsive grid layout
- Event search and filtering
- Professional SaaS-inspired design

### Event Details Page
- Large hero image display
- Clean, centered layout with card design
- Event information with icons
- Prominent booking button
- Mobile-responsive design

### Booking System
- Secure ticket booking with validation
- Real-time seat availability
- Transaction safety with database rollbacks
- Booking confirmation and history

### Organizer Dashboard
- Create and manage events
- Upload event images
- View booking statistics
- Edit existing events

### Admin Dashboard
- Comprehensive statistics (events, bookings, revenue)
- Recent bookings table
- User management
- System overview

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Styling**: Modern CSS with Grid, Flexbox, and CSS Variables
- **Security**: Prepared statements, password hashing, input validation

## Installation

1. **Prerequisites**
   - XAMPP/WAMP or similar PHP development environment
   - MySQL database
   - PHP 7.4 or higher

2. **Setup**
   - Clone or download the project to your web server root
   - Import the database structure (tables are created automatically)
   - Configure database connection in `db.php`
   - Make sure the `uploads/` directory is writable

3. **Database Configuration**
   - Update `db.php` with your database credentials
   - The application will automatically create required tables

4. **File Permissions**
   - Ensure `uploads/` directory has write permissions (755 or 777)

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'organizer', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Events Table
```sql
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    total_seats INT NOT NULL,
    available_seats INT NOT NULL,
    image VARCHAR(255),
    price DECIMAL(10,2) DEFAULT 0.00,
    organizer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(user_id)
);
```

### Bookings Table
```sql
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    tickets INT NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id)
);
```

## File Structure

```
Event_Ticketing/
├── db.php                 # Database connection and setup
├── index.php             # Home page with event listings
├── login.php             # User login page
├── register.php          # User registration page
├── navbar.php            # Navigation component
├── event_details.php     # Event details and booking page
├── book_event.php        # Booking processing
├── create_event.php      # Event creation for organizers
├── my_events.php         # Organizer's event management
├── my_bookings.php       # User's booking history
├── admin_dashboard.php   # Admin dashboard
├── logout.php            # Logout handler
├── style.css             # Modern CSS styling
└── uploads/              # Event image storage
```

## Security Features

- **Password Hashing**: Uses PHP's password_hash() and password_verify()
- **Prepared Statements**: All database queries use prepared statements
- **Input Validation**: Server-side validation for all forms
- **Session Management**: Secure session handling
- **File Upload Security**: Image type validation and secure file handling

## Modern UI Design

The application features a clean, modern design inspired by popular SaaS applications:

- **Color Scheme**: Professional blue and gray palette
- **Typography**: Clean, readable fonts with proper hierarchy
- **Cards**: Subtle shadows and rounded corners
- **Buttons**: Gradient backgrounds with hover effects
- **Responsive**: Mobile-first design that works on all devices
- **Animations**: Smooth transitions and hover effects

## Usage

1. **Register** as a user, organizer, or admin
2. **Browse Events** on the home page
3. **View Event Details** with full information
4. **Book Tickets** securely
5. **Manage Events** (organizers) or **View Dashboard** (admins)

## Browser Support

- Chrome 70+
- Firefox 65+
- Safari 12+
- Edge 79+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.