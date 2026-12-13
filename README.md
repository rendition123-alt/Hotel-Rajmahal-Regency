# Hotel Rajmahal Regency — Booking & Admin Management System

An integrated PHP/MySQL booking, quotation, and room-availability administration system for **Hotel Rajmahal Regency** (`hotelrajmahalregency.in`), built to run on both local **XAMPP** and live **BigRock cPanel** hosting.

## Key Features
- **Multi-Stage Booking Lifecycle:** Enquiry → Quote → Confirmed → Cancelled (with audit trail, advance paid, payment mode, refund amount, and cancellation reason).
- **Real-Time Room Inventory:** Tracks availability across **16 Deluxe** and **2 Suite** rooms, plus optional Adjacent Hotel room blocks.
- **Dynamic Pricing & GST Calculator:** Supports **Exclusive**, **Inclusive**, and **Split** (partially borne) GST calculations with live client-side updates.
- **Edit Quotes & Bookings:** Modify host details, menu, M.G. pax, DJ/Decor/Sound/Valet charges, GST settings, and attached room blocks directly from `admin/edit_booking.php`.
- **PDF Document Generation:** Exports **Customer Quotations**, **Booking Confirmations** (with logo, itemized totals, menu details, and 13-point Hotel Terms & Conditions), and **Internal Department Circulation Sheets**.
- **Date Formatting:** Consistent `dd/mm/yyyy` display across the admin portal and PDFs via `fmt_date()` while preserving MySQL `YYYY-MM-DD` storage.
- **Secure Authentication:** Password-hashed admin login (`password_verify()` / `password_hash()`).

## Tech Stack
- **Backend:** PHP 8+, MySQL (PDO)
- **Frontend:** HTML5, Tailwind CSS (CDN), Vanilla JavaScript (`assets/js/calculator.js`)
- **Email & PDF:** PHPMailer (SMTP), printable HTML/PDF templates (`admin/pdf/`)

## Project Structure
```text
hotelrajmahalregency/
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── quotes.php
│   ├── enquiries.php
│   ├── add_booking.php
│   ├── edit_booking.php
│   ├── finalise_booking.php
│   ├── cancel_booking.php
│   ├── cancelled_bookings.php
│   └── pdf/
│       ├── customer_quote.php
│       └── internal_sheet.php
├── assets/
│   ├── images/logo-blue.png
│   └── js/calculator.js
├── config/
│   └── db.php
├── includes/
│   └── auth_check.php
└── sql/
    ├── schema.sql
    └── upgrade_existing_db.sql
```

## Quick Setup (Local XAMPP or BigRock cPanel)
1. **Database Setup:** Create a MySQL database (`rajmahal_db` locally) and import `sql/schema.sql` (or `sql/upgrade_existing_db.sql` if upgrading an existing database).
2. **Configure Database Connection:** Update `config/db.php` with your host, database name, username, and password.
3. **Add Logo:** Place the hotel's dark blue logo at `assets/images/logo-blue.png`.
4. **Access Admin Panel:** Visit `/admin/login.php`.
5. **Security:** Immediately change the default admin password by generating a new `password_hash()` string and updating the `admins` table in phpMyAdmin. Do **not** commit live `config/db.php` credentials to a public GitHub repository.

## License
Released under the [MIT License](LICENSE).
