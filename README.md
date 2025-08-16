# SEMS - Sports Equipment Management System

A comprehensive Laravel-based web application for managing sports equipment at the University of Baguio Physical Education Office.

## Features

### User Roles

#### 1. Users (Borrowers)
- Browse available/unavailable equipment
- Search, filter, and sort by category, availability, or keyword
- Add equipment to wishlist
- Reserve multiple items through a form with:
  - Name (auto-filled)
  - University email (@ubaguio.edu)
  - Contact number (optional)
  - Reason for reservation
- View reservation status (Pending, Approved, Denied, Completed)
- Receive email notifications for request updates
- View reservation history

#### 2. Managers
- Login to manage requests (approve, deny, add remarks)
- Manage categories and equipment inventory (CRUD)
- Track maintenance history and schedule next checks
- Mark damaged or lost equipment

#### 3. Admin
- Full access to all features
- Manage Manager accounts
- View comprehensive dashboard with:
  - Equipment utilization statistics
  - Top borrowed items
  - Pending requests
  - Overdue maintenance alerts
- Generate downloadable reports (PDF/Excel)
- Manage system settings (categories, roles, email templates)

### Key Features

- **Landing Page**: Equipment list with live availability, search/filter/sort, and details view
- **Reservation System**: Multi-item selection, form validation, email + in-app notifications
- **Inventory Management**: Categorized equipment, CRUD operations, multiple images, condition tracking
- **Maintenance Module**: Log maintenance history, upload proof, schedule next check
- **Reports**: Reservation trends, most borrowed items, damaged/missing list, overdue tracking
- **Notifications**: Approvals/denials, late returns, maintenance reminders
- **User Accounts**: University email verification, profile updates, history view

### Security Features

- Role-Based Access Control (RBAC)
- CSRF protection, input validation, and password hashing
- Email verification for all accounts
- Session timeout after inactivity
- Login attempt throttling to prevent brute-force attacks
- Audit logs for tracking actions
- HTTPS/SSL enforcement

### Database Backup

- Daily automated backups via Laravel Scheduler
- Manual backup option in Admin Panel
- Cloud backup storage integration (Google Drive/AWS S3)
- Encrypted backups with retention policy
- One-click restore option

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL/PostgreSQL database
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd SEMS
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in .env file**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sems_db
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database with sample data**
   ```bash
   php artisan db:seed
   ```

8. **Build frontend assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

## Default Accounts

After running the seeder, the following accounts are available:

- **Admin**: admin@ubaguio.edu / password
- **Manager**: manager@ubaguio.edu / password
- **Student**: student@ubaguio.edu / password

## Usage

### For Users
1. Register with a @ubaguio.edu email address
2. Browse available equipment
3. Add items to your reservation
4. Submit reservation request
5. Track status and receive notifications

### For Managers
1. Login with manager credentials
2. Approve/deny reservation requests
3. Manage equipment inventory
4. Update maintenance schedules

### For Admins
1. Login with admin credentials
2. Access admin dashboard at `/admin`
3. Manage all aspects of the system
4. Generate reports and analytics
5. Configure system settings

## API Endpoints

The system provides RESTful API endpoints for:
- Equipment management
- Reservation processing
- User management
- Reporting and analytics

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions, please contact the development team or create an issue in the repository.

## Changelog

### Version 1.0.0
- Initial release
- Basic equipment management
- Reservation system
- User role management
- Admin dashboard
- Basic reporting

## Roadmap

- [ ] Mobile app development
- [ ] Advanced analytics dashboard
- [ ] Integration with university systems
- [ ] QR code equipment tracking
- [ ] Automated maintenance scheduling
- [ ] Advanced reporting features
