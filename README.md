# 🏥 Care Group

> A comprehensive Hospital & Clinic Management System built with modern web technologies

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-00758F?style=flat&logo=mysql)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-563D7C?style=flat&logo=bootstrap)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Active-brightgreen?style=flat)]()

---

## 📋 Overview

**Care Group** is a robust, full-featured web application designed to streamline hospital and clinic operations. It provides an intuitive interface for managing doctors, patients, appointments, and medical services with role-based access control and a responsive design that works seamlessly across all devices.

Whether you're running a small clinic or a multi-location healthcare facility, Care Group delivers the tools you need for efficient patient care and staff management.

---

## ✨ Key Features

| Feature | Description |
|---------|-------------|
| 🔐 **Role-Based Authentication** | Secure login system for Admin, Doctors, and Patients with session management |
| 📊 **Admin Dashboard** | Comprehensive dashboard for system oversight and management |
| 👨‍⚕️ **Doctor Management** | Add, edit, and manage doctor profiles with specializations |
| 👥 **Patient Management** | Patient registration, profile management, and medical history tracking |
| 📅 **Appointment System** | Book, view, and manage appointments with availability scheduling |
| 🏙️ **City Management** | Configure available cities for location-based services |
| 📚 **Medical Information** | Disease database, prevention tips, and treatment cures |
| 📰 **Medical News** | Share and manage medical news and updates |
| 📱 **Responsive Design** | Mobile-first approach with Bootstrap 5 for perfect display on all devices |
| 🎨 **Modern UI/UX** | Clean, professional interface with intuitive navigation |
| 💾 **Data Persistence** | Reliable MySQL database with proper relational structure |

---

## 🛠️ Technologies Used

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Custom styling and responsive design
- **Bootstrap 5.3** - UI framework and components
- **JavaScript** - Client-side interactivity and validation

### Backend
- **PHP 7.4+** - Server-side logic and API handling
- **MySQL 8.0+** - Relational database management

### Tools & Libraries
- **Font Awesome 6.5.1** - Icon library
- **jQuery** (optional) - DOM manipulation
- **Git** - Version control

---

## 📂 Project Structure

```
care_group_website/
├── admin/                          # Admin panel
│   ├── includes/                   # Admin-specific includes
│   ├── dashboard.php               # Admin dashboard
│   ├── doctors.php                 # Manage doctors
│   ├── patients.php                # Manage patients
│   ├── appointments.php            # View appointments
│   ├── cities.php                  # Manage cities
│   ├── diseases.php                # Manage diseases
│   ├── cures.php                   # Manage cures
│   ├── news.php                    # Manage medical news
│   └── config.php                  # Admin configuration
├── doctor/                         # Doctor panel
│   ├── dashboard.php               # Doctor dashboard
│   ├── availability.php            # Set availability
│   ├── appointments.php            # View appointments
│   ├── profile.php                 # Doctor profile
│   └── config.php                  # Doctor configuration
├── config/                         # Application configuration
│   └── database.php                # Database connection settings
├── includes/                       # Shared components
│   ├── navbar.php                  # Navigation bar
│   ├── footer.php                  # Footer
│   └── patient_sidebar.php         # Patient sidebar
├── uploads/                        # User uploads
│   ├── doctors/                    # Doctor images
│   └── patients/                   # Patient images
├── index.php                       # Home page
├── login.php                       # User login
├── register.php                    # Patient registration
├── doctors.php                     # Doctor listing
├── appointments.php                # Patient appointments
├── styles.css                      # Global styles
├── scripts.js                      # Global scripts
├── care_db.sql                     # Database schema
└── README.md                       # Documentation
```

---

## 🚀 Installation Guide

### Prerequisites
- **PHP 7.4 or higher**
- **MySQL 8.0 or higher**
- **Apache/Nginx Web Server**
- **Git** (optional, for cloning)

### Step 1: Clone the Repository

```bash
git clone https://github.com/yourusername/care-group.git
cd care_group_website
```

Or download the ZIP file and extract it to your web server directory (e.g., `htdocs` for XAMPP).

### Step 2: Import Database

1. Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`)
2. Create a new database named `care_group_db`
3. Click on the database and go to **Import**
4. Select `care_db.sql` from the project root
5. Click **Import**

**Alternative (via command line):**
```bash
mysql -u root -p care_group_db < care_db.sql
```

### Step 3: Configure Database Connection

Edit `config/database.php` and update the credentials:

```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Add your MySQL password
define('DB_NAME', 'care_group_db');
?>
```

### Step 4: Start Apache & MySQL

**Using XAMPP:**
- Open XAMPP Control Panel
- Start **Apache** and **MySQL** modules

**Using WAMP/LAMP:**
- Follow your installation's startup procedure

### Step 5: Access the Application

Open your browser and navigate to:
```
http://localhost/care_group_website/
```

---

## 🔑 Default Login Credentials

> ⚠️ **Security Notice:** Change these credentials immediately after first login!

### Admin Login
```
Email:    admin@caregroup.com
Password: admin123
```

**Access:** `http://localhost/care_group_website/admin/login.php`

### Doctor Login
```
Email:    doctor@caregroup.com
Password: doctor123
```

**Access:** `http://localhost/care_group_website/doctor/login.php`

### Patient Login
```
Email:    patient@caregroup.com
Password: patient123
```

**Access:** `http://localhost/care_group_website/login.php`

---

## 📸 Screenshots

### 🏠 Home Page
![Home Page Placeholder](https://via.placeholder.com/800x400?text=Home+Page)

### 👨‍⚕️ Doctors Directory
![Doctors List](https://via.placeholder.com/800x400?text=Doctors+Directory)

### 📅 Appointment Booking
![Appointments](https://via.placeholder.com/800x400?text=Appointment+Booking)

### 📊 Admin Dashboard
![Admin Dashboard](https://via.placeholder.com/800x400?text=Admin+Dashboard)

### 👥 Patient Dashboard
![Patient Dashboard](https://via.placeholder.com/800x400?text=Patient+Dashboard)

---

## 🎯 Future Improvements

- [ ] **Email Notifications** - Send appointment reminders and updates via email
- [ ] **SMS Integration** - Support SMS notifications for patients
- [ ] **Payment Gateway** - Integrate online payment for appointment booking
- [ ] **Medical Reports** - Generate and download medical reports
- [ ] **Prescription Management** - Digital prescription system
- [ ] **Staff Management** - Add support for nurses and staff
- [ ] **Multi-language Support** - Internationalization (i18n)
- [ ] **API Development** - RESTful API for mobile apps
- [ ] **Advanced Analytics** - Dashboard statistics and charts
- [ ] **Appointment Reminders** - Automated reminder system
- [ ] **Feedback System** - Patient feedback and ratings
- [ ] **Two-Factor Authentication** - Enhanced security

---

## 🤝 Contributing

We welcome contributions from the community! Here's how you can help:

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/AmazingFeature`)
3. **Commit** your changes (`git commit -m 'Add some AmazingFeature'`)
4. **Push** to the branch (`git push origin feature/AmazingFeature`)
5. **Open** a Pull Request

### Contribution Guidelines
- Follow the existing code style
- Update documentation as needed
- Test thoroughly before submitting
- Write clear commit messages

---

## 📝 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

### What this means:
✅ You can use this for commercial projects  
✅ You can modify and distribute it  
✅ You must include the license and copyright notice  

---

## 👨‍💻 Author

**Care Group Development Team**

- 📧 Email: [contact@caregroup.com](mailto:contact@caregroup.com)
- 🌐 Website: [www.caregroup.com](https://www.caregroup.com)
- 💼 LinkedIn: [Care Group](https://linkedin.com/company/caregroup)

---

## 📞 Support & Documentation

For detailed documentation and support:

- 📖 [User Manual](docs/USER_MANUAL.md)
- 🔧 [Installation Troubleshooting](docs/TROUBLESHOOTING.md)
- 🐛 [Report Issues](https://github.com/yourusername/care-group/issues)
- 💬 [Discussions](https://github.com/yourusername/care-group/discussions)

---

## 🙏 Acknowledgments

- Built with [Bootstrap 5](https://getbootstrap.com/)
- Icons from [Font Awesome](https://fontawesome.com/)
- Inspired by modern healthcare management systems
- Thanks to all contributors and users

---

<div align="center">

**⭐ If you find this project helpful, please consider giving it a star!**

Made with ❤️ by the Care Group Team

![Visitors](https://visitor-badge.glitch.me/badge?page_id=caregroup)

</div>
