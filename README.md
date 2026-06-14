# Athlex — Sports Equipment E-Commerce Website

Athlex is a full-stack sports e-commerce web application built with **PHP, MySQL, JavaScript, HTML, and CSS**. It allows customers to browse sports products, manage a cart and wishlist, place orders, and read blog articles, while admins can manage products, orders, and users through a dedicated admin panel.

## Features

- **Product Catalog** — Browse products by category (cricket, football, running, etc.) with images hosted on Cloudinary
- **User Authentication** — Register/login system with session-based auth (`auth.php`)
- **Shopping Cart** — Add, update, and remove items via AJAX (`cart_api.php`)
- **Wishlist** — Save favorite products for later (`wishlist_api.php`)
- **Checkout & Orders** — Place orders and view order history (`orders.php`)
- **User Profile** — View and edit account details (`profile_api.php`, `profile.php`)
- **Admin Panel** — Manage products, orders, and users (`admin.php`)
- **Blog** — Articles and posts section (`blog.html`, `article.html`)
- **Contact Page** — Contact form with backend handling (`contact.php`)
- **Responsive UI** — Built with custom CSS, Remixicon icons, and Swiper sliders

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP (PDO/MySQLi) |
| Database | MySQL |
| Media | Cloudinary (image hosting/CDN) |
| Libraries | Remixicon, Swiper.js |

## Project Structure

```
├── index.html              # Homepage
├── products.html           # Product listing page
├── product.php             # Single product page
├── checkout.php            # Checkout page
├── orders.php              # Order history page
├── profile.php             # User profile page
├── login.php               # Login / Register page
├── admin.php               # Admin dashboard
├── wishlist.php            # Wishlist page
├── contact.html / .php     # Contact page + handler
├── blog.html                # Blog listing
├── article.html             # Blog article view
├── policies.html            # Policies / terms page
├── app.js                    # Core frontend logic (API calls)
├── navbar.js / cloudinary.js # Navbar & image CDN helpers
├── css/                       # Stylesheets
├── js/                        # Page-specific JS
├── rsc/                        # Images, icons, logos
├── public/                     # Product images
└── php/
    ├── db.php                  # Database connection (PDO)
    ├── auth.php                # Login/register/session
    ├── products.php             # Product CRUD API
    ├── cart_api.php              # Cart API
    ├── wishlist_api.php          # Wishlist API
    ├── orders.php                 # Orders API
    ├── profile_api.php            # Profile API
    └── users_api.php              # User management API (admin)
```

## Setup & Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/<your-username>/athlex.git
   cd athlex
   ```

2. **Set up the database**
   - Create a MySQL database named `athlex_db`
   - Import the schema (run your SQL dump / table creation scripts)
   - Update credentials in `php/db.php` if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'athlex_db');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

3. **Run with a local PHP server**
   ```bash
   php -S localhost:8000
   ```
   Then open `http://localhost:8000` in your browser.

   Alternatively, place the project folder inside your XAMPP/WAMP `htdocs` directory and access it via `http://localhost/athlex`.

4. **Image hosting (optional)**
   - Product images are served via Cloudinary. Update `CLOUDINARY_CLOUD` in `cloudinary.js` if using your own Cloudinary account.

## Notes

- This project was developed as part of a Web Application Development coursework assignment.
- The current `db.php` uses default local credentials (`root` / no password) for development — update these before deploying to production, and never commit real production credentials.

## License

This project is for educational purposes.
