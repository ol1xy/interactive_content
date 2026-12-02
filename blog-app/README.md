# Блог на Laravel


## Основные возможности

1. **Управление публикациями**
   * Создание, просмотр, редактирование и удаление постов.
   * Три состояния статьи:
     * **Черновик** — скрыт от читателей, виден только в панели управления.
     * **Запланирован** — ждёт наступления указанной даты и времени публикации.
     * **Опубликован** — доступен в общей ленте и открыт для комментирования.
   * Быстрая публикация и снятие с публикации одной кнопкой из списка постов.
   * Попытка открыть черновик или отложенный пост по прямой ссылке возвращает ошибку `404`.

2. **Автоматическая публикация по времени**
   * Реализована консольная команда `posts:publish-scheduled` ([app/Console/Commands/PublishScheduledPosts.php](app/Console/Commands/PublishScheduledPosts.php)).
   * Команда находит все запланированные посты, у которых время публикации уже наступило (`published_at <= now()`), и переводит их в статус «Опубликован».
   * В файле [routes/console.php](routes/console.php) команда поставлена в расписание с запуском каждую минуту.

3. **Модерируемое комментирование**
   * Форма комментариев отображается только у опубликованных постов.
   * Каждый новый комментарий сохраняется со статусом «На проверке» и не показывается на сайте до одобрения.
   * На странице модерации доступна фильтрация по статусам и действия: «Одобрить», «Отклонить», «Удалить».

4. **Распределение логики через события**
   * При публикации поста (как вручную из контроллера, так и автоматически из консольной команды) отправляется событие `PostPublished` с указанием источника (`manual` или `scheduler`).
   * Слушатель `LogPostPublished` перехватывает это событие и записывает информацию о выходе статьи в журнал `storage/logs/laravel.log`.
   * При отправке нового комментария срабатывает событие `CommentSubmitted`, а слушатель `NotifyModeratorOfNewComment` фиксирует уведомление для модератора в журнале.

---

## Структура проекта

* `database/migrations/` — таблицы `posts` и `comments` (связь с каскадным удалением комментариев при удалении поста).
* `app/Models/Post.php`, `app/Models/Comment.php` — модели таблиц, связи и готовые выборки (`published`, `readyToPublish`, `pending`, `approved`).
* `app/Http/Controllers/PostController.php` — лента блога, страница поста и управление публикациями.
* `app/Http/Controllers/CommentController.php` — сохранение комментариев и панель модерации.
* `app/Console/Commands/PublishScheduledPosts.php` — консольная команда автопубликации.
* `app/Events/` и `app/Listeners/` — события `PostPublished`, `CommentSubmitted` и их обработчики.
* `routes/web.php`, `routes/console.php` — веб-маршруты и расписание консольных команд.
* `resources/views/` и `public/css/app.css` — шаблоны страниц и стили.

---

## Локальный запуск (через Docker Compose)

Из корневой папки репозитория:

```bash
# Накатить таблицы в SQLite (если база ещё пустая)
docker compose run --rm -w /app/blog-app composer php artisan migrate

# Запустить сайт на http://localhost:8000
docker compose run --rm -p 8000:8000 -w /app/blog-app composer php artisan serve --host=0.0.0.0 --port=8000
```

Проверка отложенной публикации и расписания:

```bash
# Разовый запуск команды автопубликации
docker compose run --rm -w /app/blog-app composer php artisan posts:publish-scheduled

# Постоянный планировщик в терминале (раз в минуту проверяет расписание)
docker compose run --rm -w /app/blog-app composer php artisan schedule:work

# Просмотр списка событий и слушателей
docker compose run --rm -w /app/blog-app composer php artisan event:list
```
