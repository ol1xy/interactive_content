<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        [v-cloak] {
            display: none;
        }
        body {
            background-color: #f4f6f9;
        }
        .note-card {
            transition: box-shadow 0.15s ease;
        }
        .note-card:hover {
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.06);
        }
        .note-pinned {
            border-left: 4px solid #0d6efd !important;
        }
    </style>
</head>
<body>
@verbatim
<div id="app" v-cloak class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h1 class="h3 mb-0">Notes</h1>
        <div v-if="isLoading" class="spinner-border spinner-border-sm text-primary" role="status">
            <span class="visually-hidden">Загрузка...</span>
        </div>
    </div>

    <div v-if="error" class="alert alert-danger d-flex justify-content-between align-items-center" role="alert">
        <span>{{ error }}</span>
        <button type="button" class="btn-close" @click="error = null" aria-label="Закрыть"></button>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h5 mb-3">{{ editingId ? 'Редактирование заметки' : 'Новая заметка' }}</h2>

                    <form @submit.prevent="saveNote">
                        <div class="mb-3">
                            <label for="noteTitle" class="form-label">Заголовок</label>
                            <input
                                id="noteTitle"
                                type="text"
                                class="form-control"
                                v-model="form.title"
                                :disabled="isLoading"
                                placeholder="Заголовок заметки"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="noteContent" class="form-label">Текст заметки</label>
                            <textarea
                                id="noteContent"
                                class="form-control"
                                rows="4"
                                v-model="form.content"
                                :disabled="isLoading"
                                placeholder="Что у вас на уме?"
                                required
                            ></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="noteCategory" class="form-label">Категория</label>
                            <select
                                id="noteCategory"
                                class="form-select"
                                v-model="form.category"
                                :disabled="isLoading"
                            >
                                <option value="study">Учёба</option>
                                <option value="work">Работа</option>
                                <option value="personal">Личное</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <div class="form-label">Приоритет</div>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input
                                        id="priorityLow"
                                        type="radio"
                                        name="priority"
                                        value="low"
                                        class="form-check-input"
                                        v-model="form.priority"
                                        :disabled="isLoading"
                                    >
                                    <label for="priorityLow" class="form-check-label">Низкий</label>
                                </div>
                                <div class="form-check">
                                    <input
                                        id="priorityMedium"
                                        type="radio"
                                        name="priority"
                                        value="medium"
                                        class="form-check-input"
                                        v-model="form.priority"
                                        :disabled="isLoading"
                                    >
                                    <label for="priorityMedium" class="form-check-label">Средний</label>
                                </div>
                                <div class="form-check">
                                    <input
                                        id="priorityHigh"
                                        type="radio"
                                        name="priority"
                                        value="high"
                                        class="form-check-input"
                                        v-model="form.priority"
                                        :disabled="isLoading"
                                    >
                                    <label for="priorityHigh" class="form-check-label">Высокий</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check mb-1">
                                <input
                                    id="isPinned"
                                    type="checkbox"
                                    class="form-check-input"
                                    v-model="form.is_pinned"
                                    :disabled="isLoading"
                                >
                                <label for="isPinned" class="form-check-label">Закрепить сверху</label>
                            </div>
                            <div class="form-check">
                                <input
                                    id="isCompleted"
                                    type="checkbox"
                                    class="form-check-input"
                                    v-model="form.is_completed"
                                    :disabled="isLoading"
                                >
                                <label for="isCompleted" class="form-check-label">Выполнена</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1" :disabled="isLoading">
                                {{ isLoading ? 'Сохранение...' : (editingId ? 'Обновить' : 'Создать') }}
                            </button>
                            <button
                                v-if="editingId"
                                type="button"
                                class="btn btn-outline-secondary"
                                @click="resetForm"
                                :disabled="isLoading"
                            >
                                Отмена
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="fw-medium">Показано: {{ filteredNotes.length }}</span>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" v-model="filterCategory" style="width: auto;">
                            <option value="all">Все категории</option>
                            <option value="study">Учёба</option>
                            <option value="work">Работа</option>
                            <option value="personal">Личное</option>
                        </select>
                        <select class="form-select form-select-sm" v-model="filterStatus" style="width: auto;">
                            <option value="all">Все статусы</option>
                            <option value="active">Активные</option>
                            <option value="completed">Выполненные</option>
                        </select>
                    </div>
                </div>
            </div>

            <div v-if="!filteredNotes.length && !isLoading" class="card shadow-sm border-0">
                <div class="card-body text-center text-muted py-5">
                    Заметок пока нет.
                </div>
            </div>

            <div class="d-flex flex-column gap-3">
                <div
                    v-for="note in filteredNotes"
                    :key="note.id"
                    class="card shadow-sm border-0 note-card"
                    :class="{ 'note-pinned': note.is_pinned }"
                >
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h3
                                    class="h5 mb-1"
                                    :class="{ 'text-decoration-line-through text-muted': note.is_completed }"
                                >
                                    {{ note.title }}
                                </h3>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge text-bg-light border">{{ categoryLabels[note.category] }}</span>
                                    <span class="badge" :class="priorityClasses[note.priority]">
                                        {{ priorityLabels[note.priority] }}
                                    </span>
                                    <span v-if="note.is_pinned" class="badge text-bg-primary">Закреплена</span>
                                    <span v-if="note.is_completed" class="badge text-bg-success">Выполнена</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    @click="editNote(note)"
                                    :disabled="isLoading"
                                >
                                    Редактировать
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    @click="deleteNote(note.id)"
                                    :disabled="isLoading"
                                >
                                    Удалить
                                </button>
                            </div>
                        </div>

                        <p class="card-text mb-0" style="white-space: pre-line;">{{ note.content }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endverbatim

@php
    $basePath = rtrim(request()->getBaseUrl() ?: (parse_url(config('app.url'), PHP_URL_PATH) ?? ''), '/');
@endphp
<script>
    window.NOTES_API_URL = @json($basePath . '/api/notes');
</script>
<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script src="{{ $basePath }}/js/notes.js"></script>
</body>
</html>
