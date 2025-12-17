# Paaras Mishra Portfolio

This repository contains a personal portfolio site created as part of a web technologies assignment.

## Files

- `portfolio.html` – Main landing/portfolio page (profile, certifications slider, Friend Details form, JS).
- `resume.html` – Chronological resume view.
- `education.html` – Detailed education and experience page (if present).
- `style.css` – Global styles and chocolate/brown theme.
- `friends.xml` – Sample friend data stored in XML format (Step 5).
- `save_friend.php` – Backend script to save friend details to a database (Step 6).
- `ResumePM.pdf` – Resume document opened from the main page.
- Image files – Profile picture and certification images used in the UI.

## Assignment Mapping

1. **HTML Resume Page**  
   Implemented in `resume.html` (and supported by `education.html`).

2. **CSS Styling**  
   All pages share `style.css` with a chocolate/brown theme and responsive layout.

3. **Portfolio with Friend Input Form**  
   Implemented in `portfolio.html` under the **Friend Details** section. The form collects name, email, phone, college, city, and an "about" description.

4. **JavaScript Event Handling (Interactivity)**  
   In `portfolio.html`:
   - On submit, the Friend Details form is handled via JavaScript.
   - The page prevents full reload, validates name/email, and displays a live **Saved Friend** card below the form.

5. **XML Data Organization**  
   The file `friends.xml` stores a sample friend entry. JavaScript in `portfolio.html`:
   - Fetches `friends.xml`.
   - Parses it using `DOMParser`.
   - Renders an **Example Friend (from XML)** card below the Friend Details section.

6. **PHP + Database Storage**  
   The form in `portfolio.html` posts to `save_friend.php` (method POST). In addition, JavaScript sends the same data with `fetch` for a smooth UX.

   `save_friend.php`:
   - Connects to a MySQL database (using `mysqli`).
   - Ensures a `friends` table exists.
   - Inserts the submitted friend details (name, email, phone, college, city, about).

## Running the Project (Localhost)

1. Install a local server stack (XAMPP/WAMP/LAMP) with PHP and MySQL.
2. Create a folder, for example:
   - `htdocs/portfolio` (XAMPP on Windows).
3. Copy all project files into that folder.
4. Start **Apache** and **MySQL** in your control panel.
5. In phpMyAdmin, create a database named `portfolio` (or update the name in `save_friend.php`).
6. Open the site in a browser:
   - `http://localhost/portfolio/portfolio.html`

## Database Configuration

By default, `save_friend.php` expects:

- Host: `localhost`
- Database: `portfolio`
- User: `root`
- Password: (empty)

Change these values in `save_friend.php` if your MySQL setup is different.

## Notes

- The site uses Google Fonts (Poppins) and Font Awesome icons.
- Certifications are shown in a horizontally scrolling slider; images can be clicked to zoom.
- The Friend Details section demonstrates HTML form, JavaScript interactivity, XML parsing, and PHP/MySQL integration end-to-end.
