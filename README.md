
Тестовое задание (Junior PHP Developer)
Задача: Разработка простого API для управления задачами
REST API для управления списком задач (To-Do List) на PHP с
использованием Laravel.


Требования

1. PHP >= 8.3
2. Composer
3. Docker + Docker Compose

Установка

1. Клонирование и зависимости

git clone https://github.com/Konde2/effective-mobile.git
cd effective-mobile/effective-mobile
composer install

2. Настройка окружения

php artisan key:generate

3. Запуск MySQL

docker-compose up -d

4. Миграции

php artisan migrate

5. Запуск сервера

php artisan serve --host=127.0.0.1 --port=8000


Создать задачу
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"title":"Задача","description":"Описание","status":"pending"}'

Получить все задачи
curl http://localhost:8000/api/tasks

Обновить задачу
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"completed"}'

Удалить задачу
curl -X DELETE http://localhost:8000/api/tasks/1



Тесты
php artisan test




Кеширование
Список задач кешируется на 60 секунд. Кеш автоматически инвалидируется при:

Создании задачи
Обновлении задачи
Удалении задачи