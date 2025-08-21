# task
creating sample tourism website
# Tourism Explorer - Travel Booking System

## Project Description
Tourism Explorer is a simple **PHP & MySQL based Travel Booking System**.  
It allows users to submit their travel information via a form, view entries, update them, and delete records. The website also includes a homepage, about page, and contact page with a responsive design using **Bootstrap 5**.  

This system demonstrates basic CRUD operations, server-side and client-side validation, and clean, user-friendly interfaces for a small-scale project.

---

## Features

1. **Homepage (`home.html`)**  
   - Hero section with a call-to-action button linking to the travel booking form.  
   - Popular destinations section with Bootstrap cards.  
   - Fully responsive navigation bar and footer.

2. **Travel Booking Form (`form.php`)**  
   - Collects Name, Email, and Phone from users.  
   - **Client-side validation** using JavaScript.  
   - **Server-side validation** using PHP.  
   - Uses **prepared statements** for secure database insertion.  
   - Success and error alerts are shown using Bootstrap alerts.

3. **View Entries (`view.php`)**  
   - Displays all records in a responsive, searchable table.  
   - Includes **Edit** and **Delete** buttons for each entry.  
   - Search by name or email.  
   - Reset button clears search filters.

4. **Update Entry (`update.php`)**  
   - Edit existing records using a form.  
   - Updates are reflected immediately in the database.  
   - Includes Cancel button to return to the table view.

5. **Delete Entry (`delete.php`)**  
   - Deletes selected records safely.  
   - Includes **confirmation popup** before deletion.  

6. **Contact Page (`contact.html`)**  
   - Simple contact form for feedback.  
   - Responsive image layout similar to the homepage.  

7. **Database (`task` with `entries` table)**  
   - Fields: `id` (INT, Auto Increment), `name`, `email`, `phone`.  
   - Used for storing travel booking entries.

---

## Technologies Used

- **Frontend:** HTML5, CSS3, Bootstrap 5  
- **Backend:** PHP 8+  
- **Database:** MySQL / MariaDB  
- **Server:** XAMPP / WAMP (Local development)

---

