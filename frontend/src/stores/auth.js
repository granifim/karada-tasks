import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../utils/api'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(null)
  const errors = ref({})

  const isAuthenticated = computed(() => !!token.value)

  const loadAuthState = () => {
    const storedToken = localStorage.getItem('auth_token')
    const storedUser = localStorage.getItem('user')

    if (storedToken && storedUser) {
      token.value = storedToken
      user.value = JSON.parse(storedUser)
    }
  }

 const register = async (name, email, password, passwordConfirmation) => {
  try {
    errors.value = {}
    const response = await api.post('/register', {
      name,
      email,
      password,
      password_confirmation: passwordConfirmation,
    })

    token.value = response.data.token
    user.value = response.data.user

    localStorage.setItem('auth_token', token.value)
    localStorage.setItem('user', JSON.stringify(user.value))

    return true
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
    }
    return false
  }
}

const login = async (email, password) => {
  try {
    errors.value = {}
    const response = await api.post('/login', { email, password })

    token.value = response.data.token
    user.value = response.data.user

    localStorage.setItem('auth_token', token.value)
    localStorage.setItem('user', JSON.stringify(user.value))

    return true
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
    }
    return false
  }
}


  const logout = async () => {
    try {
      await api.post('/logout')
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      token.value = null
      user.value = null
      errors.value = {}
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
    }
  }

  return {
    user,
    token,
    errors,
    isAuthenticated,
    loadAuthState,
    register,
    login,
    logout,
  }
})
