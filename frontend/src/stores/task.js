import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../utils/api'

export const useTaskStore = defineStore('task', () => {
  const tasks = ref([])
  const errors = ref({})
  const isLoading = ref(false)

  const taskCount = computed(() => tasks.value.length)

  const loadTasks = async () => {
    try {
      isLoading.value = true
      errors.value = {}
      const response = await api.get('/tasks')
      tasks.value = response.data.data
      return true
    } catch (error) {
      console.error('Load tasks error:', error)
      return false
    } finally {
      isLoading.value = false
    }
  }

  const createTask = async (taskData) => {
    try {
      errors.value = {}
      const response = await api.post('/tasks', taskData)
      tasks.value.unshift(response.data.data)
      return true
    } catch (error) {
      if (error.response?.status === 422) {
        errors.value = error.response.data.errors || {}
      }
      return false
    }
  }

  const updateTask = async (taskId, taskData) => {
    try {
      errors.value = {}
      const response = await api.put(`/tasks/${taskId}`, taskData)
      const index = tasks.value.findIndex(t => t.id === taskId)
      if (index > -1) {
        tasks.value[index] = response.data.data
      }
      return true
    } catch (error) {
      if (error.response?.status === 422) {
        errors.value = error.response.data.errors || {}
      }
      return false
    }
  }

  const deleteTask = async (taskId) => {
    try {
      errors.value = {}
      await api.delete(`/tasks/${taskId}`)
      tasks.value = tasks.value.filter(t => t.id !== taskId)
      return true
    } catch (error) {
      console.error('Delete task error:', error)
      return false
    }
  }

  return {
    tasks,
    errors,
    isLoading,
    taskCount,
    loadTasks,
    createTask,
    updateTask,
    deleteTask,
  }
})
