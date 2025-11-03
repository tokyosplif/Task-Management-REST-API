# Task Management REST API

Повнофункціональний REST API для управління задачами з JWT автентифікацією та ролевою системою доступу (RBAC).

## 📥 Встановлення та налаштування

### 1. Клонування репозиторію
```bash
git clone <repository-url>
cd Task-Management-REST-API
```

### 2. Встановлення залежностей
```bash
composer install
```

### 3. Налаштування середовища
```bash
# Копіювання файлу конфігурації
cp .env.example .env

# Генерація ключа додатку
php artisan key:generate

# Генерація JWT секрету
php artisan jwt:secret
```

### 4. Налаштування бази даних

Відредагуйте файл `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management_api
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Створення бази даних
```bash
# Створіть базу даних
mysql -u root -p
CREATE DATABASE task_management_api;
exit

# Запуск міграцій
php artisan migrate

# Заповнення тестовими даними (опціонально)
php artisan db:seed
```

### 6. Запуск сервера
```bash
php artisan serve
```

API буде доступний за адресою: `http://127.0.0.1:8000`

## 🔐 Автентифікація

Усі захищені ендпоінти вимагають JWT токен у заголовку:
```
Authorization: Bearer YOUR_JWT_TOKEN
```

## 📚 API Документація

### Базовий URL
```
http://127.0.0.1:8000/api
```

---

## 🔓 Публічні ендпоінти (без токену)

### 1. Реєстрація користувача
```http
POST /api/auth/register
Content-Type: application/json
```

**Request Body:**
```json
{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123"
}
```

**Response (201):**
```json
{
    "message": "User successfully registered",
    "data": {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "user": {
            "id": 1,
            "name": "Test User",
            "email": "test@example.com",
            "role": "user",
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z"
        }
    }
}
```

**Примітка:** Перший зареєстрований користувач автоматично отримує роль `admin`.

### 2. Вхід у систему
```http
POST /api/auth/login
Content-Type: application/json
```

**Request Body:**
```json
{
    "email": "test@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "message": "Login successful",
    "data": {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
    }
}
```

### 3. Отримання токену
```http
POST /api/auth/token
Content-Type: application/json
```

**Request Body:**
```json
{
    "email": "test@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "message": "OK",
    "data": {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
    }
}
```

---

## 🔒 Захищені ендпоінти (потрібен токен)

### 4. Отримання профілю користувача
```http
GET /api/auth/me
Authorization: Bearer YOUR_JWT_TOKEN
```

**Response (200):**
```json
{
    "message": "OK",
    "data": {
        "user": {
            "id": 1,
            "name": "Test User",
            "email": "test@example.com",
            "role": "user",
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z"
        }
    }
}
```

### 5. Вихід з системи
```http
POST /api/auth/logout
Authorization: Bearer YOUR_JWT_TOKEN
```

**Response (200):**
```json
{
    "message": "Successfully logged out"
}
```

---

## 📝 Управління задачами

### 6. Отримання списку задач
```http
GET /api/tasks
Authorization: Bearer YOUR_JWT_TOKEN
```

**Query параметри:**
- `per_page` - кількість на сторінку (за замовчуванням: 15, макс: 15)
- `status` - фільтр за статусом (`pending`, `in_progress`, `completed`)

**Приклади:**
```http
GET /api/tasks?per_page=5
GET /api/tasks?status=pending
GET /api/tasks?per_page=10&status=in_progress
```

**Response (200):**
```json
{
    "message": "OK",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "title": "Complete project",
                "description": "Final fixes and testing",
                "status": "in_progress",
                "user_id": 1,
                "created_at": "2024-01-15T10:30:00.000000Z",
                "updated_at": "2024-01-15T12:45:00.000000Z"
            }
        ],
        "first_page_url": "http://127.0.0.1:8000/api/tasks?page=1",
        "last_page": 1,
        "per_page": 15,
        "total": 1
    }
}
```

### 7. Створення нової задачі
```http
POST /api/tasks
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**Request Body:**
```json
{
    "title": "New Task",
    "description": "Task description",
    "status": "pending"
}
```

**Поля:**
- `title` - обов'язково, рядок, макс. 40 символів
- `description` - опціонально, текст
- `status` - опціонально (`pending`, `in_progress`, `completed`), за замовчуванням: `pending`

**Response (201):**
```json
{
    "message": "Created",
    "data": {
        "id": 2,
        "title": "New Task",
        "description": "Task description",
        "status": "pending",
        "user_id": 1,
        "created_at": "2024-01-15T14:30:00.000000Z",
        "updated_at": "2024-01-15T14:30:00.000000Z"
    }
}
```

### 8. Отримання конкретної задачі
```http
GET /api/tasks/1
Authorization: Bearer YOUR_JWT_TOKEN
```

**Response (200):**
```json
{
    "message": "OK",
    "data": {
        "id": 1,
        "title": "Complete project",
        "description": "Final fixes and testing",
        "status": "in_progress",
        "user_id": 1,
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T12:45:00.000000Z"
    }
}
```

### 9. Оновлення задачі
```http
PUT /api/tasks/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**Request Body:**
```json
{
    "title": "Updated title",
    "description": "Updated description",
    "status": "completed"
}
```

**Поля:** (всі опціональні)
- `title` - рядок, макс. 40 символів
- `description` - текст
- `status` - (`pending`, `in_progress`, `completed`)

**Response (200):**
```json
{
    "message": "OK",
    "data": {
        "id": 1,
        "title": "Updated title",
        "description": "Updated description",
        "status": "completed",
        "user_id": 1,
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T15:20:00.000000Z"
    }
}
```

### 10. Видалення задачі
```http
DELETE /api/tasks/1
Authorization: Bearer YOUR_JWT_TOKEN
```

**Response (200):**
```json
{
    "message": "Task deleted successfully"
}
```

---

## ❌ Обробка помилок

### Формат помилок
Усі помилки повертаються в єдиному форматі:
```json
{
    "message": "Опис помилки",
    "errors": {
        "field": ["Детальний опис помилки поля"]
    }
}
```

### Коди помилок
- **400** - Неправильний запит
- **401** - Неавторизований (відсутній або недійсний токен)
- **403** - Заборонено (недостатньо прав)
- **404** - Не знайдено
- **422** - Помилки валідації
- **500** - Внутрішня помилка сервера

### Приклади помилок

**401 Unauthorized:**
```json
{
    "message": "Unauthenticated."
}
```

**422 Validation Error:**
```json
{
    "message": "Validation failed",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 6 characters."]
    }
}
```

**403 Forbidden:**
```json
{
    "message": "This action is unauthorized"
}
```

---

## 🧪 Тестування API

### З використанням cURL

**1. Реєстрація:**
```bash
curl -X POST http://127.0.0.1:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com", 
    "password": "password123"
  }'
```

**2. Вхід:**
```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

**3. Створення задачі:**
```bash
curl -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "title": "My Task",
    "description": "Task description"
  }'
```

**4. Отримання задач:**
```bash
curl -X GET http://127.0.0.1:8000/api/tasks \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## 📊 Структура бази даних

### Таблиця `users`
```sql
- id (bigint, primary key)
- name (varchar)
- email (varchar, unique)
- password (varchar)
- role (enum: 'admin', 'user')
- remember_token (varchar, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Таблиця `tasks`
```sql
- id (bigint, primary key)
- title (varchar)
- description (text, nullable)
- status (enum: 'pending', 'in_progress', 'completed')
- user_id (bigint, foreign key -> users.id)
- created_at (timestamp)
- updated_at (timestamp)
```
