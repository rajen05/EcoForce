# EcoForce - Sustainable Living Platform

![EcoForce](./banner/banner.png)


## 📋 Project Overview

**EcoForce** is a web-based platform designed to promote sustainable living through an integrated ecosystem of features, including an eco-friendly marketplace (**EcoMart**), community discussion forums (**EcoForum**), environmental programs (**EcoProgram**), and recycling pickup management (**EcoPickup**). Built to engage users in sustainable practices, EcoForce combines a robust MySQL database, responsive frontend, and secure PHP backend to deliver a seamless and impactful user experience.

Developed as a group project, EcoForce showcases technical innovation and a commitment to environmental sustainability, making it an ideal tool for communities, educators, and eco-conscious individuals.

### Objectives

- Foster sustainable living through accessible, user-friendly tools.
- Provide a scalable, secure, and performant platform for eco-focused activities.
- Encourage community engagement and knowledge sharing.
- Optimize system management with a comprehensive admin panel.

## 🚀 Features

### User System

- **Secure Authentication**: Login/registration with password validation (e.g., minimum length, special characters).
- **User Profiles**: Customizable avatars, personal details, and role-based access (user/admin).
- **Account Management**: Status tracking (active/banned) with admin controls.
- **Security**: Password hashing and session management to protect user data.

### Admin Panel

- **Dashboard**: Centralized interface for system oversight, displaying key metrics and analytics.
- **User Management**: Edit, delete, or ban/unban users with role-specific permissions.
- **Content Management**: Oversee product listings, forum posts, programs, and pickup schedules.
- **Reporting**: Generate insights on user activity, sales, and program participation.
- **Security**: Isolated admin interface with restricted access.

### EcoMart

- **Marketplace**: Browse and purchase sustainable products with detailed listings (images, descriptions, prices).
- **Shopping Cart**: Add/remove items, view cart summary, and calculate totals.
- **Categories**: Filter products by eco-friendly categories (e.g., zero-waste, organic).
- **Inventory Tracking**: Real-time stock updates via database integration.

### EcoForum

- **Community Hub**: Topic-based discussion threads for sharing sustainable practices.
- **Engagement**: Users can create posts, comment, and upvote/downvote content.
- **Moderation**: Admin tools to manage inappropriate content and ensure quality discussions.

### EcoProgram

- **Initiatives**: Register for environmental programs, workshops, and community events.
- **Scheduling**: View program details, dates, and locations.
- **Impact Tracking**: Monitor participation and environmental impact (e.g., carbon footprint reduction).

### EcoPickup

- **Recycling Management**: Locate and schedule recycling pickups by date and location.
- **User-Friendly**: Mobile-responsive interface for on-the-go access.
- **Registration**: Users can sign up for pickup slots with confirmation notifications.

## 🛠️ Technical Details

### Database Schema

EcoForce uses a MySQL database with normalized tables (up to 3NF) to ensure data integrity and performance. Key entities include:

- **Users**: ID, Username, Password (hashed), Name, Email, Avatar, Role, Status.
- **Products**: ID, Name, Description, Price, Category, Stock, Image.
- **Forum**: PostID, UserID, Topic, Content, Timestamp, Comments.
- **Programs**: ProgramID, Name, Description, Date, Location, Registrations.
- **Pickups**: PickupID, Location, Date, Time, UserID, Status.
- **Relationships**: Enforced via foreign keys (e.g., Posts reference Users, Products reference Categories).

*See* `./docs/erd_diagram.png` *for the full Entity-Relationship Diagram (ERD)*.

### Frontend

- **Framework**: Custom HTML/CSS with responsive design for desktop and mobile.
- **Interactivity**: JavaScript for dynamic elements (e.g., form validation, cart updates).
- **UI/UX**: Modern, consistent styling with eco-themed visuals.
- **Accessibility**: WCAG-compliant design for inclusive access.

### Backend

- **Language**: PHP for server-side logic and API endpoints.
- **Database Access**: PDO/MySQLi for secure, parameterized queries.
- **Security**: Input validation, sanitization, and CSRF protection.
- **Session Management**: Secure user sessions with timeout mechanisms.

## 📦 Installation & Setup

### Prerequisites

- Web server (e.g., Apache, Nginx) with PHP 7.4+.
- MySQL Server (e.g., via XAMPP, WAMP, or standalone).
- MySQL client (e.g., MySQL Workbench, phpMyAdmin).
- Git for cloning the repository.

### Steps

1. **Clone the Repository**:

   ```bash
   git clone https://github.com/your-username/ecoforce.git
   ```
2. **Configure Database**:
   - Create a MySQL database:

     ```sql
     CREATE DATABASE ecoforce;
     ```
   - Import the schema from `./database/schema.sql`:

     ```bash
     mysql -u root -p ecoforce < database/schema.sql
     ```
   - Populate sample data with `./database/data.sql`.
3. **Set Up Configuration**:
   - Edit `connection.php` in the root directory with your database credentials:

     ```php
     <?php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     define('DB_NAME', 'ecoforce');
     ?>
     ```
4. **Configure Web Server**:
   - Place the project in your web server’s root directory (e.g., `/var/www/html` or `htdocs`).
   - Ensure write permissions for the `./uploads/` directory (for product images and avatars).
5. **Access the Application**:
   - Navigate to `http://localhost/ecoforce` in your browser.
   - Default admin credentials (for testing): Username: `admin`, Password: `EcoForce2025!`.

## 📖 Usage

### User Workflow

1. **Register/Login**: Create an account or log in to access EcoForce features.
2. **Explore EcoMart**: Browse products, add to cart, and view order summaries.
3. **Join EcoForum**: Post or comment on sustainability topics.
4. **Participate in EcoProgram**: Register for events and track participation.
5. **Schedule EcoPickup**: Find and book recycling pickups by location and date.

### Admin Workflow

1. **Access Admin Panel**: Log in with admin credentials (`/admin` route).
2. **Manage Users**: Edit profiles, ban/unban users, or assign roles.
3. **Oversee Content**: Add/edit products, moderate forum posts, or update program details.
4. **View Reports**: Analyze user engagement, sales, or program impact via the dashboard.

### Example SQL Query

To retrieve top-rated products in EcoMart:

```sql
SELECT ProductID, Name, AVG(Rating) as AverageRating
FROM Products
JOIN Ratings ON Products.ProductID = Ratings.ProductID
GROUP BY ProductID, Name
ORDER BY AverageRating DESC
LIMIT 5;
```

## 🔮 Future Enhancements

- **Notifications**: Real-time alerts for order updates, event reminders, or forum replies.
- **Payments**: Integrate payment gateways (e.g., Stripe, PayPal) for EcoMart transactions.
- **Mobile App**: Develop native iOS/Android apps for broader accessibility.
- **Social Media**: Enable sharing of forum posts or program achievements on platforms like X.
- **Gamification**: Add badges or points for sustainable actions to boost engagement.

## 🧑‍💻 Contributors

- **Rajendran** 
- **Tan Zhen Ping**
- **Sangeerthanaa**

## 🙌 Acknowledgments

- **PHP and MySQL Communities** for robust tools and documentation.
- **Asia Pacific University** for inspiring this project through academic collaboration.
- **Open-Source Tools** like MySQL Workbench and VS Code for development support.

## 📬 Contact

For questions, feedback, or contributions, open an issue on this repository or email rajendrank.work@gmail.com.

---

*Join EcoForce to make sustainable living accessible, engaging, and impactful!*Update on 2024-11-03 05:12:22
Update on 2024-11-21 16:35:02
Update on 2024-12-19 03:50:00
Update on 2024-12-22 04:07:59
Update on 2025-01-25 17:34:02
Update on 2025-02-23 12:24:27
