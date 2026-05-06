# Snuggle Paws - Pet Care & Adoption Platform

A comprehensive web-based platform for pet adoption, veterinary booking, product ordering, and animal rescue operations.

## 🐾 Features

### User Features
- **User Registration & Login** - Secure account creation and authentication
- **Pet Adoption** - Browse and adopt available pets
- **Veterinary Booking** - Schedule appointments with veterinarians
- **Product Ordering** - Shop for pet products from verified sellers
- **Appointment Management** - View, reschedule, and cancel vet appointments
- **Lost Animal Reporting** - Report lost or found animals

### Seller Features
- **Seller Dashboard** - Manage products and store
- **Product Management** - Add and update products
- **Order Management** - Track seller orders
- **Store Settings** - Configure seller store information

### Veterinarian Features
- **Vet Dashboard** - Manage appointments and patients
- **Appointment Scheduling** - View and manage bookings
- **Send Notifications** - Notify users about appointments

### Rescue Team Features
- **Rescue Dashboard** - Manage rescue operations
- **Rescued Animal Records** - Track and manage rescued animals
- **Team Settings** - Configure rescue team information

### Admin Features
- **Admin Dashboard** - Overall system management
- **User Management** - Add, edit, and delete users
- **System Configuration** - Manage admin settings

## 📁 Project Structure

```
├── admin/                      # Admin-related pages
├── 01Boostrap/                # Bootstrap CSS & JS libraries
├── photos/                    # Image uploads directory
├── uploads/                   # File uploads directory
├── vendor/                    # Composer dependencies (PHPMailer)
├── new one/                   # Alternative UI designs
├── Adoption pages             # Pet adoption functionality
├── Booking pages              # Vet appointment booking
├── Product pages              # Product ordering system
├── Seller pages               # Seller dashboard & management
├── Rescue pages               # Rescue team operations
├── Authentication pages       # Login, registration, password reset
└── Configuration files        # composer.json, database configs
```

## 🛠️ Technologies Used

- **Backend**: PHP
- **Frontend**: HTML5, CSS3, Bootstrap
- **Database**: MySQL
- **Email**: PHPMailer (Composer)
- **Package Manager**: Composer

## 📋 Key Pages

### Authentication
- `SnugglepawsLogin.php` - Main login page
- `RegisterNow.php` - User registration
- `ForgotPassword.php` - Password recovery
- `VerifyCode.php` - Email verification

### Adoption System
- `adoption.php` - Browse adoptable pets
- `adoptpet notlogin.php` - Adoption without login
- `store adoptid.php` - Store adoption info
- `update adoption.php` - Update adoption records

### Veterinary Services
- `bookingvet.php` - Book vet appointments
- `vethomepage.php` - Veterinarian dashboard
- `reshedule appointment.php` - Reschedule bookings
- `cancelAppointment.php` - Cancel appointments

### Product System
- `ProductOrder.php` - Product ordering interface
- `cart.php` - Shopping cart management
- `orderPayment.php` - Payment processing
- `seller store.php` - Seller's store page

### Rescue Operations
- `rescueteam.php` - Rescue team dashboard
- `rescuedanimal.php` - Rescued animal records
- `ReportNow.php` - Report animals needing rescue

## 🚀 Installation

1. Clone the repository:
```bash
git clone git@github.com:nethma030128/Snuggle_Paw.git
cd Snuggle_Paw
```

2. Install dependencies:
```bash
composer install
```

3. Set up your database:
   - Create a MySQL database
   - Import database schema (if available)

4. Configure database connection:
   - Update database credentials in configuration files

5. Create necessary directories:
```bash
mkdir -p photos uploads
chmod 755 photos uploads
```

6. Start your PHP server:
```bash
php -S localhost:8000
```

7. Open in browser:
```
http://localhost:8000
```

## 📧 Email Configuration

The application uses PHPMailer for sending emails (appointments, password reset, notifications). Configure SMTP settings in the mail-sending files.

## 🔐 Security Notes

- Implement proper input validation for all user inputs
- Use prepared statements to prevent SQL injection
- Hash passwords using PHP's `password_hash()` function
- Implement CSRF protection for forms
- Validate file uploads

## 📝 Database Structure

The application likely includes tables for:
- Users (customers, vets, sellers, admins, rescue team)
- Pets & Adoptions
- Veterinary Appointments
- Products & Orders
- Rescue Operations
- Payments & Transactions

## 🤝 Contributing

Feel free to fork and submit pull requests for any improvements.

## 📄 License

This project is private. All rights reserved.

## ✉️ Contact

For inquiries or support, please contact the project owner.

---

**Last Updated**: May 2026
