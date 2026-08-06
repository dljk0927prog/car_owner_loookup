# 🚗 Smart License Plate Recognition

A PHP / MySQL web app that captures a license plate (camera or image), runs OCR, and looks up the registered car owner. Built for XAMPP locally and shared hosting (e.g. iFastNet). Supports English and 中文.

---

## ✨ Features

### 📷 License Plate Scan & Lookup
Point a phone or webcam at a plate (or upload an image). The server runs Python + Tesseract OCR, then matches the plate in MySQL and shows the owner’s name, phone, and registration details. Fuzzy auto-correction helps when OCR is slightly off (e.g. `0` vs `O`).

### 🐍 Server OCR + Browser Fallback
Primary path: `SmartPythonOCR` → `ocr/smart_plate_ocr.py` (with script fallbacks). If the host blocks `shell_exec` / Python, the UI falls back to **tesseract.js** in the browser and still looks up the plate in the database.

### 👤 Admin Dashboard
Admins manage car owners: list, edit, delete, and clear face data. Add new owners with plate, phone (multi-country validation), and password.

### 🪪 Face Enrollment (optional)
Admins can enroll an owner’s face via webcam for extra identity linkage. Face data is stored on the `car_owners` record. Camera / face-capture UIs are omitted from README screenshots for privacy — the flow is described in **How to Use** below.

### 🔑 Owner Self-Service Portal
Car owners log in with their name and password, then search by license plate or name without using the admin panel.

### 🌐 English / 中文
Switch language anytime (`?lang=en` / `?lang=zh`). Labels and messages come from `lang/en.php` and `lang/zh.php`.

### 📖 Public User Manual
A no-login user manual (`page=manual`) explains how to scan, manage owners, and use the owner portal.

---

## 🏗️ Tech Stack

| Category | Technology |
|---|---|
| 🖥️ Frontend | HTML5, CSS3, JavaScript, getUserMedia camera, tesseract.js (fallback) |
| 🔙 Backend | PHP (PDO, sessions) |
| 🗄️ Database | MySQL (`car_owner_system`) |
| 🔤 OCR | Python 3, Tesseract OCR, pytesseract, OpenCV, Pillow |
| 🏠 Local Server | XAMPP (Apache + MySQL) |
| ☁️ Hosting | Shared hosting friendly (e.g. iFastNet / cPanel) |

---

## 📁 Project Structure

```
car_owner_loookup/
├── index.php
├── init_database.php
├── config/
│   ├── database.php
│   ├── init.sql
│   ├── i18n.php
│   └── ocr.php
├── controllers/
├── models/
├── services/
├── views/
│   ├── auth/
│   ├── real_text_scan/
│   ├── dashboard/
│   ├── carowner/
│   ├── carowner_input/
│   ├── face_input/
│   ├── manual/
│   └── includes/
├── lang/
│   ├── en.php
│   └── zh.php
├── ocr/
│   └── smart_plate_ocr.py
├── python_ocr/
│   └── requirements.txt
├── assets/
│   ├── css/
│   │   └── style.css
│   └── screenshots/
├── temp_images/
└── README.md
```

---

## ⬇️ Download & Run on Localhost

1. Download this project from GitHub:  
   **[Code → Download ZIP](https://github.com/dljk0927prog/car_owner_loookup)**  
   or clone:
   ```bash
   git clone https://github.com/dljk0927prog/car_owner_loookup.git
   ```
2. Extract the ZIP (if downloaded), then rename the folder to `car_owner_loookup`.
3. Put the folder into XAMPP:
   ```
   C:\xampp\htdocs\car_owner_loookup\
   ```
4. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
5. Create database `car_owner_system` in phpMyAdmin, then import `config/init.sql` (select the DB first).  
   Or open `http://localhost/car_owner_loookup/init_database.php` on a local XAMPP root/empty-password setup.
6. (Recommended for best OCR) Install [Tesseract OCR](https://github.com/UB-Mannheim/tesseract/wiki), then:
   ```bash
   pip install -r python_ocr/requirements.txt
   ```
7. Open your browser and go to:
   ```
   http://localhost/car_owner_loookup/
   ```

That’s it — you can start using the system right away.

> **Shared hosting / iFastNet:** create the MySQL database in cPanel first, select it in phpMyAdmin, import `config/init.sql` (tables only — do not rely on `CREATE DATABASE`), then set host / DB name / user / password in `config/database.php`. Optional: set `python_path` in `config/ocr.php` if Python is not on PATH.

---

## 🚀 How to Use the System

### Default accounts

| Role | Login | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Sample owners | Owner name (e.g. `Zhang San`) | `123456` |

### 1) Admin login & plate scan
1. Open the local URL and sign in as admin.
2. You land on the **Scan** page. Allow camera access (or use an uploaded plate image).
3. Capture the plate and wait for OCR.
4. On success, the app shows the matching owner from the database (with fuzzy plate correction when needed).
5. If server Python/OCR is unavailable, the page uses browser OCR and still queries MySQL by plate number.

### 2) Manage car owners
1. Open **Dashboard** to list, edit, or delete owners.
2. Use **Add Car Owner** to register name, license plate, phone, and password.
3. Optionally open **Face Input**, select an owner, capture a face via webcam, and save — used for identity linkage on that owner record. Remove face data anytime from the dashboard.

### 3) Owner self-service
1. Go to the **Owner** portal (public link from the login area).
2. Sign in with owner name + password.
3. Search by license plate or name and view results.

### 4) Language & manual
- Switch **EN / 中文** from the language control.
- Open **User Manual** (`page=manual`) without logging in for a guided overview.

---

## 🖼️ Project Screenshots

Camera / face-enrollment screens are omitted here for privacy.

| Admin Login | Owners Dashboard |
|---|---|
| ![Admin Login](assets/screenshots/login.png) | ![Dashboard](assets/screenshots/dashboard.png) |

| Add Car Owner | Owner Search Results |
|---|---|
| ![Add Car Owner](assets/screenshots/add-owner.png) | ![Owner Search](assets/screenshots/owner-search.png) |

---

## 🎬 Demo Video

👉 **[Watch Demo Video](https://drive.google.com/file/d/1Kjd-xESU3s2zlqsWJBUnhURh5OdwrU0f/view?usp=sharing)**

---

## 📺 Demo / Links

| Resource | Link |
|---|---|
| 🎬 Demo Video | [Watch](https://drive.google.com/file/d/1Kjd-xESU3s2zlqsWJBUnhURh5OdwrU0f/view?usp=sharing) |
| 💻 Local (XAMPP) | `http://localhost/car_owner_loookup/` |
| 📦 GitHub Repository | [dljk0927prog/car_owner_loookup](https://github.com/dljk0927prog/car_owner_loookup) |

---

## ✅ Quick Test Plan

- [ ] Import `config/init.sql` and open `http://localhost/car_owner_loookup/`
- [ ] Log in as `admin` / `admin123`
- [ ] Scan or look up a sample plate (e.g. `PPU5500` / `VS2277`)
- [ ] Add or edit an owner from the dashboard
- [ ] Switch language EN ↔ 中文
- [ ] Owner portal login + search works with a sample owner (`123456`)
- [ ] Without Python, browser OCR fallback still returns a plate lookup

---

## 📄 License / Copyright

Copyright © 2026 Desmond Liew. All Rights Reserved.

---

⭐ If this project helps you, please star the repository!  
✨ Feel free to explore, fork, and improve it.
