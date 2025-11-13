# 🚌 Bus Ticket Reservation System

A comprehensive web-based bus ticket reservation and management system built with Laravel. This platform enables passengers to book seats, drivers to manage schedules, and owners to oversee operations.

## 📋 Table of Contents

- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Database Setup](#-database-setup)
- [Usage](#-usage)
- [Project Structure](#-project-structure)
- [API Routes](#-api-routes)
- [Testing](#-testing)
- [Contributing](#-contributing)
- [License](#-license)

## ✨ Features

### For Passengers
- **User Registration & Authentication** - Secure signup and login system
- **Seat Reservation** - Browse and book available seats
- **Live Payment Processing** - Integration with Stripe for secure payments
- **Passenger Dashboard** - View booking history and manage reservations
- **Real-time Seat Availability** - Check live seat status

### For Drivers
- **Driver Dashboard** - Manage schedules and view assigned routes
- **Schedule Management** - Set and update trip schedules
- **Seat Status Checking** - Monitor seat occupancy in real-time
- **Payment Verification** - Verify passenger payment status

### For Bus Owners
- **Fleet Management** - Manage multiple buses and routes
- **Driver Assignment** - Assign drivers to specific buses and routes
- **Revenue Tracking** - Monitor bookings and payments

### General Features
- Role-based access control (Passenger, Driver, Owner)
- Responsive design for mobile and desktop
- Secure payment gateway integration
- Real-time data updates
- Comprehensive reporting

## 🛠 Tech Stack

- **Framework**: Laravel 11.x
- **PHP**: 8.2+
- **Database**: MySQL/PostgreSQL
- **Frontend**: Blade Templates, Vite
- **Payment**: Stripe API
- **Authentication**: Laravel built-in auth
- **Asset Bundling**: Vite

## 📦 Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL 8.0+ or PostgreSQL 13+
- Apache/Nginx web server
- Stripe Account (for payment processing)

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/bus-reservation-system.git
cd prohectauth
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Environment Setup

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

## ⚙️ Configuration

### Database Configuration

Edit your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bus_reservation
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Stripe Payment Configuration

Add your Stripe API keys to `.env`:

```env
STRIPE_KEY=your_stripe_public_key
STRIPE_SECRET=your_stripe_secret_key
```

### Mail Configuration (Optional)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@busreservation.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 🗄 Database Setup

### Run Migrations

```bash
# Create all database tables
php artisan migrate
```

### Seed Database (Optional)

```bash
# Populate with sample data
php artisan db:seed
```

### Fresh Migration (Reset & Migrate)

```bash
# Warning: This will delete all data
php artisan migrate:fresh --seed
```

## 🎯 Usage

### Start Development Server

```bash
# Start Laravel development server
php artisan serve

# In another terminal, start Vite
npm run dev
```

Access the application at `http://localhost:8000`

### Default Login Credentials

After seeding, you can use:

**Passenger:**
- Email: passenger@example.com
- Password: password

**Driver:**
- Email: driver@example.com
- Password: password

**Owner:**
- Email: owner@example.com
- Password: password

## 📁 Project Structure

```
prohectauth/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthenticationController.php
│   │       ├── RegistrationController.php
│   │       ├── PasengerDashboard.php
│   │       ├── DriverDashboard.php
│   │       ├── UserSeatReservation.php
│   │       ├── DriverseatSchedule.php
│   │       ├── UserLiveSeatPayment.php
│   │       └── StripePayment.php
│   └── Models/
│       ├── UserAuthentication.php
│       ├── Passenger.php
│       ├── BusDrive.php
│       ├── BusOwner.php
│       ├── Buses.php
│       ├── Route.php
│       ├── SeatReservation.php
│       ├── Ticket.php
│       └── LivePayment.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── webpage/          # Passenger views
│   │   └── driverpages/      # Driver views
│   └── js/
├── routes/
│   └── web.php
├── public/
└── storage/
```

## 🛣 API Routes

### Authentication Routes

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | `/login` | `AuthenticationController@login` | Show login form |
| POST | `/login` | `AuthenticationController@loginvalidation` | Process login |
| POST | `/logout` | `AuthenticationController@logout` | Logout user |
| GET | `/register` | `RegistrationController@registershow` | Show registration form |
| POST | `/register` | `RegistrationController@registervalidation` | Process registration |

### Passenger Routes

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | `/passenger/dashboard` | `PasengerDashboard@showPassngerDasboard` | Passenger dashboard |
| GET | `/SeatResever` | `UserSeatReservation@ShowSeatReservation` | Show seat selection |
| POST | `/SeatResever` | `UserSeatReservation@StoreReservationDetails` | Store reservation |
| GET | `/livePayment` | `UserLiveSeatPayment@showLivePayment` | Show payment page |
| POST | `/livePayment` | `UserLiveSeatPayment@getLivePayment` | Process payment |

### Driver Routes

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | `/driver/dashboard` | `DriverDashboard@showDriverDasboard` | Driver dashboard |
| GET | `/SetSchedule` | `DriverseatSchedule@ShowSetSchedule` | Show schedule form |
| POST | `/SetSchedule` | `DriverseatSchedule@DetailsSchedule` | Save schedule |
| GET | `/PaymentCheck` | `DriverSeatCheck@ShowDriverSeatDetails` | Check seat payments |

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=AuthenticationTest

# Run with coverage
php artisan test --coverage
```

## 🔐 Security

- All passwords are hashed using bcrypt
- CSRF protection enabled on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection through Blade templating
- Secure payment processing via Stripe

## 🐛 Troubleshooting

### Common Issues

**Issue: "Class not found" error**
```bash
composer dump-autoload
```

**Issue: Permission denied on storage**
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

**Issue: Vite not loading assets**
```bash
npm run build
php artisan config:clear
```

**Issue: Database connection error**
- Verify your `.env` database credentials
- Ensure MySQL/PostgreSQL service is running
- Check database exists: `CREATE DATABASE bus_reservation;`

## 📝 Development Workflow

### Adding a New Feature

1. Create feature branch: `git checkout -b feature/new-feature`
2. Create migration: `php artisan make:migration create_table_name`
3. Create model: `php artisan make:model ModelName`
4. Create controller: `php artisan make:controller ControllerName`
5. Add routes in `routes/web.php`
6. Create views in `resources/views`
7. Test thoroughly
8. Commit and push: `git push origin feature/new-feature`

### Code Style

This project follows PSR-12 coding standards. Run linting:

```bash
./vendor/bin/pint
```

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Contribution Guidelines

- Write clear commit messages
- Follow PSR-12 coding standards
- Add tests for new features
- Update documentation as needed
- Ensure all tests pass before submitting PR

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Authors

- **Your Name** - *Initial work* - [YourGitHub](https://github.com/yourusername)

## 🙏 Acknowledgments

- Laravel Framework
- Stripe Payment Gateway
- All contributors who helped with this project

## 📞 Support

For support, email support@busreservation.com or open an issue in the repository.

## 🔄 Changelog

### Version 1.0.0 (Current)
- Initial release
- User authentication system
- Seat reservation functionality
- Payment integration
- Dashboard for passengers and drivers
- Schedule management

---

**Made with ❤️ using Laravel**
