 # # Task Management REST API(Laravel 12)

## 1. Техническое задание
Современный бэкенд для управления задачами: создание, просмотр, обновление и удаление задач с поддержкой пагинации, валидации и мягкого удаления.

### Требования:
- CRUD для задач (title, description, status)
- Валидация (title не пустой)
- Использовать Laravel
- Код на GitHub/GitLab

## Возможности

- Полноценный CRUD для задач (title, description, status)
- Обязательная валидация полей
- Пагинация списка задач (по 10 на страницу)
- Soft Deletes (задачи не удаляются физически из БД)
- Автоматический возврат ошибок в JSON-формате
- Feature-тесты с покрытием всех основных сценариев (PHPUnit)
- API Resources для красивого форматирования ответов
- Готов к деплою (Docker / Laravel Sail / Forge / Vapor — можно доработать)

## Технологии

- PHP 8.2+
- Laravel 12
- MySQL / PostgreSQL
- PHPUnit (feature tests)
- Composer, Artisan, Vite

## 2. Что реализовано

- Модель + миграция `Task` (id, title, description, status, timestamps, softDeletes)
- Ресурсный контроллер `Api\TaskController`
- Роуты: `Route::apiResource('tasks', TaskController::class);`
- Валидация в `store/update`
- Пагинация в `index` (`Task::paginate(10)`)
- Middleware `ForceJsonResponse` (все ошибки в JSON)
- Тесты в curl (создание, просмотр, обновление, удаление, валидация)
- Все тесты проходят
```bash
## Тесты

Все feature-тесты проходят успешно:

```bash
PASS  Tests\Feature\TaskApiTest
  ✓ it creates a task with valid data
  ✓ it requires title when creating task
  ✓ it returns paginated list of tasks
  ✓ it shows a single task
  ✓ it updates a task
  ✓ it soft deletes a task
```

## Установка и запуск

1. Клонируйте репозиторий

   ```bash
   git clone https://github.com/chigisheff/task-management-api.git
   cd task-management-api

2.Установите зависимости
```bash 
composer install
```
### #Настроить соединение с MySQL.
```bash 
cp .env.example .env

```
В файле .env
```env

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=laravel_test_api
DB_USERNAME=laravel_user
DB_PASSWORD=password
//это пример и пользователь/пароль нужно создать в БД
SESSION_DRIVER=file // если используете сессии

```

3. Выполните миграции (создаст таблицы tasks)
```bash 
php artisan key:generate
php artisan migrate
```
#### Заполнить базу тестовыми задачами (опционально)
```bash
php artisan db:seed --class=TaskSeeder
```
4. запустите сервер
```bash
php artisan serve
```
Приложение доступно на [http://localhost:8000/api/tasks](http://localhost:8000/api/tasks)
##### Эндпоинты
|   Метод   |        URL       |   Описание                  |   Тело запроса (JSON) | 
|:-----------|:------------------|:-----------------------------|:-----------------------:| 
|GET        | /api/tasks       | Список задач (с пагинацией) |             —         | 
|POST       | /api/tasks       | Создать задачу            | {"title": "str", "description": "str?", "status": "pending\|completed\|cancelled"} | 
|GET        | /api/tasks/{id}  | Одна задача               |   -                   | 
|PUT        | /api/tasks/{id}  | Обновить задачу           | {"title": "str?", "description": "str?", "status": "pending\|completed\|cancelled"} | 
|DELETE     | /api/tasks/{id}  | Удалить задачу (soft delete) |        —            | 


### Тесты в терминале

```bash
# Список (пустой)
curl http://localhost:8000/api/tasks

# Создать задание
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Сделать тестовое","description":"Laravel API","status":"pending"}'

# Получить одну (заменить 1 на реальный id)
curl http://localhost:8000/api/tasks/1

# Обновить статус
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"completed"}'

# Удалить
curl -X DELETE http://localhost:8000/api/tasks/1
```
#### Тест pagination

```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"status":"pending"}'
```
#### Ожидаемый ответ (Laravel 422 Unprocessable Entity):
```json
{
  "message": "The title field is required.",
  "errors": {
    "title": ["The title field is required."]
  }
}
```
#### Лицензия
MIT

