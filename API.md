# KARADA Tasks - API Документация

Полная документация REST API приложения KARADA Tasks

## 📍 Base URL

```
http://localhost:8000/api
```

---

## 🔐 Авторизация

Все защищенные маршруты требуют передачи Bearer токена в заголовке:

```http
Authorization: Bearer {token}
```

Пример получения токена:
1. POST `/api/register` или `/api/login`
2. Получите `token` из ответа
3. Используйте в заголовке для всех защищенных запросов

---

## 📝 Маршруты

### 1️⃣ Регистрация пользователя

**POST** `/api/register`

Создает нового пользователя и возвращает API токен.

#### Параметры запроса

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|---------|
| name | string | ✅ | Имя пользователя (1-255 символов) |
| email | string | ✅ | Email (уникальный, валидный email) |
| password | string | ✅ | Пароль (минимум 8 символов) |
| password_confirmation | string | ✅ | Подтверждение пароля (должно совпадать) |

#### Пример запроса

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "securePass123",
    "password_confirmation": "securePass123"
  }'
```

#### Пример успешного ответа (201 Created)

```json
{
    "message": "User registered successfully",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    },
    "token": "1|Lk6ZsX7xA2bC9dEfGhIjKlMnOpQrStUvW"
}
```

#### Возможные ошибки

```json
{
    "message": "Validation failed",
    "errors": {
        "email": ["The email has already been taken."],
        "password": ["The password confirmation does not match."]
    }
}
```

---

### 2️⃣ Вход пользователя

**POST** `/api/login`

Аутентифицирует пользователя и возвращает API токен.

#### Параметры запроса

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|---------|
| email | string | ✅ | Email пользователя |
| password | string | ✅ | Пароль |

#### Пример запроса

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "securePass123"
  }'
```

#### Пример успешного ответа (200 OK)

```json
{
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    },
    "token": "1|Lk6ZsX7xA2bC9dEfGhIjKlMnOpQrStUvW"
}
```

#### Возможные ошибки (422 Unprocessable Entity)

```json
{
    "message": "Validation failed",
    "errors": {
        "email": ["The provided credentials are incorrect."]
    }
}
```

---

### 3️⃣ Получить профиль пользователя

**GET** `/api/profile`

(Требует авторизации)

Возвращает информацию о текущем авторизованном пользователе.

#### Пример запроса

```bash
curl -X GET http://localhost:8000/api/profile \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Пример успешного ответа (200 OK)

```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    }
}
```

---

### 4️⃣ Выход пользователя

**POST** `/api/logout`

(Требует авторизации)

Удаляет текущий API токен и выходит из системы.

#### Пример запроса

```bash
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Пример успешного ответа (200 OK)

```json
{
    "message": "Logged out successfully"
}
```

---

## 📋 Управление задачами

### 5️⃣ Получить все задачи

**GET** `/api/tasks`

(Требует авторизации)

Возвращает список всех задач текущего пользователя.

#### Параметры запроса (Query)

Нет обязательных параметров.

#### Пример запроса

```bash
curl -X GET http://localhost:8000/api/tasks \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Пример успешного ответа (200 OK)

```json
{
    "data": [
        {
            "id": 1,
            "title": "Первая задача",
            "description": "Описание первой задачи",
            "status": "in_progress",
            "priority": 4,
            "due_date": "2026-02-15",
            "karada_project": "karada_u",
            "karada_test_label": "KARADA_FULLSTACK_TEST",
            "importance_score": 80,
            "created_at": "2026-02-09T10:30:00Z",
            "updated_at": "2026-02-09T10:30:00Z"
        },
        {
            "id": 2,
            "title": "Вторая задача",
            "description": null,
            "status": "new",
            "priority": 2,
            "due_date": null,
            "karada_project": "prohuntr",
            "karada_test_label": "KARADA_FULLSTACK_TEST",
            "importance_score": 40,
            "created_at": "2026-02-09T11:00:00Z",
            "updated_at": "2026-02-09T11:00:00Z"
        }
    ]
}
```

---

### 6️⃣ Создать новую задачу

**POST** `/api/tasks`

(Требует авторизации)

Создает новую задачу для текущего пользователя.

#### Параметры запроса

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|---------|
| title | string | ✅ | Название (5-120 символов) |
| description | string | ❌ | Описание задачи |
| status | string | ✅ | Статус (new, in_progress, done, archived) |
| priority | integer | ✅ | Приоритет (1-5) |
| due_date | string | ❌ | Дедлайн (формат: YYYY-MM-DD) |
| karada_project | string | ✅ | Проект (karada_u, prohuntr, other) |

**Автоматически устанавливаются на бэкенде:**
- `user_id` - текущий пользователь
- `karada_test_label` - "KARADA_FULLSTACK_TEST"
- `importance_score` - priority * 20

#### Пример запроса

```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "title": "Купить продукты",
    "description": "Молоко, хлеб, яйца",
    "status": "new",
    "priority": 3,
    "due_date": "2026-02-20",
    "karada_project": "karada_u"
  }'
```

#### Пример успешного ответа (201 Created)

```json
{
    "message": "Task created successfully",
    "data": {
        "id": 5,
        "title": "Купить продукты",
        "description": "Молоко, хлеб, яйца",
        "status": "new",
        "priority": 3,
        "due_date": "2026-02-20",
        "karada_project": "karada_u",
        "karada_test_label": "KARADA_FULLSTACK_TEST",
        "importance_score": 60,
        "created_at": "2026-02-09T14:30:00Z",
        "updated_at": "2026-02-09T14:30:00Z"
    }
}
```

#### Возможные ошибки (422 Unprocessable Entity)

```json
{
    "message": "Validation failed",
    "errors": {
        "title": ["The title field is required.", "The title must be at least 5 characters."],
        "priority": ["The priority must be between 1 and 5."]
    }
}
```

---

### 7️⃣ Получить одну задачу

**GET** `/api/tasks/{id}`

(Требует авторизации)

Возвращает информацию о конкретной задаче. Доступна только если задача принадлежит пользователю.

#### Параметры URL

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|---------|
| id | integer | ✅ | ID задачи |

#### Пример запроса

```bash
curl -X GET http://localhost:8000/api/tasks/5 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Пример успешного ответа (200 OK)

```json
{
    "data": {
        "id": 5,
        "title": "Купить продукты",
        "description": "Молоко, хлеб, яйца",
        "status": "new",
        "priority": 3,
        "due_date": "2026-02-20",
        "karada_project": "karada_u",
        "karada_test_label": "KARADA_FULLSTACK_TEST",
        "importance_score": 60,
        "created_at": "2026-02-09T14:30:00Z",
        "updated_at": "2026-02-09T14:30:00Z"
    }
}
```

#### Возможные ошибки

- **403 Forbidden** - если задача принадлежит другому пользователю
- **404 Not Found** - если задача не существует

---

### 8️⃣ Обновить задачу

**PUT** `/api/tasks/{id}`

(Требует авторизации)

Обновляет информацию о задаче. Доступна только если задача принадлежит пользователю.

#### Параметры URL

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|---------|
| id | integer | ✅ | ID задачи |

#### Параметры запроса

Все параметры опциональны (отправляйте только что хотите изменить):

| Параметр | Тип | Описание |
|----------|-----|---------|
| title | string | Новое название (5-120 символов) |
| description | string | Новое описание |
| status | string | Новый статус (new, in_progress, done, archived) |
| priority | integer | Новый приоритет (1-5) |
| due_date | string | Новый дедлайн (YYYY-MM-DD) |
| karada_project | string | Новый проект (karada_u, prohuntr, other) |

**Примечание:** `karada_test_label` и `importance_score` игнорируются, если их отправить. Они пересчитываются на бэкенде.

#### Пример запроса

```bash
curl -X PUT http://localhost:8000/api/tasks/5 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "status": "in_progress",
    "priority": 5,
    "due_date": "2026-02-18"
  }'
```

#### Пример успешного ответа (200 OK)

```json
{
    "message": "Task updated successfully",
    "data": {
        "id": 5,
        "title": "Купить продукты",
        "description": "Молоко, хлеб, яйца",
        "status": "in_progress",
        "priority": 5,
        "due_date": "2026-02-18",
        "karada_project": "karada_u",
        "karada_test_label": "KARADA_FULLSTACK_TEST",
        "importance_score": 100,
        "created_at": "2026-02-09T14:30:00Z",
        "updated_at": "2026-02-09T14:35:00Z"
    }
}
```

---

### 9️⃣ Удалить задачу

**DELETE** `/api/tasks/{id}`

(Требует авторизации)

Удаляет задачу. Доступна только если задача принадлежит пользователю.

#### Параметры URL

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|---------|
| id | integer | ✅ | ID задачи |

#### Пример запроса

```bash
curl -X DELETE http://localhost:8000/api/tasks/5 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### Пример успешного ответа (200 OK)

```json
{
    "message": "Task deleted successfully"
}
```

---

## 📊 Коды ответов

| Код | Статус | Описание |
|-----|--------|---------|
| 200 | OK | Успешный запрос |
| 201 | Created | Ресурс успешно создан |
| 400 | Bad Request | Неверные параметры |
| 401 | Unauthorized | Требуется авторизация |
| 403 | Forbidden | Доступ запрещен |
| 404 | Not Found | Ресурс не найден |
| 422 | Unprocessable Entity | Ошибка валидации |
| 500 | Internal Server Error | Ошибка сервера |

---

## 🔐 Примечания безопасности

### ✅ Правильное использование

```bash
# 1. Всегда отправляйте токен в заголовке
Authorization: Bearer {token}

# 2. Используйте HTTPS для передачи токенов
https://api.example.com/api/tasks

# 3. Не отправляйте karada_test_label или importance_score
# Они пересчитываются автоматически
```

### ❌ Неправильное использование

```bash
# Не отправляйте токен в URL
GET /api/tasks?token=xxx  # ❌ НЕПРАВИЛЬНО

# Не отправляйте пароль повторно
# Отправляйте только токен
```

---

## 🧪 Примеры использования

### JavaScript/Fetch

```javascript
// Регистрация
const response = await fetch('http://localhost:8000/api/register', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        name: 'John',
        email: 'john@example.com',
        password: 'password123',
        password_confirmation: 'password123'
    })
});

const data = await response.json();
localStorage.setItem('token', data.token);
```

### JavaScript/Axios

```javascript
// Создание задачи
const axios = require('axios');

const api = axios.create({
    baseURL: 'http://localhost:8000/api',
    headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`
    }
});

const task = await api.post('/tasks', {
    title: 'New Task',
    status: 'new',
    priority: 3,
    karada_project: 'karada_u'
});
```

### Python/Requests

```python
import requests

headers = {
    'Authorization': f"Bearer {token}"
}

response = requests.get(
    'http://localhost:8000/api/tasks',
    headers=headers
)

tasks = response.json()['data']
for task in tasks:
    print(f"- {task['title']} ({task['status']})")
```

### cURL

```bash
# Создать задачу
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -d '{
    "title": "My Task",
    "status": "new",
    "priority": 3,
    "karada_project": "karada_u"
  }' | jq .

# Получить все задачи
curl http://localhost:8000/api/tasks \
  -H "Authorization: Bearer TOKEN" | jq '.data[] | {id, title, status}'
```

---

## 🐛 Решение проблем API

### 401 Unauthorized

**Причина:** Токен отсутствует, истек или неверный

```bash
# Решение:
1. Убедитесь, что отправляете заголовок Authorization
2. Проверьте что токен не истек
3. Попробуйте заново войти и получить новый токен
```

### 403 Forbidden

**Причина:** Вы пытаетесь получить доступ к задаче другого пользователя

```bash
# Решение:
1. Проверьте ID задачи
2. Убедитесь, что это ваша задача
3. GET /api/tasks для просмотра только своих задач
```

### 422 Unprocessable Entity

**Причина:** Ошибка валидации данных

```bash
# Решение:
1. Проверьте все обязательные поля
2. Проверьте условия валидации (длина, тип)
3. Изучите сообщение об ошибке в поле "errors"
```

---

## 🔄 Предложенный workflow

```
1. POST /api/register        → Получить token
2. GET  /api/profile         → Проверить авторизацию
3. POST /api/tasks           → Создать 1-2 задачи
4. GET  /api/tasks           → Получить все задачи
5. PUT  /api/tasks/{id}      → Обновить задачу
6. DELETE /api/tasks/{id}    → Удалить задачу
7. POST /api/logout          → Выход
```

---

## 📞 Поддержка

Если возникли проблемы с API:
1. Проверьте логи: `storage/logs/laravel.log`
2. Убедитесь, что сервер запущен: `php artisan serve`
3. Проверьте правильность URL и заголовков
4. Пересоздайте токен заново через логин
