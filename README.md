# ShopBox

**ShopBox** — это веб-приложение на Laravel 11, работающее через Docker и MariaDB, с реализацией полноценного RESTful API для магазина товаров с поддержкой регистрации, авторизации, CRUD по товарам, комментариям, фильтрами и историей покупок.

---

## 🚀 Стек технологий

* **PHP** (Laravel Framework 11.x)
* **MariaDB** (11.x)
* **Docker** + docker-compose
* **RESTful API** (без frontend, только API)

---

## 📦 Быстрый старт

### 1. Клонирование репозитория

```bash
git clone <ваш-репозиторий> /var/www/shopbox
cd /var/www/shopbox
```

### 2. Запуск в Docker (всё происходит автоматически)

```bash
docker-compose up --build
```

* Laravel стартует на [http://localhost:8000](http://localhost:8000)
* База данных MariaDB доступна на порту 33066

### 3. Тест API (пример)

```bash
curl -X POST http://localhost:8000/api/register \
-H "Content-Type: application/json" \
-d '{"name":"testuser","email":"testuser@example.com","password":"password","password_confirmation":"password"}'
```

---

## 🧑‍💻 Функциональность (реализовано/планируется)

🔒 Аутентификация (API)
Используется Laravel Sanctum.

Регистрация
```bash
curl -X POST http://localhost:8000/api/register \
-H "Content-Type: application/json" \
-d '{"name":"testuser","email":"testuser@example.com","password":"password","password_confirmation":"password"}'
Вход и получение токена


curl -X POST http://localhost:8000/api/login \
-H "Content-Type: application/json" \
-d '{"email":"testuser@example.com","password":"password"}'
Получить данные авторизованного пользователя

curl -X GET http://localhost:8000/api/user \
-H "Authorization: Bearer <твой_токен>"
🧑‍💻 Проверка CRUD API
NB: Для операций POST, PATCH, DELETE желательно использовать авторизацию (добавляй заголовок -H "Authorization: Bearer <токен>").

1. Категории
Создать категорию (через tinker)

php artisan tinker
\App\Models\Category::create(['name' => 'Телефоны']);
exit
Получить список категорий

curl -X GET http://localhost:8000/api/categories
2. Товары
Получить список товаров (с фильтрами)

curl -X GET http://localhost:8000/api/products
curl -G http://localhost:8000/api/products --data-urlencode "category_id=1" --data-urlencode "price_min=100" --data-urlencode "price_max=1000" --data-urlencode "sort=popularity"
Создать товар

curl -X POST http://localhost:8000/api/products \
  -H "Authorization: Bearer <твой_токен>" \
  -F "name=iPhone 15" \
  -F "description=Самый новый смартфон Apple" \
  -F "price=999.99" \
  -F "category_id=1"
Получить один товар

curl -X GET http://localhost:8000/api/products/1
Обновить товар

curl -X PATCH http://localhost:8000/api/products/1 \
  -H "Authorization: Bearer <твой_токен>" \
  -H "Content-Type: application/json" \
  -d '{"price":899.99}'
Удалить товар

curl -X DELETE http://localhost:8000/api/products/1 \
  -H "Authorization: Bearer <твой_токен>"
3. Комментарии к товарам
Получить комментарии к товару

curl -X GET http://localhost:8000/api/products/1/comments
Добавить комментарий (авторизованный)

curl -X POST http://localhost:8000/api/comments \
  -H "Authorization: Bearer <твой_токен>" \
  -H "Content-Type: application/json" \
  -d '{"product_id":1, "comment":"Отличный телефон!"}'
Удалить комментарий (авторизованный)

curl -X DELETE http://localhost:8000/api/comments/1 \
  -H "Authorization: Bearer <твой_токен>"
4. История покупок (orders)
Получить историю заказов пользователя (авторизованный)

curl -X GET http://localhost:8000/api/orders \
  -H "Authorization: Bearer <твой_токен>"
Создать заказ (авторизованный)

curl -X POST http://localhost:8000/api/orders \
  -H "Authorization: Bearer <твой_токен>" \
  -H "Content-Type: application/json" \
  -d '{"items":[{"product_id":1,"quantity":2}]}'

```
---

## ⚙️ Docker окружение

### `docker-compose.yml`

* **app** — PHP 8.2 + Laravel + Composer + nodejs (по необходимости)
* **db** — MariaDB 11
* Миграции и key\:generate выполняются автоматически при запуске контейнера.

### Доступ к БД:

* Host: `localhost`
* Port: `33066`
* User: `shopbox`
* Password: `shopbox`
* Database: `shopbox`

---

## 📂 Структура проекта

```
/var/www/shopbox
│
├── app/
├── database/
│   └── migrations/
├── routes/
│   ├── api.php          # REST API маршруты
│   └── web.php          # (опционально) web-интерфейс
├── docker-compose.yml
├── Dockerfile
├── README.md
└── ...
```

---

## 🔒 Аутентификация (API)

Используется [Laravel Sanctum](https://laravel.com/docs/11.x/sanctum).

**Основные endpoint'ы:**

* `POST /api/register` — регистрация пользователя
* `POST /api/login` — вход, получение токена
* `POST /api/logout` — выход (требует токен)
* `GET /api/user` — информация о текущем пользователе (по токену)

---

## 🛠️ Как расширять

* Для каждой новой сущности (Product, Category, Order...) — создаём модель, миграцию, контроллер, роуты API.

---

## 📝 TODO

*

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).