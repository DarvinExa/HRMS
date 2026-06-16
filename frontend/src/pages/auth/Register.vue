<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useToast } from '@/composables/useToast'
import { parseApiError } from '@/services/api'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseButton from '@/components/ui/BaseButton.vue'

const router = useRouter()
const auth = useAuthStore()
const toast = useToast()

const form = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const errors = reactive({ name: '', email: '', password: '' })
const generalError = ref('')

async function submit() {
  generalError.value = ''
  errors.name = ''
  errors.email = ''
  errors.password = ''
  if (form.password !== form.password_confirmation) {
    errors.password = 'Konfirmasi password tidak cocok.'
    return
  }
  try {
    await auth.register({ ...form })
    toast.success('Akun berhasil dibuat.')
    router.push('/')
  } catch (e) {
    const parsed = parseApiError(e)
    errors.name = (parsed.errors.name && parsed.errors.name[0]) || ''
    errors.email = (parsed.errors.email && parsed.errors.email[0]) || ''
    errors.password = (parsed.errors.password && parsed.errors.password[0]) || ''
    if (!errors.name && !errors.email && !errors.password) generalError.value = parsed.message
  }
}
</script>

<template>
  <form class="space-y-4" @submit.prevent="submit">
    <h2 class="text-xl font-bold">Buat akun baru</h2>
    <div v-if="generalError" class="alert alert-error text-sm py-2">
      <span>{{ generalError }}</span>
    </div>
    <BaseInput v-model="form.name" label="Nama lengkap" :error="errors.name" required />
    <BaseInput v-model="form.email" label="Email" type="email" :error="errors.email" required />
    <BaseInput v-model="form.password" label="Password" type="password" placeholder="Min. 8 karakter" :error="errors.password" required />
    <BaseInput v-model="form.password_confirmation" label="Konfirmasi password" type="password" required />
    <BaseButton type="submit" variant="primary" block :loading="auth.loading">Daftar</BaseButton>
    <p class="text-sm text-center text-base-content/60">
      Sudah punya akun?
      <router-link to="/login" class="link link-primary">Masuk</router-link>
    </p>
  </form>
</template>
