<div align="center">

<img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white"/>
<img src="https://img.shields.io/badge/Google_Gemini-4285F4?style=for-the-badge&logo=google&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white"/>

<br/><br/>

# 🏥 SwasthaQueue

### Smart Hospital Queue & AI Load Prediction System

> **Solving Nepal's hospital overcrowding problem with intelligent queue management and Gemini AI-powered predictions.**

<br/>

![SwasthaQueue Banner](https://highlightstory.com/wp-content/uploads/2023/05/image.png)

<br/>

[![Made with Laravel](https://img.shields.io/badge/Made%20with-Laravel%2011-red?style=flat-square)](https://laravel.com)
[![AI Powered](https://img.shields.io/badge/AI-Gemini%202.0%20Flash-blue?style=flat-square)](https://ai.google.dev)
<!-- [![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE) -->
[![Nepal](https://img.shields.io/badge/Built%20for-Nepal%20🇳🇵-red?style=flat-square)](#)

</div>

---

## 📌 Table of Contents

- [About the Project](#-about-the-project)
- [The Problem](#-the-problem)
- [The Solution](#-the-solution)
- [Key Features](#-key-features)
- [AI Features](#-ai-features-powered-by-gemini)
- [System Architecture](#-system-architecture)
- [Tech Stack](#-tech-stack)
- [Database Design](#-database-design)
- [Screenshots](#-screenshots)
- [Getting Started](#-getting-started)
- [Project Structure](#-project-structure)
- [API Integration](#-gemini-ai-integration)
- [Modules](#-modules)
- [Roadmap](#-roadmap)
- [Contributing](#-contributing)
- [License](#-license)

---

## 📖 About the Project

**SwasthaQueue** is not just another hospital management system.

It is a **hospital flow optimization platform** — built specifically for the context of Nepal's overwhelmed public hospitals. The system intelligently manages patient appointments, predicts queue wait times using **Google Gemini AI**, and helps hospital administrators monitor real-time crowd levels and department loads.

> *"Swastha" (स्वस्थ) means "healthy" in Nepali — because a well-managed queue leads to a healthier hospital experience.*

---

## 🚨 The Problem

Hospitals across Nepal — from TUTH to Bir Hospital — face daily chaos:

| Problem | Impact |
|---|---|
| 🏃 Unmanaged patient queues | Hours of waiting with no visibility |
| 📋 No appointment system | First-come-first-serve chaos |
| 😤 Uneven doctor workload | Some doctors overwhelmed, others idle |
| 📊 No analytics for admins | No data to make operational decisions |
| ⏰ Unpredictable wait times | Patients have no idea how long they'll wait |

---

## 💡 The Solution

SwasthaQueue solves this with a **three-layer approach**:

```
Layer 1 — Organization     →  Smart appointment booking with slot management
Layer 2 — Intelligence     →  Gemini AI predicts wait times & crowd levels
Layer 3 — Visibility       →  Real-time dashboards for patients, doctors & admins
```

---

## ✨ Key Features

### 👤 Patient
- 📅 Book appointments by department and doctor
- 🤖 AI-powered smart slot recommendations
- 🔢 Real-time queue number and position tracking
- ⏱️ Estimated wait time with crowd level indicator
- 💡 AI insights and personalized recommendations
- 📋 Full appointment history with status tracking

### 👨‍⚕️ Doctor
- 🩺 Live today's patient queue dashboard
- 📆 Upcoming 7-day appointment view
- ✅ Mark patients as completed or no-show
- 📅 Weekly schedule management (per day, per hour)
- 🔴 Toggle availability on/off instantly

### 🛠️ Admin
- 📊 Full analytics dashboard with 4 Chart.js charts
- ⚠️ Overloaded department alerts
- 👨‍⚕️ Doctor workload comparison bars
- 📈 Appointments trend (last 7 days)
- ⏰ Peak booking hours heatmap
- 🔵 Appointment status doughnut chart
- 🕐 Recent appointments live table

---

## 🤖 AI Features (Powered by Gemini)

This is what makes SwasthaQueue genuinely intelligent.

### How It Works

```
Patient Books Appointment
         ↓
Gemini AI Called ONCE
         ↓
Result Stored in Database
         ↓
Every Page Load = Instant DB Read
         ↓
Zero Wasted API Calls
```

> **Design Decision:** AI is called exactly **once per appointment** at booking time, then the result is stored permanently. This makes the system fast, efficient, and quota-friendly — the same approach used by production healthcare systems.

### What Gemini Predicts

| Prediction | Example Output |
|---|---|
| 🕐 Estimated Wait Time | `45 minutes` |
| 🌡️ Crowd Level | `High / Medium / Low` |
| 🎯 Confidence Score | `87%` |
| 💡 AI Insight | *"Tuesday 2PM is historically the busiest slot in Cardiology"* |
| 📋 Recommendation | *"Arrive 10 minutes early, bring previous reports"* |
| ⚡ Better Slot Suggestion | *"Try Wednesday 10 AM for 20 min shorter wait"* |
| ⚠️ Risk Factors | `["High patient volume", "Single doctor on duty"]` |
| 📉 Department Load % | `78%` |

### Smart Slot Recommendation (Booking Time)

Before booking, AI analyzes all available slots and recommends the **top 3 best times** with scores and reasons — helping patients choose wisely before they even confirm.

### Department Analysis (Admin)

Admins can trigger AI analysis per department to get:
- Operational status (`Normal / Busy / Overloaded / Critical`)
- Efficiency score
- Two-sentence operational summary
- Recommended admin action
- Predicted peak time for rest of the day

---

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                     SwasthaQueue                         │
├──────────────┬──────────────┬──────────────┬────────────┤
│   Patient    │    Doctor    │    Admin     │    AI      │
│   Module     │   Module     │   Module     │  Module    │
├──────────────┼──────────────┼──────────────┼────────────┤
│ • Booking    │ • Queue Mgmt │ • Analytics  │ • Gemini   │
│ • Queue View │ • Schedules  │ • Charts     │   2.0 Flash│
│ • History    │ • Workload   │ • Alerts     │ • Stored   │
│ • AI Status  │ • Availability│ • Reports   │   Results  │
└──────────────┴──────────────┴──────────────┴────────────┘
                         │
              ┌──────────▼──────────┐
              │     MySQL Database   │
              │  users │ doctors     │
              │  appointments        │
              │  queue_predictions   │
              │  schedules           │
              │  departments         │
              └─────────────────────┘
```

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Backend Framework** | Laravel 11 (PHP 8.2+) |
| **Frontend Styling** | Tailwind CSS (CDN) |
| **Templating** | Laravel Blade |
| **Database** | MySQL 8.0 |
| **AI Engine** | Google Gemini 2.0 Flash API |
| **Charts** | Chart.js |
| **HTTP Client** | Laravel HTTP (Guzzle) |
| **Authentication** | Laravel built-in Auth |
| **Date Handling** | Carbon |

---

## 🗄️ Database Design

```
users
├── id, name, email, phone, password
└── role: patient | doctor | admin

patients
├── id, user_id (FK)
└── date_of_birth, gender, address, blood_group

departments
└── id, name, description, icon, is_active

doctors
├── id, user_id (FK), department_id (FK)
├── specialization, consultation_minutes
└── is_available

schedules
├── id, doctor_id (FK)
├── day (Sun–Sat), start_time, end_time
└── is_active

appointments
├── id, patient_id (FK), doctor_id (FK), department_id (FK)
├── appointment_date, appointment_time
├── queue_number, status, notes
└── status: pending | confirmed | completed | cancelled

queue_predictions          ← AI results stored here
├── id, appointment_id (FK)
├── estimated_wait_minutes, queue_position
├── crowd_level, confidence_score
├── ai_insight, ai_recommendation
├── suggested_slot, suggested_reason
├── risk_factors (JSON), department_load_percent
└── timestamps
```

---

## 📸 Screenshots(Coming Soon)

<!-- > *Adding screenshots here after completing the project.* -->

| Page | Description |
|---|---|
| `patient/departments` | Department selection grid |
| `patient/book-appointment` | Smart booking with AI slot picker |
| `patient/queue-status` | Full AI prediction display |
| `doctor/dashboard` | Doctor's daily overview |
| `doctor/queue` | Live queue management |
| `admin/dashboard` | Analytics with 4 charts |

---

## 🚀 Getting Started

### Prerequisites

- PHP >= 8.2
- Composer
- MySQL
- Node.js (optional, for assets)
- Google Gemini API Key (free at [aistudio.google.com](https://aistudio.google.com/app/apikey))

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/yourusername/swasthaqueue.git
cd swasthaqueue
```

**2. Install dependencies**
```bash
composer install
```

**3. Set up environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure `.env`**
```env
DB_DATABASE=swasthaqueue
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=your_gemini_api_key_here
```

**5. Run migrations and seed**
```bash
php artisan migrate --seed
```

**6. Start the server**
```bash
php artisan serve
```

**7. Visit** `http://localhost:8000`

---

## 🔐 Default Login Credentials

### 👨‍💼 Admin
- Email: admin@gmail.com
- Password: password123

### 👤 Patient
- Email: patient@gmail.com
- Password: password123

### 👨‍⚕️ Doctors

| Name | Email | Password |
|------|------|----------|
| Dr. Sanjay Sharma | sanjaysharma@gmail.com | password123 |
| Dr. Priya Thapa | priyathapa@gmail.com | password123 |
| Dr. Rajan Karki | rajankarki@gmail.com | password123 |

### Test the AI (Optional)

After setup, visit this URL to confirm Gemini is working:
```
http://localhost:8000/test-ai
```
You should see a JSON response with wait time predictions. Remove this route before deployment.

---

## 📁 Project Structure

```
swasthaqueue/
│
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/
│   │   │   └── AuthController.php
│   │   ├── Patient/
│   │   │   ├── PatientController.php
│   │   │   ├── DepartmentController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── QueueController.php
│   │   │   └── AIPredictionController.php
│   │   ├── Doctor/
│   │   │   ├── DoctorController.php
│   │   │   └── DoctorQueueController.php
│   │   └── Admin/
│   │       └── AdminController.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Patient.php
│   │   ├── Doctor.php
│   │   ├── Department.php
│   │   ├── Schedule.php
│   │   ├── Appointment.php
│   │   └── QueuePrediction.php
│   │
│   ├── Services/
│   │   ├── AIService.php          ← Gemini API integration
│   │   └── QueueService.php       ← Queue logic + AI orchestration
│   │
│   └── Http/Middleware/
│       └── AdminMiddleware.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── patient/
│   │   ├── dashboard.blade.php
│   │   ├── departments.blade.php
│   │   ├── doctors.blade.php
│   │   ├── book-appointment.blade.php
│   │   ├── appointments.blade.php
│   │   └── queue-status.blade.php
│   ├── doctor/
│   │   ├── dashboard.blade.php
│   │   ├── queue.blade.php
│   │   └── schedules.blade.php
│   └── admin/
│       └── dashboard.blade.php
│
└── routes/
    └── web.php
```

---

## 🔮 Gemini AI Integration

### Architecture Decision

SwasthaQueue uses a **predict-once, store-forever** pattern:

```php
// AppointmentController.php — called once at booking
$appointment = Appointment::create([...]);
$queueService->savePrediction($appointment); // Gemini called HERE only

// QueueController.php — every refresh reads from DB
$prediction = $appointment->queuePrediction; // instant DB read, no API call
```

### Why This Matters

| Approach | API Calls for 100 bookings with 10 refreshes each |
|---|---|
| ❌ Call on every refresh | 1,000 API calls |
| ✅ Call once, store result | 100 API calls |

### Gemini Model Used

```
gemini-2.0-flash
```
- Free tier: **1,500 requests/day**
- Fast response time: ~1-2 seconds
- JSON output with `temperature: 0.2` for consistent structured responses

---

## 📊 Modules

### Phase 1 — Auth System ✅
Laravel auth with role-based redirects (patient / doctor / admin)

### Phase 2 — Core Booking ✅
Departments, doctors, schedules, appointments with double-booking prevention

### Phase 3 — Queue System ✅
Queue ordering, wait calculation, doctor queue management

### Phase 4 — Admin Dashboard ✅
4 Chart.js charts, workload bars, overload alerts, recent appointments table

### Phase 5 — AI Integration ✅
Gemini-powered predictions stored in DB, smart slot recommendations

### Phase 6 — UI Polish ✅
Tailwind responsive design, gradient cards, animated progress bars

---

## 🗺️ Roadmap

- [x] Patient booking system
- [x] Doctor queue management
- [x] Admin analytics dashboard
- [x] Gemini AI queue prediction
- [x] Smart slot recommendation
- [ ] SMS notifications (Sparrow SMS — Nepal)
- [ ] Mobile-responsive PWA
- [ ] Multi-hospital support
- [ ] Export reports to PDF
- [ ] Nepali language support (नेपाली)

---

## 🤝 Contributing

Contributions are welcome! Here's how:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 👨‍💻 Author

**Prajjwal Maharjan**
- GitHub: [Prajjwal-dev](https://github.com/Prajjwal-dev)
- LinkedIn: [Prajjwal Maharjan](https://www.linkedin.com/in/prajjwal-maharjan-5592a0281/)

> Built as a 5th Sem project at KIST College of Information Technology, Nepal 🇳🇵

---

## 📄 License

This project is for academic and learning purposes.

You may:

Use for learning
Modify for personal use

Commercial license not defined yet.

---

## 🙏 Acknowledgements

- [Laravel](https://laravel.com) — The PHP framework
- [Google Gemini](https://ai.google.dev) — AI predictions (free tier)
- [Tailwind CSS](https://tailwindcss.com) — UI styling
- [Chart.js](https://chartjs.org) — Analytics charts
- [Carbon](https://carbon.nesbot.com) — Date/time handling

---

<div align="center">

**⭐ Star this repo if you found it helpful!**

*Made with ❤️ for Nepal's healthcare system 🇳🇵*

</div>