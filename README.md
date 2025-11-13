# 🌟 SATU DATA LAZ AL-BAHJAH BARAT

![Laravel](https://img.shields.io/badge/Laravel-11.0-FF2D20?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php)
![AI](https://img.shields.io/badge/AI-Gemini_2.0_Flash-4285F4?style=for-the-badge&logo=google)
![PWA](https://img.shields.io/badge/PWA-Ready-5A0FC8?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Production_Ready-00D100?style=for-the-badge)

> **Sistem manajemen terpadu untuk LAZ Al-Bahjah Barat dengan AI-powered forecasting dan analisis real-time**

## 🚀 Fitur Utama

### 🤖 **AI Forecasting System**
- **Pure Gemini 2.0 Flash API** integration
- **Real-time insights** berdasarkan data historis 19 CS
- **Work week analysis** dengan perhitungan akurat (Senin-Sabtu)
- **Growth rate tracking** dan trend analysis
- **Intelligent caching** 30 menit untuk performa optimal

### 📊 **CRM & Analytics**
- Dashboard real-time dengan metrics terbaru
- Tracking performa CS individual dan tim
- Target vs achievement monitoring
- Historical data analysis dengan 104k+ records

### 🎯 **Core Modules**
- **Penyebaran Kencleng** - Manajemen distribusi kencleng
- **Pengambilan Kencleng** - Tracking pengumpulan donasi
- **Laporan CS CRM** - Customer service management
- **Absensi Digital** - Kehadiran harian dan ubudiyah
- **Kalkulator Zakat** - Tool perhitungan zakat

### 📱 **PWA Features**
- Offline-first architecture
- Mobile responsive design
- Install sebagai native app
- Push notifications ready

## 🔧 Teknologi Stack

```
Backend:     Laravel 11 + PHP 8.2+
Frontend:    Blade Templates + Bootstrap Icons
Database:    MySQL dengan 104k+ records
AI Engine:   Google Gemini 2.0 Flash API
Cache:       Laravel Cache (30min intelligent)
PWA:         Service Workers + Manifest
```

## 🛠 Installation

```bash
# Clone repository
git clone https://github.com/AdiSyahadi/app-ab-barat.git
cd app-ab-barat

# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database migration
php artisan migrate

# Start development server
php artisan serve
```

## ⚙️ Configuration

### Environment Variables (.env)

```env
# Gemini AI Configuration
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## 🤖 AI Forecasting Architecture

### Data Flow
```
Database (19 CS) → ForecastingDataService → Top 7 Selection → Gemini API → Insight Generation
```

### Core Services

**`ForecastingDataService`**
- Work week calculation (Senin-Sabtu)
- Team efficiency analysis (AB BARAT, CABANG, WAKAF)
- Growth rate computation
- CS performance ranking

**`GeminiInsightService`** 
- Pure Gemini 2.0 Flash integration
- Comprehensive prompt engineering
- Response verification & logging
- 30-minute intelligent caching

## 📈 Real-time Metrics

- **19 CS** historical data analysis
- **Top 7 performers** selection algorithm
- **109.6%** current growth rate
- **Rp 815.500** average daily performance
- **4 hari kerja** accurate timeframe calculation

## 🧪 Testing

```bash
# Test AI Forecasting System
php test_forecasting.php

# Test Pure Gemini Integration  
php test_pure_gemini.php

# Check CS Data Accuracy
php check_cs_data.php

# Forecast Data Audit
php forecast_data_audit.php

# Realtime endpoint test
curl http://localhost:8000/test-realtime
```

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── HomeController.php         # Main dashboard logic
│   ├── AbsensiController.php      # Attendance management
│   └── PengambilanController.php  # Collection tracking
├── Models/
│   ├── CustomerService.php        # CS data model
│   ├── Absensi.php               # Attendance records
│   └── LaporanPerolehan.php      # Revenue reports  
└── Services/
    ├── ForecastingDataService.php # Work week analysis
    └── GeminiInsightService.php   # AI integration

resources/views/
├── index.blade.php               # Main dashboard
├── crm.blade.php                 # CRM interface
└── kalkulator.blade.php          # Zakat calculator

public/
├── css/style2.css               # Enhanced styling
├── js/script3.js                # Interactive features
└── sw.js                        # Service worker (PWA)
```

## 🎯 Key Features Detail

### AI-Powered Forecasting
- **Authentic AI responses** (no templates)
- **Context-aware analysis** based on real CS performance
- **Actionable insights** untuk improvement strategy
- **Natural language** reporting dalam Bahasa Indonesia

### Work Week Intelligence
- **Smart date calculation** excluding weekends
- **Accurate timeframe** (4 hari kerja vs 7 hari)
- **Business-appropriate** analysis periods
- **Growth tracking** week-over-week

### Data Verification System
- **Comprehensive logging** untuk transparency
- **Data accuracy checks** sebelum AI processing
- **Response validation** untuk quality assurance
- **Real-time monitoring** system health

## 🚀 Production Deployment

### Requirements
- PHP 8.2+
- MySQL 8.0+
- Laravel 11.x
- Gemini API Key
- SSL Certificate (untuk PWA)

### Performance Optimization
- **Intelligent caching** (30 minutes)
- **Database indexing** untuk queries cepat
- **Lazy loading** untuk UI components
- **API rate limiting** untuk Gemini calls

## 📊 Monitoring & Analytics

### Built-in Logging
```php
// Comprehensive logging system
Log::info('CS patterns tersedia: ' . count($allCs));
Log::info('Top 7 CS performance data');
Log::info('Gemini API Response Status: ' . $response->status());
```

### Health Checks
- Database connectivity
- Gemini API availability  
- Cache system status
- CS data completeness

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

## 📝 Changelog

### v2.0.0 (Latest) - AI Forecasting System
- ✨ Pure Gemini 2.0 Flash integration
- 🔄 Work week calculation engine
- 📊 Real-time CS performance analysis
- 🎨 Enhanced UI dengan forecasting cards
- 🧪 Comprehensive testing suite

### v1.0.0 - Base CRM System
- 📱 PWA implementation
- 👥 Customer Service management
- 📈 Basic reporting system
- 🏢 Multi-module architecture

## 📞 Support

- **Repository**: [github.com/AdiSyahadi/app-ab-barat](https://github.com/AdiSyahadi/app-ab-barat)
- **Issues**: [GitHub Issues](https://github.com/AdiSyahadi/app-ab-barat/issues)
- **Documentation**: README.md (this file)

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

<p align="center">
<strong>Built with ❤️ for LAZ Al-Bahjah Barat</strong><br>
<em>Powered by Laravel • Enhanced by Gemini AI • Ready for Production</em>
</p>
