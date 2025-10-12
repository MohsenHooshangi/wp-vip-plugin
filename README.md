# VIP Membership Plugin – OOP Based with Payment Gateway

A custom **WordPress VIP Membership plugin** developed using **Object-Oriented Programming (OOP)** principles.  
This plugin allows users to purchase VIP memberships via **bank payment gateways** (including Zarinpal) and gain exclusive content access.

---

## 🔧 Project Overview

- 👨‍💻 **Role:** Full plugin development (PHP OOP + CSS + JS)
- 📅 **Status:** Completed
- 🌐 **Test Environment:** [Localhost Development – mh-develop.local](http://mh-develop.local)

---

## 🧰 Technologies Used

- **PHP (OOP)** – Core functionality, payment handling, access control.
- **CSS** – UI styling for admin and front-end views.
- **JavaScript (AJAX)** – Dynamic actions without page reload.
- **Payment Gateway Integration** – Direct bank gateways & Zarinpal.
- **Metaboxes & Shortcodes** – For custom page integration.
- **WordPress User Roles & Capabilities** – To limit VIP content access.

---

## 🧠 Features

- Purchase VIP subscription via payment gateway.
- Automatic VIP role assignment after successful payment.
- Custom **shortcode** to embed membership purchase form.
- Admin dashboard for managing transactions and users.
- Metabox integration for VIP content management.
- Access restrictions for non-VIP users.
- Full **OOP architecture** with reusable classes.
- Integrated **settings panel** for admin configuration.


---

## 📄 File Details

### **`core.php`**
- Main plugin bootstrap file.
- Loads autoloader, registers hooks, and initializes plugin features.

### **`class/`**
- Contains all OOP classes for:
  - Payment processing (`Payment.php`)
  - User management (`User.php`)
  - Transaction handling (`Transaction.php`)
  - Helper utilities (`Helper.php`)
  - Session management (`Session.php`)
  - Flash messaging (`FlashMessage.php`)
  - Autoloader (`AutoLoad.php`)

### **`_inc/metabox/vip-metabox.php`**
- Adds a metabox to mark content as VIP-only.

### **`view/`**
- Contains admin panel templates for managing users, transactions, and settings.

### **`assets/js/admin/admin-ajax.js`**
- Handles AJAX-based admin operations for smooth workflow.

### **`assets/css/front/style.css`**
- Frontend VIP UI styles.

---

## 📸 Screenshots

| Screenshot | Description |
|------------|-------------|
| `VIP-Plugin-Admin-Dashboard.png` | VIP plugin admin dashboard |
| `Payment-Reciept-VIP-Account.JPG` | Payment receipt for VIP purchase |
| `Payment-Of-VIP-Account.JPG` | Payment process for VIP membership |

---

## 🗂️ Installation

1. Upload the `wp-vip-plugin` folder to `wp-content/plugins/` directory.
2. Activate the plugin from **WordPress Dashboard > Plugins**.
3. Configure payment gateway settings in the **VIP Settings** panel.
4. Use the `[vip_form]` shortcode to display the VIP purchase form.

---

## 📌 Notes

- Fully OOP structure for easy maintenance.
- Compatible with PHP 8.x and WordPress 6.x.
- Supports Persian date handling via `jdf.php`.

---

## 📬 Contact

If you’d like to learn more or collaborate:

- 📧 Email: **mr.hooshangi.official@gmail.com**  
- 🌐 Website: [www.mohsenhooshangi.ir](https://www.mohsenhooshangi.ir)  
- 🖥️ GitHub: [github.com/MohsenHooshangi](https://github.com/MohsenHooshangi)
- 🖥️ Linkedin: [linkedin.com/in/mohsen-houshangi](https://linkedin.com/in/mohsen-houshangi)
