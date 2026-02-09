<template>
  <div class="tasks-container">
    <div class="tasks-header">
      <h1>KARADA Tasks</h1>
      <div class="header-actions">
        <span class="user-info">{{ user?.name }}</span>
        <button @click="handleLogout" class="btn btn-logout">Выход</button>
      </div>
    </div>

    <div class="tasks-content">
      <div class="tasks-sidebar">
        <button @click="showCreateForm = true" class="btn btn-primary btn-large">
          + Новая задача
        </button>

        <div class="stats">
          <div class="stat-item">
            <span class="stat-value">{{ taskCount }}</span>
            <span class="stat-label">Всего задач</span>
          </div>
        </div>
      </div>

      <div class="tasks-main">
        <div v-if="isLoading" class="loading">Загрузка задач...</div>

        <div v-else-if="tasks.length === 0" class="empty-state">
          <p>У вас нет задач. Создайте первую!</p>
        </div>

        <div v-else class="tasks-list">
          <div
            v-for="task in tasks"
            :key="task.id"
            :class="['task-card', 'status-' + task.status]"
          >
            <div class="task-header">
              <h3>{{ task.title }}</h3>
              <span class="task-label">{{ task.karada_test_label }}</span>
            </div>

            <div class="task-body">
              <p v-if="task.description" class="task-description">
                {{ task.description }}
              </p>

              <div class="task-meta">
                <span class="meta-item">
                  <strong>Статус:</strong>
                  <span class="status-badge" :class="'status-' + task.status">
                    {{ getStatusLabel(task.status) }}
                  </span>
                </span>
                <span class="meta-item">
                  <strong>Приоритет:</strong>
                  <span class="priority-badge" :class="'priority-' + task.priority">
                    {{ task.priority }}/5
                  </span>
                </span>
                <span class="meta-item">
                  <strong>Важность:</strong>
                  <span>{{ task.importance_score }}</span>
                </span>
              </div>

              <div class="task-meta">
                <span class="meta-item">
                  <strong>Проект:</strong>
                  <span>{{ task.karada_project }}</span>
                </span>
                <span v-if="task.due_date" class="meta-item">
                  <strong>Дедлайн:</strong>
                  <span>{{ formatDate(task.due_date) }}</span>
                </span>
              </div>
            </div>

            <div class="task-footer">
              <button
                @click="editTask(task)"
                class="btn btn-small btn-edit"
              >
                Редактировать
              </button>
              <button
                @click="confirmDelete(task.id)"
                class="btn btn-small btn-delete"
              >
                Удалить
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Task Modal -->
    <div v-if="showCreateForm || editingTask" class="modal-overlay" @click="closeForm">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <h2>{{ editingTask ? 'Редактировать задачу' : 'Новая задача' }}</h2>
          <button @click="closeForm" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSaveTask">
          <div class="form-group">
            <label for="title">Название *</label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              placeholder="Минимум 5, максимум 120 символов"
              required
            />
            <span v-if="taskErrors.title" class="error">{{ taskErrors.title[0] }}</span>
          </div>

          <div class="form-group">
            <label for="description">Описание</label>
            <textarea
              id="description"
              v-model="form.description"
              placeholder="Детали задачи"
              rows="4"
            ></textarea>
            <span v-if="taskErrors.description" class="error">{{ taskErrors.description[0] }}</span>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="status">Статус *</label>
              <select v-model="form.status" id="status" required>
                <option value="new">Новая</option>
                <option value="in_progress">В процессе</option>
                <option value="done">Завершена</option>
                <option value="archived">Архивирована</option>
              </select>
              <span v-if="taskErrors.status" class="error">{{ taskErrors.status[0] }}</span>
            </div>

            <div class="form-group">
              <label for="priority">Приоритет (1-5) *</label>
              <input
                id="priority"
                v-model.number="form.priority"
                type="number"
                min="1"
                max="5"
                required
              />
              <span v-if="taskErrors.priority" class="error">{{ taskErrors.priority[0] }}</span>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="karada_project">Проект *</label>
              <select v-model="form.karada_project" id="karada_project" required>
                <option value="karada_u">karada_u</option>
                <option value="prohuntr">prohuntr</option>
                <option value="other">other</option>
              </select>
              <span v-if="taskErrors.karada_project" class="error">{{ taskErrors.karada_project[0] }}</span>
            </div>

            <div class="form-group">
              <label for="due_date">Дедлайн</label>
              <input
                id="due_date"
                v-model="form.due_date"
                type="date"
              />
              <span v-if="taskErrors.due_date" class="error">{{ taskErrors.due_date[0] }}</span>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">
              {{ editingTask ? 'Обновить' : 'Создать' }}
            </button>
            <button type="button" @click="closeForm" class="btn btn-secondary">
              Отмена
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="deleteTaskId" class="modal-overlay" @click="deleteTaskId = null">
      <div class="modal-content modal-small" @click.stop>
        <div class="modal-header">
          <h2>Удалить задачу?</h2>
        </div>
        <p>Это действие не можно отменить.</p>
        <div class="form-actions">
          <button @click="handleDeleteTask" class="btn btn-delete">
            Удалить
          </button>
          <button @click="deleteTaskId = null" class="btn btn-secondary">
            Отмена
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useTaskStore } from '../stores/task'

const router = useRouter()
const auth = useAuthStore()
const taskStore = useTaskStore()

const showCreateForm = ref(false)
const editingTask = ref(null)
const deleteTaskId = ref(null)
const taskErrors = ref({})

const form = ref({
  title: '',
  description: '',
  status: 'new',
  priority: 3,
  due_date: '',
  karada_project: 'karada_u',
})

const user = computed(() => auth.user)
const tasks = computed(() => taskStore.tasks)
const taskCount = computed(() => taskStore.taskCount)
const isLoading = computed(() => taskStore.isLoading)

const statusMap = {
  new: 'Новая',
  in_progress: 'В процессе',
  done: 'Завершена',
  archived: 'Архивирована',
}

const getStatusLabel = (status) => statusMap[status] || status

const formatDate = (date) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('ru-RU')
}

const resetForm = () => {
  form.value = {
    title: '',
    description: '',
    status: 'new',
    priority: 3,
    due_date: '',
    karada_project: 'karada_u',
  }
  taskErrors.value = {}
}

const closeForm = () => {
  showCreateForm.value = false
  editingTask.value = null
  resetForm()
}

const editTask = (task) => {
  editingTask.value = task
  showCreateForm.value = false
  form.value = {
    title: task.title,
    description: task.description,
    status: task.status,
    priority: task.priority,
    due_date: task.due_date,
    karada_project: task.karada_project,
  }
}

const handleSaveTask = async () => {
  let success
  
  if (editingTask.value) {
    success = await taskStore.updateTask(editingTask.value.id, form.value)
  } else {
    success = await taskStore.createTask(form.value)
  }

  if (success) {
    closeForm()
  } else {
    taskErrors.value = taskStore.errors
  }
}

const confirmDelete = (id) => {
  deleteTaskId.value = id
}

const handleDeleteTask = async () => {
  if (deleteTaskId.value) {
    await taskStore.deleteTask(deleteTaskId.value)
    deleteTaskId.value = null
  }
}

const handleLogout = async () => {
  await auth.logout()
  router.push('/login')
}

onMounted(() => {
  taskStore.loadTasks()
})
</script>

<style scoped>
.tasks-container {
  min-height: 100vh;
  background-color: #f5f5f5;
}

.tasks-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 20px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.tasks-header h1 {
  margin: 0;
  font-size: 28px;
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 15px;
}

.user-info {
  font-size: 14px;
}

.btn-logout {
  background-color: rgba(255, 255, 255, 0.2);
  color: white;
  padding: 8px 16px;
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.btn-logout:hover {
  background-color: rgba(255, 255, 255, 0.3);
}

.tasks-content {
  display: flex;
  padding: 30px;
  gap: 30px;
}

.tasks-sidebar {
  width: 250px;
  flex-shrink: 0;
}

.btn-large {
  width: 100%;
  padding: 15px;
  margin-bottom: 20px;
}

.stats {
  background: white;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.stat-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.stat-value {
  font-size: 32px;
  font-weight: bold;
  color: #667eea;
}

.stat-label {
  font-size: 14px;
  color: #999;
}

.tasks-main {
  flex: 1;
}

.loading {
  text-align: center;
  padding: 40px;
  color: #999;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #999;
  background: white;
  border-radius: 8px;
}

.tasks-list {
  display: grid;
  gap: 20px;
}

.task-card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  overflow: hidden;
  transition: all 0.3s ease;
  border-left: 4px solid #ddd;
}

.task-card:hover {
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.task-card.status-done {
  border-left-color: #27ae60;
}

.task-card.status-in_progress {
  border-left-color: #f39c12;
}

.task-card.status-new {
  border-left-color: #667eea;
}

.task-card.status-archived {
  border-left-color: #95a5a6;
  opacity: 0.7;
}

.task-header {
  padding: 15px 20px;
  border-bottom: 1px solid #f0f0f0;
  display: flex;
  justify-content: space-between;
  align-items: start;
}

.task-header h3 {
  margin: 0;
  color: #333;
  font-size: 18px;
  flex: 1;
}

.task-label {
  background-color: #f0f0f0;
  color: #666;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  white-space: nowrap;
  margin-left: 10px;
}

.task-body {
  padding: 15px 20px;
}

.task-description {
  color: #666;
  margin: 0 0 15px 0;
  line-height: 1.5;
}

.task-meta {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 10px;
}

.meta-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  color: #666;
}

.status-badge {
  padding: 4px 12px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 600;
}

.status-badge.status-new {
  background-color: #e3f2fd;
  color: #1976d2;
}

.status-badge.status-in_progress {
  background-color: #fff3e0;
  color: #f57c00;
}

.status-badge.status-done {
  background-color: #e8f5e9;
  color: #388e3c;
}

.status-badge.status-archived {
  background-color: #f5f5f5;
  color: #757575;
}

.priority-badge {
  padding: 4px 12px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 600;
  background-color: #f5f5f5;
  color: #333;
}

.priority-badge.priority-1 {
  background-color: #e8f5e9;
  color: #388e3c;
}

.priority-badge.priority-2 {
  background-color: #e3f2fd;
  color: #1976d2;
}

.priority-badge.priority-3 {
  background-color: #fff3e0;
  color: #f57c00;
}

.priority-badge.priority-4,
.priority-badge.priority-5 {
  background-color: #ffebee;
  color: #c62828;
}

.task-footer {
  padding: 12px 20px;
  border-top: 1px solid #f0f0f0;
  display: flex;
  gap: 10px;
}

.btn {
  padding: 10px 16px;
  border: none;
  border-radius: 4px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
  background-color: #f5f5f5;
  color: #333;
  border: 1px solid #ddd;
}

.btn-secondary:hover {
  background-color: #e0e0e0;
}

.btn-small {
  padding: 6px 12px;
  font-size: 12px;
}

.btn-edit {
  background-color: #e3f2fd;
  color: #1976d2;
  flex: 1;
}

.btn-edit:hover {
  background-color: #bbdefb;
}

.btn-delete {
  background-color: #ffebee;
  color: #c62828;
  flex: 1;
}

.btn-delete:hover {
  background-color: #ffcdd2;
}

/* Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 8px;
  width: 100%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.modal-small {
  max-width: 400px;
}

.modal-header {
  padding: 20px;
  border-bottom: 1px solid #f0f0f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-header h2 {
  margin: 0;
  color: #333;
}

.close-btn {
  background: none;
  border: none;
  font-size: 28px;
  color: #999;
  cursor: pointer;
  padding: 0;
}

.close-btn:hover {
  color: #333;
}

form {
  padding: 20px;
}

.form-group {
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 8px;
  color: #555;
  font-weight: 500;
}

input,
select,
textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  box-sizing: border-box;
  font-family: inherit;
}

input:focus,
select:focus,
textarea:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.error {
  display: block;
  color: #e74c3c;
  font-size: 12px;
  margin-top: 5px;
}

.form-actions {
  display: flex;
  gap: 10px;
  margin-top: 25px;
}

.form-actions .btn {
  flex: 1;
}

@media (max-width: 768px) {
  .tasks-content {
    flex-direction: column;
    padding: 15px;
  }

  .tasks-sidebar {
    width: 100%;
  }

  .form-row {
    grid-template-columns: 1fr;
  }

  .tasks-header {
    flex-direction: column;
    gap: 15px;
  }

  .modal-content {
    margin: 20px;
    max-width: none;
  }
}
</style>
