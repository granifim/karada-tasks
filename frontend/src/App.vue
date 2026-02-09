<template>
  <div class="app-container">
    <router-view />
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'
import { onMounted } from 'vue'

const router = useRouter()
const auth = useAuthStore()

onMounted(() => {
  auth.loadAuthState()
})
</script>

<style scoped>
.app-container {
  min-height: 100vh;
  background-color: #f5f5f5;
}
</style>
