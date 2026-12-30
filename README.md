# ConcertGo

A concert ticket booking system in PHP and MySQL. Customers browse concerts and book seats by zone. Admins manage concerts, ticket zones and bookings.

This was a four-person group project for IMS560, Advanced Database Management System, at Universiti Teknologi MARA (UiTM).

**My part, Ahmad Raiyan Iman bin Azwan: project lead and backend developer.** I designed and built the MySQL database, the PHP backend, the PDO connection and transactions, and did the integration and backend testing. My teammates covered the frontend design, system analysis and testing, and documentation.

![ConcertGo homepage](images/home.jpg)

## How to run it

1. Install [XAMPP](https://www.apachefriends.org/) with PHP 8 or later.
2. On this page, press **Code**, then **Download ZIP**, and extract it.
3. Rename the extracted folder to exactly `concertgo` and move it to `C:\xampp\htdocs\`. You should have `C:\xampp\htdocs\concertgo\index.php`.
4. In the XAMPP Control Panel, start **Apache** and **MySQL**.
5. Open `http://localhost/phpmyadmin`, press **Import**, choose `concertgo_db.sql` and press **Import** at the bottom. It creates the database and the sample data.
6. Open `http://localhost/concertgo/`.

| Demo account | Email | Password |
|---|---|---|
| Admin | admin@concertgo.my | password |
| Customer | raiyan@example.com | password |

## How to use it

**As a customer**

1. Browse or search the concerts, then open one.
2. Choose a ticket zone, set how many tickets you want and pick a payment method. The total updates as you type.
3. Confirm. Your ticket appears under **My Bookings**, where you can also cancel it. Cancelling puts the seats back on sale.

**As an admin**

1. The **Dashboard** shows upcoming concerts, confirmed bookings, users, revenue and the top concerts.
2. **Concerts** and **Ticket Zones** let you add, edit and delete. Anything with confirmed bookings can't be deleted.
3. **All Bookings** can be searched and filtered by status.

| Booking tickets | Admin dashboard |
|---|---|
| ![Booking form with a live total](images/book.jpg) | ![Admin dashboard with revenue and recent bookings](images/admin.jpg) |

| My bookings | All bookings |
|---|---|
| ![Customer's bookings](images/my-bookings.jpg) | ![Admin list of bookings](images/bookings.jpg) |

## Database

```mermaid
erDiagram
  users ||--o{ bookings : makes
  users ||--o{ concerts : adds
  concerts ||--o{ ticket_categories : "is sold in"
  ticket_categories ||--o{ bookings : "is booked in"
```

- **No overselling.** Booking runs in a transaction and locks the zone's row with `SELECT ... FOR UPDATE`, so two people can't buy the same last seat.
- **Cancelling restores seats** in the same transaction as the status change.
- **Foreign keys** stop a user or a zone with bookings from being removed.
- **Indexes** cover concert status, date and artist, plus every foreign key.

## Security

Prepared statements for every query that takes user input, bcrypt password hashes, CSRF tokens on every form, new session IDs at sign-in, escaped output and admin-only pages.

## If something goes wrong

| Problem | Fix |
|---|---|
| "Not Found", or pages with no styling | The folder must be named `concertgo` and sit directly inside `htdocs` |
| "Database connection failed" | Start MySQL in XAMPP and import `concertgo_db.sql`. If your MySQL has a password, put it in `includes/config.php` |
| "Table already exists" while importing | Delete the `concertgo_db` database in phpMyAdmin, then import again |

## Limits

- A student project. No real payment is taken and no email is sent.
- Every concert, date, price and customer is sample data. The real artists named have no connection to this project.
- Change the demo passwords before putting it online.

Uses [Bootstrap](https://getbootstrap.com) and [Bootstrap Icons](https://icons.getbootstrap.com), both MIT licensed.
