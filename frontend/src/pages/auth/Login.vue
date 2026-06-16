<script setup>
import { ref, reactive } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useToast } from '@/composables/useToast'
import { parseApiError } from '@/services/api'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'

const router = useRouter()
const route = useRoute()
const auth = useAuthStore()
const toast = useToast()

const form = reactive({ email: '', password: '' })
const errors = reactive({ email: '', password: '' })
const generalError = ref('')

async function submit() {
  generalError.value = ''
  errors.email = ''
  errors.password = ''
  try {
    await auth.login({ email: form.email, password: form.password })
    toast.success('Berhasil masuk. Selamat datang!')
    const redirect = route.query.redirect || '/'
    router.push(redirect)
  } catch (e) {
    const parsed = parseApiError(e)
    // login gagal backend mengembalikan 422 dengan error di field email
    if (parsed.errors) {
      errors.email = (parsed.errors.email && parsed.errors.email[0]) || ''
      errors.password = (parsed.errors.password && parsed.errors.password[0]) || ''
    }
    if (!errors.email && !errors.password) generalError.value = parsed.message
  }
}
</script>

<template>
  <form class="space-y-4" @submit.prevent="submit">
    <h2 class="text-xl font-bold">Masuk ke akun</h2>
    <div v-if="generalError" class="alert alert-error text-sm py-2">
      <span>{{ generalError }}</span>
    </div>
    <BaseInput v-model="form.email" label="Email" type="email" placeholder="nama@perusahaan.com" :error="errors.email" required />
    <BaseInput v-model="form.password" label="Password" type="password" placeholder="••••••••" :error="errors.password" required />
    <BaseButton type="submit" variant="primary" block :loading="auth.loading">Masuk</BaseButton>
    <p class="text-sm text-center text-base-content/60">
      Belum punya akun?
      <router-link to="/register" class="link link-primary">Daftar</router-link>
    </p>
  </form>
</template>
