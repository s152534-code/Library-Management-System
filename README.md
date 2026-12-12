# Library-Management-System
Library Management System is a web-based solution designed to help schools, universities, and public libraries organize, manage, and provide access to library resources efficiently. The system will allow users to search for books, view availability, and manage borrowing and returning records. 


# Library Management System — Part IV

COMP3700, Fall 2026 — Red Team

## Run the website

Extract the folder and open `index.html` in a browser. Keep an internet connection so the two Bootstrap CDN links can load. No installation is needed.

## Features

1. Start Apache and MySQL in XAMPP.
 
2. Copy the Website folder into XAMPP's htdocs folder. Rename it library.

3. Open http://localhost/phpmyadmin/ and use Import to run these files in order:

   Website/sql/01_create_tables.sql
   
   Website/sql/02_insert_data.sql
   
   Run each script once in a new comp3700_library database.
   
4. Check the four connection settings at the top of Website/database.php.
   The supplied settings are 127.0.0.1, root, an empty password, and comp3700_library.
   
5. Open http://localhost/library/index.html in your browser.
   Open the site through Apache; do not double-click the PHP files.


Bootstrap is loaded from the same CDN used in Part 3, so an internet connection is needed.


Practice accounts
Username: demo-user       Password: demo-only       Role: Member
Username: demo-librarian  Password: demo-only       Role: Librarian
Login checks the saved account and displays its details. It does not start a session
or restrict other pages, because access control is not requested in Part 4.
The accounts and database records are sample data for the project.


What changed
- The existing forms now submit to PHP and use MySQL.
- Catalog and member searches display matching database records on the same page.
- The two database-changing operations are INSERT and UPDATE.
- Book.php contains the required class, object array and table display function.
- Questionnaire and borrowing validation show messages beside the relevant fields.
- The calculator reads its rates from MySQL; its Part 3 formula is unchanged.
- The book game reads its six book records from the database.
- The layout, Bootstrap CDN, pictures and homepage animation are retained.


Files

Website/ contains the website and the two SQL scripts.

Report/ contains the Part 4 report in Word and PDF formats.

Screenshots/ contains the populated database tables and new features.

The screenshots show the supplied seed records and examples entered during testing.

Test additions are not included in the SQL seed file.


## GitHub Pages
- Repository: https://github.com/s152534-code/Library-Management-System
