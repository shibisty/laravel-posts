# 📦 Setup
Рекомендації до запуску:
- PHP >= 8.1

Для запуску потрібно послідовно ввести наступні команди в термінал:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Можна протестувати, для цього в терміналі просто вводимо таку команду:
```test
php artisan test
```

Тут реалізовані такі ендпоінти:
```endpoints
GET    /api/posts
GET    /api/posts/{id}
POST   /api/posts
PUT    /api/posts/{id}
DELETE /api/posts/{id}
```
Більше по ним можна знайти в openapi.yaml
