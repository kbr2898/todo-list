# Todo List API (Laravel 12)

A clean RESTful Todo API built with **Laravel 12**, supporting CRUD operations, completion toggling, and request validation.

## API Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/todos` | List all todos |
| `POST` | `/api/todos` | Create a new todo |
| `GET` | `/api/todos/{id}` | Get a single todo |
| `PUT` | `/api/todos/{id}` | Update a todo |
| `PATCH` | `/api/todos/{id}/toggle` | Toggle completion status |
| `DELETE` | `/api/todos/{id}` | Delete a todo |

## Getting Started

```bash
git clone https://github.com/kbr2898/todo-list.git
cd todo-list
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Run tests:

```bash
php artisan test
```

## License

This project is licensed under the [MIT License](LICENSE).
