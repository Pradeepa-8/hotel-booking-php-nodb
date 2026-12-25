# Grandview House — Hotel Room Booking (PHP, No Database)

Simple hotel room booking web project built with plain PHP files for XAMPP `htdocs` — no database required.

## Task Requirements Covered
1. All pages use `.php` inside `htdocs` (no `.html` files).
2. Shared layout files created and included on every page:
   - `header.php`
   - `navbar.php`
   - `footer.php`
3. Booking form submitted using HTTP `POST` (`booking_form.php`).
4. Server-side PHP validation:
   - No empty required fields
   - Valid email address (`filter_var`)
   - Valid phone number (7–15 digits)
   - Valid dates (`YYYY-MM-DD`, check-in today or later, check-out after check-in)
   - Valid guest count within selected room capacity
5. All submitted data displayed safely using `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
6. **No database** used.

## Files
- `index.php` — Rooms listing page (uses static data from `rooms_data.php`)
- `booking_form.php` — Booking form with `POST` handling, PHP validation, and safe output summary
- `about.php` — Project overview page reusing the shared includes
- `header.php`, `navbar.php`, `footer.php` — Shared layout includes
- `rooms_data.php` — Static PHP array of 6 hotel rooms
- `style.css` — Page styles
- `images/` — Room photos

## How to Run Locally (XAMPP)
1. Copy the `php-hotel-booking-nodb` folder into `htdocs`.
2. Start **Apache** in XAMPP Control Panel (MySQL is not needed).
3. Open in browser:
   - Rooms: `http://localhost:8080/php-hotel-booking-nodb/index.php`
   - Booking Form: `http://localhost:8080/php-hotel-booking-nodb/booking_form.php`
   - About: `http://localhost:8080/php-hotel-booking-nodb/about.php`
