# Evolve – WordPress & WooCommerce Project

A custom WordPress and WooCommerce development project focused on building a dynamic eCommerce experience using PHP, WordPress hooks, WooCommerce APIs, AJAX, JavaScript, and custom theme development.

## Project Overview

Evolve is a customized eCommerce website developed using WordPress and WooCommerce. The project includes a custom WordPress theme and a custom WooCommerce plugin to extend the store's functionality.

The goal is to implement flexible shopping features, custom product management, purchase restrictions, dynamic discounts, and an improved user experience without relying entirely on page builders.

## Technologies Used

- **WordPress** – Content management system
- **WooCommerce** – eCommerce functionality
- **PHP** – Backend development
- **MySQL** – Database
- **HTML5 & CSS3** – Frontend structure and styling
- **JavaScript** – Frontend interactions
- **AJAX** – Asynchronous requests
- **WordPress Hooks & Filters** – Custom functionality integration
- **WordPress REST API** – API integration where implemented
- **Advanced Custom Fields (ACF)** – Custom content fields

## Project Structure

```text
wp-content/
│
├── themes/
│   └── evolve-theme/
│       ├── assets/
│       ├── inc/
│       ├── woocommerce/
│       ├── functions.php
│       └── style.css
│
├── plugins/
│   └── evolve-shop-rules/
│       ├── includes/
│       └── evolve-shop-rules.php
│
└── .gitignore
```

## Main Features

### 1. Custom WordPress Theme
- Custom theme development.
- Custom PHP templates.
- Reusable template components.
- Custom CSS and JavaScript.
- WooCommerce theme integration.

### 2. Custom WooCommerce Shop
- Dynamic product listing.
- Product search.
- Category and price filtering.
- Product sorting.
- AJAX-based product loading.
- Load More functionality.
- Dynamic product card styling.

### 3. Custom Purchase Rules Plugin
- Configurable product purchase limits.
- Restriction on purchasing multiple quantities of the same product.
- Purchase limit based on previous orders.
- Configurable restriction time window.
- Free product promotion based on cart position.

### 4. Dynamic Discount System
- Additional 10% discount when the qualifying cart product total exceeds the configured threshold.
- Automatic discount calculation.
- Discount status notifications.
- WooCommerce cart fee integration.

### 5. AJAX Notifications
- Custom AJAX Add to Cart functionality.
- Dynamic success and error messages.
- WooCommerce notice integration.
- Cart quantity updates without a full page reload.

### 6. WooCommerce Customization
- Custom product templates.
- Cart and checkout functionality.
- WooCommerce hooks and filters.
- Custom purchase validation.

## Installation

1. Install WordPress locally.
2. Install and activate WooCommerce.
3. Copy the `evolve-theme` folder into:

   `wp-content/themes/`

4. Activate Evolve from **Appearance → Themes**.
5. Copy the `evolve-shop-rules` folder into:

   `wp-content/plugins/`

6. Activate the custom plugin from **Plugins**.
7. Configure WooCommerce and the custom purchase rules as required.

## Development Environment

The project was developed locally using **LocalWP**.

## Learning & Development

This project provided practical experience in:

- WordPress theme architecture.
- PHP backend development.
- WooCommerce customization.
- WordPress actions and filters.
- AJAX request handling.
- WordPress database and options API.
- Custom plugin development.
- Frontend and backend integration.

## Author

**Jawad Jabar**

Computer Science Graduate | Backend Web Developer

GitHub: [jawadjabar](https://github.com/jawadjabar)

---

*This project was developed as part of practical WordPress and WooCommerce development experience.*
