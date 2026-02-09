# KARADA Tasks

Простое приложение для управления личными задачами.

### Стек
- Backend: PHP 8.1+, Laravel 11
- Frontend: Vue 3 + Vite
- База данных: MySQL

### Установка бэкенда
1. В корне проекта:
   ```bash
   composer install
   cp .env.example .env   # или copy .env.example .env в Windows
   php artisan key:generate
   ```
2. Настрой параметры БД в `.env` и запусти миграции:
   ```bash
   php artisan migrate
   ```
3. Запусти сервер:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

### Установка фронтенда
1. В папке `frontend`:
   ```bash
   npm install
   npm run dev
   ```
2. Фронт доступен на `http://localhost:5173`, API — по адресу `/api` (через прокси Vite на Laravel).

### Основной функционал
- Регистрация и авторизация пользователя
- Личный список задач (CRUD) для каждого пользователя
