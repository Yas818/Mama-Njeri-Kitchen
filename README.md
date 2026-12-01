# Mama Njeri's Kitchen

Responsive restaurant website based on the supplied reference design.

## Project folders
- `html/index.html`: website content
- `css/style.css`: styles/responsive layout
- `javascript/script.js`: client-side validation
- `php/reservation.php`: reservation handler
- `database/reservations.sql`: database/table setup script
- `images/`: image asset notes

## Run with XAMPP
1. Copy this project folder into `C:\xampp\htdocs\Mama-Njeri-Kitchen`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Visit `http://localhost/Mama-Njeri-Kitchen/html/`.
4. Open `http://localhost/phpmyadmin/`, select Import, and import `database/reservations.sql`.
5. Test a reservation. Records should appear in the `reservations` table.

The PHP connection uses the standard local XAMPP defaults (`localhost`, user `root`, empty password). Change those credentials in `php/reservation.php` if your setup differs.

## GitHub
Create a public repository named `Mama-Njeri-Kitchen`, then push this folder using Git.
