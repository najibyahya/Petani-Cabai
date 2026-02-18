# 🌶️ AI PERTANIAN CABAI - Project Lengkap

## 📖 Deskripsi Project

**CabaiBot** adalah aplikasi web AI Chat berbasis **Laravel + Gemini API** yang dirancang khusus untuk membantu petani Indonesia dalam budidaya cabai. Aplikasi ini mengimplementasikan konsep **AI Persona** yang dapat dikonfigurasi oleh admin untuk memberikan solusi praktis tentang penanaman, perawatan, hama penyakit, dan panen cabai.

---

## ✨ Fitur Utama

### 🎯 Untuk Petani (User)
- ✅ Chat interaktif dengan AI ahli pertanian cabai
- ✅ Conversation memory (AI mengingat percakapan sebelumnya)
- ✅ Kelola multiple conversations
- ✅ Antarmuka modern dan responsif
- ✅ Real-time chat tanpa refresh halaman

### 🛠️ Untuk Admin
- ✅ Kelola user (toggle status, reset password)
- ✅ Atur AI Persona (system prompt)
- ✅ Kontrol parameter AI (max tokens, temperature)
- ✅ Dashboard statistik penggunaan
- ✅ Akses ke semua fitur user

### 🔐 Keamanan
- ✅ Role-based access control (Admin & User)
- ✅ Middleware proteksi route
- ✅ CSRF protection
- ✅ Input validation & sanitization
- ✅ API key disimpan di environment variable

---

## 🏗️ Arsitektur Aplikasi

Menggunakan **Layered Architecture** sesuai materi:

```
┌─────────────────────────────────────────┐
│     Presentation Layer (Views)          │
│  Landing, Login, Chat, Admin Panel      │
└─────────────────┬───────────────────────┘
                  │
┌─────────────────▼───────────────────────┐
│     Application Layer (Controllers)     │
│  Auth, Chat, Admin + Middleware         │
└─────────────────┬───────────────────────┘
                  │
┌─────────────────▼───────────────────────┐
│       Domain Layer (Models)             │
│  User, Conversation, Message, AiSetting │
└─────────────────┬───────────────────────┘
                  │
┌─────────────────▼───────────────────────┐
│    Integration Layer (Services)         │
│       GeminiService API                 │
└─────────────────┬───────────────────────┘
                  │
┌─────────────────▼───────────────────────┐
│    Persistence Layer (Database)         │
│          MySQL Database                 │
└─────────────────────────────────────────┘
```

---

## 📁 Struktur File Project

```
ai-pertanian-cabai/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── ChatController.php
│   │   │   └── AdminController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Conversation.php
│   │   ├── Message.php
│   │   └── AiSetting.php
│   └── Services/
│       └── GeminiService.php
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_conversations_table.php
│   │   ├── 2024_01_01_000003_create_messages_table.php
│   │   ├── 2024_01_01_000004_create_ai_settings_table.php
│   │   └── 2024_01_01_000005_create_sessions_table.php
│   └── seeders/
│       └── AdminSeeder.php
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── landing.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── chat/
│       │   └── index.blade.php
│       └── admin/
│           ├── users.blade.php
│           └── persona.blade.php
│
├── routes/
│   └── web.php
│
├── config/
│   ├── services.php (Gemini config)
│   └── auth.php
│
├── .env.example
├── composer.json
└── README.md
```

---

## 🚀 Instalasi & Setup

### 1️⃣ Requirements
- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Laravel 10 atau 11

### 2️⃣ Clone Project
```bash
# Buat project Laravel baru
composer create-project laravel/laravel ai-pertanian-cabai
cd ai-pertanian-cabai
```

### 3️⃣ Copy Semua File
Copy semua file dari **PART 1-7** ke folder project sesuai strukturnya:
- Migration files → `database/migrations/`
- Models → `app/Models/`
- Controllers → `app/Http/Controllers/`
- Service → `app/Services/`
- Middleware → `app/Http/Middleware/`
- Routes → `routes/web.php`
- Views → `resources/views/`

### 4️⃣ Konfigurasi .env
```env
APP_NAME="AI Pertanian Cabai"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_pertanian_cabai
DB_USERNAME=root
DB_PASSWORD=

# 🔑 PENTING: Dapatkan API Key dari https://makersuite.google.com/app/apikey
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent

SESSION_DRIVER=database
SESSION_LIFETIME=120
```

### 5️⃣ Generate App Key
```bash
php artisan key:generate
```

### 6️⃣ Buat Database
```sql
CREATE DATABASE ai_pertanian_cabai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7️⃣ Jalankan Migration
```bash
php artisan migrate
```

### 8️⃣ Seed Data Admin
```bash
php artisan db:seed --class=AdminSeeder
```

### 9️⃣ Jalankan Server
```bash
php artisan serve
```

### 🔟 Akses Aplikasi
Buka browser: **http://localhost:8000**

---

## 🔑 Login Credentials

### Admin
- **Email:** `admin@cabai.id`
- **Password:** `admin123`
- **Akses:** Semua fitur + Admin Panel

### User Demo
- **Email:** `petani@cabai.id`
- **Password:** `petani123`
- **Akses:** Chat dengan AI

---

## 📚 Dokumentasi File

Project ini dibagi menjadi **7 PART** untuk kemudahan pembelajaran:

| Part | File | Konten |
|------|------|--------|
| **1** | `PART-1-Setup-Database.md` | Setup project, .env config, migrations, seeders |
| **2** | `PART-2-Models-Core.md` | Models (User, Conversation, Message, AiSetting) + GeminiService |
| **3** | `PART-3-Controllers.md` | AuthController, ChatController, AdminController |
| **4** | `PART-4-Routes-Middleware.md` | Web routes, middleware registration |
| **5** | `PART-5-Views-Auth-Landing.md` | Landing page, login, register views |
| **6** | `PART-6-7-Views-Chat-Admin-JS.md` | Chat interface, admin panel, JavaScript |
| **7** | `README.md` | Panduan lengkap (file ini) |

---

## 🎓 Penjelasan Konsep (Sesuai Materi)

### 1. AI Persona (System Prompt)
AI dibentuk karakternya melalui **system prompt** yang disimpan di database. Admin bisa mengubah persona AI kapan saja untuk menyesuaikan gaya bicara, fokus topik, dan keterbatasan jawaban.

**Contoh Persona Default:**
```
Anda adalah AI Ahli Pertanian Cabai bernama 'CabaiBot'.
Anda membantu petani Indonesia dalam budidaya cabai.
Jawab dengan bahasa Indonesia yang mudah dipahami.
Berikan solusi praktis dan ringkas.
Fokus pada: penanaman, perawatan, hama penyakit, panen, pasca panen.
```

### 2. Conversation Memory (Konteks)
AI **tidak benar-benar mengingat**, tetapi setiap request dikirimkan dengan:
- System persona
- N pesan terakhir sebagai konteks (default: 10 pesan)
- Pertanyaan user saat ini

Ini menciptakan ilusi AI yang "mengingat" percakapan sebelumnya.

### 3. Parameter Generasi
- **Max Tokens (100-2048):** Batas panjang jawaban. Lebih kecil = lebih ringkas.
- **Temperature (0-1):** Kreativitas. 0.2-0.5 untuk jawaban informatif stabil.
- **Context Messages (5-20):** Jumlah pesan yang diingat AI.

### 4. Role-Based Access
- **Admin:** Kelola user, ubah AI persona, akses semua fitur
- **User:** Hanya akses chat dengan AI

Middleware `AdminMiddleware` proteksi route admin dari akses user biasa.

### 5. Keamanan
- API Key disimpan di `.env`, tidak di source code
- Input user dibatasi maksimal 2000 karakter
- CSRF protection pada semua form
- Validasi input server-side
- Percakapan tiap user terisolasi (user A tidak bisa lihat chat user B)

---

## 🧪 Testing

### Test Manual
```bash
# 1. Coba register user baru
# 2. Login sebagai user, kirim pesan
# 3. Buat conversation baru
# 4. Login sebagai admin
# 5. Ubah AI persona
# 6. Toggle status user
# 7. Reset password user
```

### Test dengan Tinker
```bash
php artisan tinker

# Test Models
>>> User::count();
>>> Conversation::with('messages')->first();
>>> AiSetting::getActive();

# Test Service
>>> $service = app(\App\Services\GeminiService::class);
>>> $conv = Conversation::first();
>>> $response = $service->sendMessage($conv, 'Halo');
>>> echo $response['message'];
```

### Lihat Routes
```bash
php artisan route:list
```

---

## 🐛 Troubleshooting

### Error: "SQLSTATE[HY000] [1049] Unknown database"
**Solusi:** Pastikan database `ai_pertanian_cabai` sudah dibuat di MySQL.

### Error: "Call to undefined method"
**Solusi:** Jalankan `composer dump-autoload`

### Error: "419 Page Expired" (CSRF)
**Solusi:** Pastikan layout utama punya `<meta name="csrf-token" content="{{ csrf_token() }}">`

### Error: API Gemini gagal
**Solusi:**
1. Cek API Key di `.env` sudah benar
2. Pastikan internet terhubung
3. Cek quota API di Google AI Studio

### Chat tidak muncul pesan AI
**Solusi:**
1. Buka Console browser (F12)
2. Lihat error di tab Console
3. Cek response di tab Network
4. Pastikan route `/chat/send` bisa diakses

---

## 📊 Database Schema

### Tabel: `users`
```sql
id | name | email | password | role | status | phone | address | created_at
```

### Tabel: `conversations`
```sql
id | user_id | title | last_activity_at | created_at
```

### Tabel: `messages`
```sql
id | conversation_id | role | content | tokens_used | created_at
```

### Tabel: `ai_settings`
```sql
id | system_persona | max_tokens | temperature | context_messages | is_active
```

---

## 🎯 Roadmap Pengembangan (Opsional)

Fitur tambahan yang bisa dikembangkan:
- [ ] Upload gambar untuk diagnosis hama
- [ ] Export conversation ke PDF
- [ ] Notifikasi email saat admin reset password
- [ ] Multi-language support (Indonesia & English)
- [ ] Statistik detail per user
- [ ] Rate limiting untuk prevent spam
- [ ] Voice input (speech-to-text)
- [ ] Chatbot widget untuk embed di website lain

---

## 📞 Support & Contact

**Dibuat untuk:** Tugas Praktikum Deep Learning Lanjut  
**Dosen:** Khaerul Anam, M.Kom  
**Institusi:** IKMI Cirebon  
**Pertemuan:** 14 - Pengembangan Aplikasi AI Berbasis Generative AI

---

## 📝 Lisensi

Project ini dibuat untuk keperluan **edukasi** dan pembelajaran konsep AI application engineering.

---

## 🎉 Selesai!

Project **AI Pertanian Cabai** sudah lengkap dan siap dijalankan!

Semua implementasi **100% sesuai dengan materi** dari PDF:
✅ Layered Architecture  
✅ AI Persona (System Prompt)  
✅ Role-based Access (Admin & User)  
✅ Conversation Memory  
✅ Parameter Control  
✅ Security Best Practices  

**Selamat belajar dan semoga sukses! 🚀🌶️**
