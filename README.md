# Subscription-based SaaS

A comprehensive **Performance Management and Risk Management SaaS Platform** designed for government departments and public sector organizations. This subscription-based platform enables organizations to create logic models, manage programs, track strategic outcomes, and implement performance measurement strategies.

## 🎯 Overview

This platform is a powerful tool for:
- **Logic Model Creation & Management** - Build and manage logic models for programs and initiatives
- **Performance Measurement Strategy** - Implement comprehensive performance measurement frameworks
- **Risk Management & Assessment** - Assess and monitor organizational risks
- **Program Alignment Architecture (PAA)** - Track program alignments with strategic outcomes
- **Department Management** - Manage multiple departments with strategic objectives
- **Subscription Management** - Stripe-powered subscription system with multiple plans
- **Multi-language Support** - Supports 8+ languages for international organizations

## ✨ Key Features

### Core Functionality
- 📊 **Logic Model Components** - Define inputs, activities, outputs, outcomes, and impacts
- 🎯 **Strategic Outcomes Tracking** - Monitor departmental strategic objectives
- 📈 **Program & Sub-Program Management** - Organize initiatives hierarchically
- 👥 **User Management** - Role-based access control for different organizational levels
- 💳 **Stripe Integration** - Secure payment processing via Laravel Cashier
- 📧 **Email Notifications** - Automated invoice and notification system
- 🌍 **Multi-language** - English, French, Spanish, Italian, German, Russian, Chinese, Arabic

### Subscription Features
- Free trial period (7 days)
- Multiple subscription plans
- User creation limits per plan
- Module-based access control
- Payment method management
- Subscription renewal and upgrade

## 🚀 Requirements

- PHP >= 8.2
- Composer
- MySQL >= 5.7 or MariaDB
- Node.js >= 18.x & NPM
- XAMPP/WAMP/MAMP or similar local server
- Stripe Account (for payments)

## 📦 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/Peerzada-Zain-Nizami/Subscription-based-SaaS.git
cd Subscription-based-SaaS
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the environment file
copy .env.example .env
```

Edit `.env` file with your configuration:

```env
APP_NAME="Subscription-based SaaS"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ormaf_subscription
DB_USERNAME=root
DB_PASSWORD=

# Mail Configuration (for invoices and notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Stripe Configuration (Laravel Cashier)
STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Setup

```bash
# Create database (if using XAMPP/MySQL)
# Open phpMyAdmin and create a database named 'ormaf_subscription'

# Run migrations
php artisan migrate

# Seed database with sample data (optional)
php artisan db:seed
```

### 6. Create Storage Link

```bash
php artisan storage:link
```

### 7. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 8. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 🗄️ Database Structure

### Main Tables
- **users** - User accounts with role management
- **departments** - Organization departments
- **programs** - Programs with logic models
- **sub_programs** - Sub-programs under main programs
- **logic_models** - Logic model definitions
- **logic_model_components** - Components (inputs, outputs, outcomes)
- **subscriptions** - User subscription records (Stripe Cashier)
- **plans** - Subscription plans
- **modules** - System modules
- **features** - Plan features
- **countries, states, cities** - Geographic data

## 💳 Stripe Configuration

1. Create a Stripe account at [stripe.com](https://stripe.com)
2. Get your API keys from Dashboard > Developers > API keys
3. Add keys to `.env` file
4. Configure webhook endpoint: `https://yourdomain.com/stripe/webhook`
5. Add webhook secret to `.env`

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## 📂 Project Structure

```
├── app/
│   ├── Http/Controllers/    # Application controllers
│   ├── Models/               # Eloquent models
│   ├── Services/             # Business logic services
│   └── Mail/                 # Email templates
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── views/                # Blade templates
│   ├── js/                   # JavaScript files
│   └── css/                  # Stylesheets
├── routes/
│   └── web.php               # Web routes
└── public/                   # Public assets
```

## 🔧 Configuration

### Setting up Subscription Plans

1. Login as admin
2. Navigate to Plans Management
3. Create subscription plans with:
   - Plan name and description
   - Price per year
   - User creation limits
   - Module access
   - Feature lists

### Configuring Modules

Modules represent different system functionalities:
- Logic Model Management
- Risk Management
- Performance Measurement
- Program Management

## 🌐 Localization

Add new languages by creating translation files in:
```
lang/{language_code}/
```

Supported languages:
- English (en)
- French (fr)
- Spanish (sp)
- Italian (it)
- German (gr)
- Russian (ru)
- Chinese (ch)
- Arabic (ae)

## 🔐 Security

- All passwords are hashed using bcrypt
- CSRF protection enabled on all forms
- SQL injection protection via Eloquent ORM
- XSS protection in Blade templates
- Secure payment processing via Stripe

## 📝 License

This project is licensed under the MIT License.

## 👥 Support

For support, email support@yourdomain.com or create an issue in the repository.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Contact

- **Developer**: Jawad Ahmad
- **Repository**: https://github.com/Peerzada-Zain-Nizami/Subscription-based-SaaS

---

Built with ❤️ using Laravel 11 and modern web technologies.
