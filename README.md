# Resume Project

This is a Laravel-based resume project that showcases your professional profile and experience.

## Prerequisites

- PHP 8.1 or higher
- Composer (PHP package manager)
- Node.js and NPM (for frontend assets)
- SQLite (included in most systems)

## Setup Instructions

1. **Clone the repository**
   ```bash
   git clone (https://github.com/BRAGAS002/resume)
   cd resume
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Create environment file**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Set up the database**
   ```bash
   touch database/database.sqlite
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Build frontend assets**
   ```bash
   npm run build
   ```
   
   Or for development with hot-reload:
   ```bash
   npm run dev
   ```

9. **Start the development server**
    ```bash
    php artisan serve
    ```

10. **Access the application**
    Open your browser and visit: `http://localhost:8000`


## License

[Your License Here]
