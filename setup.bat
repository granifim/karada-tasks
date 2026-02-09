@echo off
REM KARADA Tasks - Setup Helper for Windows

echo.
echo 🚀 KARADA Tasks - Setup Helper
echo ================================
echo.

echo 📦 Installing backend dependencies...
call composer install

echo.
echo 🔑 Generating application key...
php artisan key:generate

echo.
echo 🗄️  Running database migrations...
php artisan migrate --force

echo.
echo 📦 Installing frontend dependencies...
cd frontend
call npm install
cd ..

echo.
echo ✅ Setup completed successfully!
echo.
echo 🎯 Next steps:
echo 1. For backend: php artisan serve
echo 2. For frontend: cd frontend ^&^& npm run dev
echo.
pause
