<script setup>
// Layout terpusat untuk halaman auth (login/register).
</script>

<template>
  <div class="min-h-screen hero bg-base-200">
    <div class="hero-content flex-col w-full max-w-md">
      <div class="flex items-center gap-2 mb-2">
        <div class="w-10 h-10 rounded-xl bg-primary text-primary-content grid place-items-center font-bold text-xl">H</div>
        <span class="text-2xl font-bold">HRMS</span>
      </div>
      <p class="text-sm text-base-content/60 mb-2">Human Resource Management System — Ruang Planktons</p>
      <div class="card w-full bg-base-100 shadow-xl">
        <div class="card-body">
          <slot />
        </div>
      </div>
    </div>
  </div>
</template>
