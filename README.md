<<<<<<< HEAD
# Digital-Zakat-And-Charity-Distribution-System
A Digital Zakat and Charity Distribution System developed to manage and distribute Zakat and charitable donations.
=======
# Digital Zakat and Charity Distribution System

PHP + MySQL donor module for XAMPP. Uses a simple MVC separation:

- `app/models`: PDO/database operations only
- `app/controllers`: request handling and validation
- `app/views`: presentation and escaped output
- `public`: browser entry points, CSS, JavaScript and JSON endpoint
- `database`: SQL schema

## Run with XAMPP

1. Extract this folder into `C:\xampp\htdocs\Digital Zakat And Charity Distribution System`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/digital_zakat.sql`.
5. Check `app/config/config.php`. Default XAMPP credentials are user `root`, blank password. Change if yours differ.
6. Open `http://localhost/Digital%20Zakat%20And%20Charity%20Distribution%20System/public/`.

## Included functions

- Donor registration and login/logout
- Donor dashboard and profile update
- Donation creation, donor-scoped history, search using AJAX/JSON
- Pending donation edit and delete
- Password hashing, prepared statements, output escaping, session ID regeneration, CSRF tokens
- Session and a non-authentication donor-name cookie

## Notes

- This is a prototype record-keeping system, not a real payment gateway.
- Donation status defaults to Pending. No admin verification interface is included in this donor-focused build.
- For classroom demonstration, CRUD includes donor Create/Read/Update/Delete and donation Create/Read/Update/Delete. Donation update/delete are restricted to Pending records.
- The history search API returns only the authenticated donor's records. It uses `textContent` in JavaScript to render API values safely.
- Change `BASE_URL` if you use a different folder name.
- Before public deployment, add HTTPS, production secrets, rate limiting, stricter CSP, audit logging, and admin authorization.


# Project folder structure
Digital Zakat And Charity Distribution System/
│
├── app/
│   ├── config/
│   │   ├── config.php
│   │   └── db.php
│   │
│   ├── core/
│   │   ├── helpers.php
│   │   └── auth.php
│   │
│   ├── models/
│   │   ├── User.php
│   │   └── Donation.php
│   │
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DonorController.php
│   │   └── DonationController.php
│   │
│   └── views/
│       ├── auth/
│       ├── donor/
│       └── layout/
│
├── database/
│   └── digital_zakat.sql
│
├── public/
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/app.js
│   ├── index.php
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── donate.php
│   ├── history.php
│   ├── profile.php
│   ├── edit_donation.php
│   ├── delete_donation.php
│   └── donations_api.php
│
└── README.md
>>>>>>> f70300b (Initial commit - Digital Zakat And Charity Distribution System)
