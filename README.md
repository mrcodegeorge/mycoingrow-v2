# Coingrow: Behavioral Fintech OS (V2)

![Coingrow Banner](https://raw.githubusercontent.com/mrcodegeorge/mycoingrow-v2/main/public/og-image.png)

Coingrow is a high-fidelity, behavioral fintech operating system designed to automate wealth growth through "Smart Split" logic and goal-driven intelligence. Built with a premium dark-mode aesthetic, it provides a seamless bridge between daily spending and long-term financial security.

## 🚀 Key Features

### 🧠 Smart Split Engine
The core of Coingrow. Set custom allocation rules for every incoming deposit. Your money is automatically distributed across your goals (e.g., 20% to Rent, 10% to Travel, 70% to Main Wallet) the moment it hits your account.

### 🎯 Goal Intelligence
Professional goal tracking with real-time velocity analytics.
- **Auto-Balance**: Our algorithm ensures your highest priority goals are funded first.
- **Smart Lock**: Optional security feature to prevent withdrawals until a target date or amount is met.
- **Lucide Iconography**: Professional, high-end visual representation of your financial buckets.

### 💳 Real-time Paystack Integration
Seamless deposit flow using the official Paystack Inline checkout. Supports Mobile Money and Card payments with automatic transaction reference tracking and ledger logging.

### ✨ Premium UX/UI
- **Fintech OS Aesthetic**: A custom-crafted, dark-mode-first design with glassmorphism and smooth micro-animations.
- **Animated Dashboards**: Real-time progress bars and interactive "bouncing" goal icons.
- **Dynamic Onboarding**: An immersive, multi-step welcome experience for new users to master the OS instantly.

### 🛡️ Security & Reliability
- **Encrypted Ledger**: Every kobo/pesewa is tracked with a robust transaction logging service.
- **Server-Authoritative Logic**: All splits and withdrawals are validated backend-side to prevent tampering.
- **Clean Architecture**: Built on Laravel 12, Vue 3, and Inertia.js for maximum performance and stability.

## 🛠️ Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Vue.js 3 (Composition API)
- **State/Routing**: Inertia.js
- **Styling**: TailwindCSS 4.0
- **Icons**: Lucide Vue Next
- **Charts**: Chart.js
- **Payments**: Paystack Inline JS

## 📦 Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/mrcodegeorge/mycoingrow-v2.git
   cd mycoingrow-v2
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Ensure you add your `PAYSTACK_PUBLIC_KEY` and `VITE_PAYSTACK_PUBLIC_KEY` to the `.env` file.*

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Start Development Servers**
   ```bash
   php artisan serve
   npm run dev
   ```

## 📈 Roadmap

- [ ] **AI-Driven Forecasts**: Predicting goal completion dates based on historical deposit frequency.
- [ ] **Recurring Deposits**: Scheduled smart splits from external bank accounts.
- [ ] **Mobile Native App**: Porting the OS experience to iOS and Android using Capacitor.

## 📄 License

The Coingrow Fintech OS is open-source software licensed under the [MIT license](LICENSE.md).

---

Built with ❤️ by [mrcodegeorge](https://github.com/mrcodegeorge)
