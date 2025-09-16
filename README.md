<div align="center">
  <img src="public/images/clearn.png" width="400" alt="Clearn Logo">
</div>

# 🎓 Clearn - Advanced Learning Management System

<div align="center">
  <img src="https://img.shields.io/badge/Laravel-9.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="TailwindCSS">
  <img src="https://img.shields.io/badge/Livewire-2.x-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire">
  <img src="https://img.shields.io/badge/Bootstrap-4.x-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
</div>

<div align="center">
  <h3>🚀 A comprehensive, modern Learning Management System built with Laravel</h3>
  <p>Empowering educators and learners with advanced self-regulated learning tools, interactive assessments, and comprehensive progress tracking.</p>
</div>

---

## ✨ Features

### 🎯 **Core Learning Features**
- **📚 Tutorial Management** - Interactive video tutorials with progress tracking
- **📝 Assessment System** - Comprehensive quiz and assessment tools
- **🎯 Goal Setting** - Self-regulated learning (SRL) goal management
- **📊 Progress Tracking** - Detailed analytics and learning progress visualization
- **🎥 Video Learning** - Integrated video player with progress saving
- **📋 Project Submissions** - Code submission and evaluation system

### 👨‍🏫 **Educator Tools**
- **📈 Analytics Dashboard** - Comprehensive student performance analytics
- **👥 Student Management** - Individual student progress monitoring
- **📤 Content Upload** - Easy tutorial and resource management
- **💬 Messaging System** - Built-in communication tools
- **🏆 Assessment Creation** - Dynamic quiz and assessment builder

### 🔐 **Advanced Features**
- **🔒 Role-Based Access Control** - Student and lecturer permissions
- **📱 Responsive Design** - Mobile-friendly interface
- **⚡ Real-time Updates** - Livewire-powered dynamic components
- **📊 Interactive Charts** - Data visualization with Chart.js
- **🎨 Modern UI** - TailwindCSS and Bootstrap integration

---

## 🛠️ Technology Stack

| Category | Technologies |
|----------|-------------|
| **Backend** | PHP 8.0+, Laravel 9.x |
| **Frontend** | TailwindCSS, Bootstrap 4, Alpine.js |
| **Interactive** | Livewire 2.x, Chart.js |
| **Database** | MySQL/PostgreSQL (Laravel compatible) |
| **File Processing** | PHP-FFmpeg for video processing |
| **Development** | Vite, Sass, PostCSS |

---

## 📦 Installation

### Prerequisites
- PHP 8.0 or higher
- Composer
- Node.js & NPM
- MySQL/PostgreSQL database

### Quick Setup

```bash
# Clone the repository
git clone https://github.com/AlphaZigy/Clearn.git
cd Clearn

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env file
# Then run migrations
php artisan migrate

# Seed the database (optional)
php artisan db:seed

# Build assets
npm run build

# Start the development server
php artisan serve
```

---

## 🎯 Usage

### For Students
1. **📝 Register/Login** - Create your student account
2. **🎯 Set Goals** - Define your learning objectives through SRL introduction
3. **📚 Access Tutorials** - Browse and watch interactive video content
4. **📊 Track Progress** - Monitor your learning journey
5. **📝 Take Assessments** - Complete quizzes and submit projects
6. **💬 Communicate** - Message instructors and peers

### For Educators
1. **📊 Dashboard Access** - Monitor student performance
2. **📤 Upload Content** - Add tutorials, notes, and resources
3. **📝 Create Assessments** - Build quizzes and assignments
4. **👥 Manage Students** - Track individual progress
5. **📈 Analytics** - View detailed learning analytics

---

## 📁 Project Structure

```
app/
├── Charts/              # Chart configurations
├── Http/
│   ├── Controllers/     # Application controllers
│   ├── Livewire/       # Livewire components
│   └── Middleware/     # Custom middleware
├── Models/             # Eloquent models
└── Policies/           # Authorization policies

resources/
├── views/              # Blade templates
├── css/                # Stylesheets
└── js/                 # JavaScript files

database/
├── migrations/         # Database migrations
└── seeders/           # Database seeders

public/
├── uploads/           # User uploaded files
├── Videos/            # Video content
└── css/js/           # Compiled assets
```

---

## 🔧 Configuration

### Environment Variables
Key configuration options in your `.env` file:

```env
# Application
APP_NAME="Clearn"
APP_ENV=production
APP_DEBUG=false

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clearn
DB_USERNAME=your_username
DB_PASSWORD=your_password

# File Upload Limits
UPLOAD_MAX_FILESIZE=100M
POST_MAX_SIZE=100M
```

---

## 🤝 Contributing

We welcome contributions! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation as needed
- Use meaningful commit messages

---

## 📋 Requirements

- **PHP**: 8.0+
- **Laravel**: 9.x
- **Node.js**: 16.x+
- **Database**: MySQL 5.7+ or PostgreSQL 9.6+
- **Memory**: 512MB minimum
- **Storage**: 1GB+ for media files

---

## 📄 License

This project is open-sourced software licensed under the [Apache License 2.0](LICENSE).

---

## 🐛 Bug Reports & Feature Requests

Found a bug or have a feature request? Please create an issue on our [GitHub Issues](https://github.com/AlphaZigy/Clearn/issues) page.

---

### 📱 Contact Details

- **📧 Email**: info@dubzig.co.zw
- **🌐 Website**: www.dubzig.co.zw
- **🐙 GitHub**: [@AlphaZigy](https://github.com/AlphaZigy)
- **📱 Phone/WhatsApp**: +263 78 544 7337

---

<div align="center">
  <h3>💖 Support the Project</h3>
  <p>If you find this project helpful, consider supporting its development!</p>
  
  <a href="https://dubzig.co.zw/buymeacoffee/" target="_blank">
    <img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" width="200">
  </a>
</div>

---

<div align="center">
  <p>Built with ❤️ by <a href="https://github.com/AlphaZigy">AlphaZigy</a></p>
  <p>© 2025 Dubzig. All rights reserved.</p>
</div>
