# Smart Parking Slot Management System

A dynamic PHP + MySQL web application to manage parking slots — book, release, edit,
and delete slots in real time. Built as a Micro Project for **CO5: Demonstrate ability
to learn and use programming language/scripts (PHP & Python) to develop simple
applications.**

## Features

- **Dashboard** — live stats (total / available / occupied), search by slot number,
  vehicle number or owner name, and filter by status.
- **Create** — add new parking slots (`add_slot.php`).
- **Read** — view all slots in a sortable, searchable table (`index.php`).
- **Update** — edit slot details (`edit_slot.php`), book a slot for a vehicle
  (`book_slot.php`), release an occupied slot (`release_slot.php`).
- **Delete** — remove a slot permanently (`delete_slot.php`).
- Server-side **input validation** (slot number, vehicle number, owner name, 10-digit
  phone number) using regex, plus HTML5 `required` attributes for client-side checks.
- **Prepared statements** (mysqli) throughout — protects against SQL injection.
- **Error handling** — try/catch around every database operation, with a friendly
  connection-error page and inline validation error lists.
- Clean, responsive **HTML/CSS** interface (no framework required).

## Project Structure

```
smart_parking_management/
├── assets/
│   └── css/
│       └── style.css          # All styling
├── config/
│   └── db.php                 # Database connection (mysqli) + error handling
├── database/
│   └── smart_parking.sql      # Schema + sample data
├── includes/
│   ├── header.php             # Shared page header / nav
│   ├── footer.php             # Shared page footer
│   └── functions.php          # Validation + flash-message helpers
├── index.php                  # Dashboard (READ)
├── add_slot.php                # CREATE
├── edit_slot.php                # UPDATE (full edit)
├── book_slot.php                # UPDATE (assign vehicle to a slot)
├── release_slot.php             # UPDATE (free up a slot)
├── delete_slot.php              # DELETE
└── README.md
```

## Database Design

Single table `parking_slots`:

| Column          | Type                          | Notes                        |
|-----------------|--------------------------------|-------------------------------|
| slot_id         | INT, AUTO_INCREMENT, PK        |                               |
| slot_number     | VARCHAR(10), UNIQUE, NOT NULL  | e.g. A1, B12                 |
| slot_type       | ENUM('Car','Bike','Truck')     |                               |
| status          | ENUM('Available','Occupied')   | default 'Available'          |
| vehicle_number  | VARCHAR(20), nullable          | filled when occupied         |
| owner_name      | VARCHAR(100), nullable         |                               |
| contact_number  | VARCHAR(15), nullable          | 10-digit mobile               |
| entry_time      | DATETIME, nullable             | set automatically on booking  |
| created_at      | TIMESTAMP                      | auto                          |
| updated_at      | TIMESTAMP                      | auto-updates on change        |

## Setup Instructions (XAMPP / WAMP / LAMP)

1. **Install a local server stack** such as XAMPP (Apache + MySQL + PHP 7.4+).
2. Copy the `smart_parking_management` folder into your server's web root:
   - XAMPP (Windows): `C:\xampp\htdocs\smart_parking_management`
   - XAMPP (Linux/Mac): `/opt/lampp/htdocs/smart_parking_management`
3. Start **Apache** and **MySQL** from the XAMPP control panel.
4. Create the database:
   - Open **phpMyAdmin** (`http://localhost/phpmyadmin`)
   - Click **Import**, choose `database/smart_parking.sql`, and run it.
   - This creates the `smart_parking` database, the `parking_slots` table, and a few
     sample rows.
5. Check `config/db.php` — the defaults (`localhost` / `root` / no password) work for
   most default XAMPP installs. Update `DB_USER` / `DB_PASS` if your MySQL setup is
   different.
6. Open the app in your browser:
   ```
   http://localhost/smart_parking_management/index.php
   ```

## Usage

- **Add Slot**: click "+ Add New Slot", enter a unique slot number and type.
- **Book**: click **Book** on an available slot, fill vehicle number, owner name,
  10-digit contact number. Entry time is stamped automatically.
- **Release**: click **Release** on an occupied slot to free it up (clears vehicle
  data).
- **Edit**: click **Edit** to change slot type/status or correct vehicle details.
- **Delete**: click **Delete** to permanently remove a slot (confirmation required).
- **Search/Filter**: use the search box and status dropdown on the dashboard.

## Validation Rules

| Field           | Rule                                                  |
|-----------------|--------------------------------------------------------|
| Slot Number     | 1–10 alphanumeric characters, must be unique            |
| Slot Type       | Must be one of Car / Bike / Truck                       |
| Vehicle Number  | 4–15 characters: letters, digits, space, hyphen         |
| Owner Name      | 2–50 letters and spaces only                            |
| Contact Number  | Exactly 10 digits                                        |

Server-side validation always runs (even if JavaScript/HTML5 validation is bypassed).
Duplicate slot numbers are also caught via a MySQL `UNIQUE` constraint and reported
back to the user as a friendly error message.

## Tech Stack

- PHP 7.4+ (mysqli, prepared statements)
- MySQL / MariaDB
- HTML5, CSS3 (no external frameworks)
- Vanilla JavaScript (delete/release confirmations, dynamic form fields)
