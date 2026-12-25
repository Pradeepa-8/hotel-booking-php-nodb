# Grandview House — Hotel Booking (PHP, No Database)

This is the standalone **no-database PHP version** of the Grandview House hotel booking project, built for XAMPP `htdocs`.

## Task Requirements Covered
1. All pages converted to `.php` and ready for `htdocs` (no `.html` files).
2. Shared layout files created and included on every page:
   - `header.php`
   - `navbar.php`
   - `footer.php`
3. Booking form submitted using HTTP `POST` (`booking_form.php`).
4. Server-side PHP validation:
   - Required fields cannot be empty
   - Valid email format (`filter_var`)
   - Valid phone number (7–15 digits, valid characters)
   - Valid dates (`YYYY-MM-DD`, check-in today or later, check-out after check-in)
   - Valid guest count within selected room capacity
5. Submitted values displayed safely using `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
6. **No database** is used anywhere in this folder.

## How to Run in XAMPP (Your Local Setup)
1. Extract the folder into:
   ```
   D:\New folder (4)\htdocs\php-hotel-booking-nodb\
   ```
   *(Keep it separate from `php-hotel-booking` so you don't overwrite your Day 2 MySQL project.)*
2. Start **Apache** in XAMPP Control Panel (MySQL is **not** needed for this task).
3. Open in your browser:
   - Rooms page: `http://localhost:8080/php-hotel-booking-nodb/index.php`
   - Booking form: `http://localhost:8080/php-hotel-booking-nodb/booking_form.php`
   - About page: `http://localhost:8080/php-hotel-booking-nodb/about.php`

## Screenshots to Take
1. **Validation error screenshot**: Open `booking_form.php`, submit empty fields or invalid phone/date to show the red PHP validation error box.
2. **Valid submission screenshot**: Fill valid guest details, phone, and dates, submit, and capture the green success banner + **Submitted Booking Details** table.
3. *(Optional)* **Rooms / Navbar screenshot**: Open `index.php` showing the shared navbar, rooms grid, and footer.
