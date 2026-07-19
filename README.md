# E-Vaccination System

A comprehensive, modern, and feature-rich Web Portal designed to replace manual vaccination tracking with a digital, streamlined experience. It contains dedicated portals for **Parents**, **Admins**, and **Hospitals** to manage immunization records, appointments, and vaccine inventory efficiently.

---

## 📋 Table of Contents

- [Features](#-features)
- [System Requirements](#-system-requirements)
- [Installation Guide](#-installation-guide)
- [Database Setup](#-database-setup)
- [Default Login Credentials](#-default-login-credentials)
- [User Roles & Functionality](#-user-roles--functionality)
- [Project Structure](#-project-structure)
- [Technology Stack](#-technology-stack)
- [Screenshots](#-screenshots)
- [API Endpoints](#-api-endpoints)
- [Troubleshooting](#-troubleshooting)
- [License](#-license)

---

## 🚀 Features

### 👤 Admin Portal
- **Dashboard**: Real-time statistics overview (children, parents, hospitals, bookings)
- **Children Management**: View, add, edit, and delete child profiles with parent details
- **Vaccine Management**: Add, edit, delete vaccines; toggle availability status
- **Hospital Management**: Add, edit, and delete partner hospitals
- **Booking Management**: View all booking requests; approve or reject pending appointments
- **Reports**: Date-wise vaccination reports, child-wise reports, and export to CSV
- **Inventory Control**: Monitor vaccine stock availability across hospitals

### 👥 Parent Portal
- **Registration & Login**: Secure account creation and authentication
- **Child Profiles**: Register and manage multiple children (Name, DOB, Gender, Blood Group)
- **Vaccination Schedule**: Auto-calculated upcoming vaccines based on child's age
- **Hospital Search**: Search hospitals by name or location
- **Book Appointments**: Request vaccination appointments at preferred hospitals
- **Vaccination Records**: View complete history of vaccinations taken
- **Immunization Certificate**: Generate printable vaccination certificates
- **Profile Management**: Update personal information and change password

### 🏥 Hospital Portal
- **Registration & Login**: Register clinic/hospital and manage appointments
- **Dashboard**: Overview of today's appointments and statistics
- **Appointment Queue**: View all appointments with filtering by status
- **Patient Check-in**: Mark patients as arrived
- **Vaccination Administration**: Mark appointments as "Vaccinated" or "Missed"
- **Inventory Management**: Update vaccine stock availability and quantities
- **Schedule View**: Daily schedule of approved appointments

---

## 💻 System Requirements

- **PHP**: Version 7.4 or higher (PHP 8.x recommended)
- **MySQL**: Version 5.7 or higher (MariaDB 10.2+)
- **Web Server**: Apache 2.4+ or Nginx
- **Browser**: Modern browsers (Chrome, Firefox, Safari, Edge)
- **Extensions**: PDO, MySQLi, GD (for image handling)

---

## 📦 Installation Guide

### Step 1: Download the Project
```bash
git clone https://github.com/yourusername/evaccination.git
# OR download the ZIP file and extract"# evaccination-fullstack-php" 
