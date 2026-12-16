const { createApp, ref, computed, onMounted } = Vue;
const apiBaseUrl = window.NOTES_API_URL || '/api/notes';

const emptyForm = () => ({
    title: '',
    content: '',
    is_pinned: false,
    is_completed: false,
    priority: 'medium',
    category: 'study',
});

createApp({
    setup() {
        const notes = ref([]);
        const isLoading = ref(false);
        const error = ref(null);
        const editingId = ref(null);
        const filterCategory = ref('all');
        const filterStatus = ref('all');
        const form = ref(emptyForm());

        const categoryLabels = {
            study: 'Учёба',
            work: 'Работа',
            personal: 'Личное',
        };

        const priorityLabels = {
            low: 'Низкий',
            medium: 'Средний',
            high: 'Высокий',
        };

        const priorityClasses = {
            low: 'text-bg-secondary',
            medium: 'text-bg-warning',
            high: 'text-bg-danger',
        };

        const filteredNotes = computed(() => {
            return notes.value.filter((note) => {
                if (filterCategory.value !== 'all' && note.category !== filterCategory.value) {
                    return false;
                }
                if (filterStatus.value === 'active' && note.is_completed) {
                    return false;
                }
                if (filterStatus.value === 'completed' && !note.is_completed) {
                    return false;
                }
                return true;
            });
        });

        function resetForm() {
            editingId.value = null;
            form.value = emptyForm();
        }

        function editNote(note) {
            editingId.value = note.id;
            form.value = {
                title: note.title,
                content: note.content,
                is_pinned: note.is_pinned,
                is_completed: note.is_completed,
                priority: note.priority,
                category: note.category,
            };
        }

        async function loadNotes() {
            isLoading.value = true;
            error.value = null;

            try {
                const response = await fetch(apiBaseUrl, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!response.ok) {
                    throw new Error('Не удалось загрузить заметки');
                }
                notes.value = await response.json();
            } catch (err) {
                error.value = err.message || 'Ошибка соединения с сервером';
            } finally {
                isLoading.value = false;
            }
        }

        async function saveNote() {
            isLoading.value = true;
            error.value = null;

            const isEditing = editingId.value !== null;
            const url = isEditing ? `${apiBaseUrl}/${editingId.value}` : apiBaseUrl;
            const method = isEditing ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(form.value),
                });

                const data = await response.json().catch(() => ({}));
                if (!response.ok) {
                    throw new Error(data.message || 'Ошибка сохранения заметки');
                }

                if (isEditing) {
                    const index = notes.value.findIndex((item) => item.id === editingId.value);
                    if (index !== -1) {
                        notes.value[index] = data;
                    }
                } else {
                    notes.value.unshift(data);
                }

                resetForm();
            } catch (err) {
                error.value = err.message || 'Нет связи с сервером, изменения не сохранены';
            } finally {
                isLoading.value = false;
            }
        }

        async function deleteNote(id) {
            isLoading.value = true;
            error.value = null;

            try {
                const response = await fetch(`${apiBaseUrl}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Не удалось удалить заметку');
                }

                notes.value = notes.value.filter((item) => item.id !== id);
                if (editingId.value === id) {
                    resetForm();
                }
            } catch (err) {
                error.value = err.message || 'Ошибка удаления заметки';
            } finally {
                isLoading.value = false;
            }
        }

        onMounted(loadNotes);

        return {
            notes,
            isLoading,
            error,
            editingId,
            filterCategory,
            filterStatus,
            form,
            categoryLabels,
            priorityLabels,
            priorityClasses,
            filteredNotes,
            resetForm,
            editNote,
            saveNote,
            deleteNote,
        };
    },
}).mount('#app');
