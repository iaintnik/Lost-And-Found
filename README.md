# 📦 Lost and Found Information System (LFIS)

A **web-based Lost and Found Information System** designed to help users report, manage, and retrieve lost or found items efficiently.  
The system consists of two main modules:
- **Public Site** → For users to browse and report items.
- **Management Site** → For administrators to oversee operations.

---

## 🚀 Features

### 🔹 Management Site (Admin Panel)
- ✅ User Authentication (Admin Login/Logout)
- ✅ Dashboard Overview
- ✅ Category & Item Management (Add, Update, Delete, View)
- ✅ User Management
- ✅ Message & Inquiry Handling
- ✅ Content/Page Updates

### 🔹 Public Site (Frontend)
- ✅ Browse Lost & Found Items
- ✅ Advanced Filtering by Category, Date, or Type (Lost/Found)
- ✅ Post Found Items (Sent for Admin Approval)
- ✅ Contact & Inquiry Form

---

## 📊 System Design

### 🏗 System Architecture
Illustrates how **users** interact with the **public site** and how **admins** manage content via the **management site**, with the database as the central hub.

### 🎭 Use Case Diagram
Shows different roles (**Admin** & **Public User**) and their respective interactions with the system.

### 🗄 ER Diagram
Defines the database relationships between entities such as:
- Users
- Categories
- Items
- Messages

*(📷 Insert diagrams/screenshots here once available)*

---

## 🔧 Tech Stack

- **Frontend**: HTML, CSS, JavaScript (Bootstrap for responsive UI)  
- **Backend**: PHP (Core PHP / Procedural or OOP style)  
- **Database**: MySQL (via XAMPP)  
- **Server**: Apache (XAMPP)  

---

## 📂 Project Structure

php-lfis/
├── admin/ # Admin Panel (Management Site)
├── public/ # Public User Interface
├── assets/ # CSS, JS, Images, Icons
├── includes/ # Common PHP includes
├── database/ # Database connection files
├── lfis_db.sql # Database dump
└── index.php # Entry point



---

## ⚙️ Installation & Setup

1. **Install XAMPP** (Apache + MySQL).
2. **Start Modules** → Open `XAMPP Control Panel` → Start **Apache** & **MySQL**.
3. **Import Database**:
   - Go to **phpMyAdmin** → Create a new database `lfis_db`.
   - Import `lfis_db.sql` from the project folder.
4. **Place Project**:
   - Copy project folder `php-lfis/` into `htdocs/` (inside `XAMPP` installation).
5. **Run Project**:
   - Visit in browser → `http://localhost/php-lfis/`
   - Public Site: `http://localhost/php-lfis/`
   - Admin Site: `http://localhost/php-lfis/admin/`

---

## 🔑 Default Credentials

- **Admin Login**  
  - Username: `admin`  
  - Password: `admin123`  

*(You can change this in the database after first login.)*

---

## 📸 Screenshots

- 🔐 Login Page  
- 📊 Admin Dashboard  
- 🗂 Item Management  
- 🌐 Public Item Listings  

*(📷 Insert screenshots here)*

---

## 📈 Current Progress

- [x] Admin Login & Dashboard  
- [x] Category & Item Management implemented  
- [x] Public Item Listing & Filtering  
- [ ] Post Found Item (pending full testing)  
- [ ] Message Inquiry System  
- [ ] Final UI Enhancements  

---

## 👥 Contributors

- [Your Name] – *Project Development & Documentation*  
- (Add team members if applicable)

---

## 📜 License

This project is developed for **educational purposes**.  
You are free to use and modify it for your own learning.  

---

