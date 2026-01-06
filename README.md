# SmartSleep AI 🌙✨

**SmartSleep AI** adalah aplikasi web premium yang memberikan rekomendasi jadwal tidur terpersonalisasi. Menggunakan pendekatan **Hybrid Intelligence**, aplikasi ini menggabungkan **Logika Berbasis Aturan (Rule-Based Logic)** yang presisi dengan kecanggihan **Generative AI (OpenRouter/Gemini)**.

Didesain dengan estetika modern, SmartSleep AI membantu Anda menemukan ritme sirkadian terbaik untuk produktivitas maksimal.

---

## 🚀 Fitur Unggulan

*   **⚡ Analisis Presisi**: Mengevaluasi usia, pola aktivitas, konsumsi kafein, dan tingkat kelelahan harian.
*   **🧠 Hybrid AI Logic**:
    *   **Rule-Based**: Klasifikasi instan (misalnya, *Digital Jetlag*, *High Fatigue*) untuk landasan logika yang kuat.
    *   **Generative AI**: Jadwal tidur/bangun spesifik dan saran gaya hidup yang dibuat oleh AI.
*   **🎨 Midnight Premium UI**:
    *   **Deep Dark Theme**: Tema *Midnight Premium* dengan latar belakang *slate* gelap untuk kenyamanan mata maksimal (reduksi *eye strain*).
    *   **Vertical Hero Result**: Tampilan hasil analisis yang lebih rapi dengan fokus utama pada rekomendasi waktu tidur.
    *   **Glassmorphism Eksklusif**: Efek kaca modern dengan *subtle gradients* yang elegan.
    *   **Modern Typography**: Menggunakan *Outfit* & *Plus Jakarta Sans* untuk hierarki informasi yang jelas.
*   **🔒 Privacy First**: Tanpa database, menggunakan sesi PHP yang ringan dan cepat.

---

## 🛠️ Stack Teknologi

*   **Core**: PHP 8.x (Native)
*   **Styling**: Modern CSS3 (Variables, Mesh Gradients, Glassmorphism)
*   **Fonts**: Google Fonts (Outfit & Plus Jakarta Sans)
*   **AI Integration**: OpenRouter API Suite (Gemini/GPT models)
*   **Environment**: XAMPP / Laragon / PHP Built-in Server

---

## 📂 Struktur Folder

```text
/smartsleep-ai
├── index.php              # Dashboard Utama (Form Input)
├── process.php            # Core Logic (Data Sanitization & AI trigger)
├── result.php             # Dashboard Hasil (AI Analysis Display)
├── /config
│   └── ai_config.php      # Pusat Konfigurasi (API Key & Model)
├── /services
│   └── AiService.php      # AI Integration Layer
└── /assets
    └── /css
        └── style.css      # Premium Design System
```

---

## ⚙️ Instalasi & Pengoperasian

1.  **Clone Repositori**:
    ```bash
    git clone https://github.com/username/smartsleep-ai.git
    ```
2.  **Konfigurasi API**:
    *   Buka `config/ai_config.php`.
    *   Masukkan OpenRouter API Key Anda pada konstanta `OPENAI_API_KEY`.
    *   *(Default model: Google Gemini 2.0 Flash via OpenRouter).*
3.  **Jalankan Server**:
    Apabila menggunakan PHP CLI:
    ```bash
    php -S localhost:8000
    ```
4.  **Akses Browser**:
    Buka `http://localhost:8000` atau direktori XAMPP Anda.

---

## 🧠 Alur Kerja Sistem

1.  **Input Data**: Pengguna mengisi profil aktivitas dan kebiasaan tidur melalui formulir interaktif.
2.  **Klasifikasi Logika**: PHP melakukan validasi server-side dan menentukan kategori tidur awal (Rule-based classification).
3.  **Sintesis AI**: `AiService` mengirim konteks data ke OpenRouter untuk menghasilkan analisis mendalam dan saran personal.
4.  **Visualisasi**: Hasil ditampilkan dalam antarmuka *Glassmorphism* yang elegan dengan detail waktu istirahat yang optimal.

---

Developed with ❤️ for better sleep health.
