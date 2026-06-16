<script setup>
import VueDatePicker from '@vuepic/vue-datepicker'

defineProps({
  modelValue: { type: String, default: '' },
  label: { type: String, default: '' },
  placeholder: { type: String, default: 'Pilih tanggal' },
  error: { type: String, default: '' },
  required: { type: Boolean, default: false },
})
defineEmits(['update:modelValue'])
</script>

<template>
  <div class="form-control w-full">
    <label v-if="label" class="label">
      <span class="label-text font-medium"><span v-text="label"></span><span v-if="required" class="text-error">&nbsp;*</span></span>
    </label>
    <VueDatePicker
      :model-value="modelValue || null"
      @update:model-value="$emit('update:modelValue', $event || '')"
      model-type="yyyy-MM-dd"
      format="dd MMM yyyy"
      :enable-time-picker="false"
      auto-apply
      :teleport="true"
      :placeholder="placeholder"
      :state="error ? false : undefined"
    />
    <label v-if="error" class="label">
      <span class="label-text-alt text-error" v-text="error"></span>
    </label>
  </div>
</template>

<!-- Style global (tanpa scoped) agar ikut menata popup yang di-teleport ke body -->
<style>
.dp__theme_light {
  --dp-primary-color: hsl(var(--p));
  --dp-primary-text-color: hsl(var(--pc));
  --dp-border-radius: 0.5rem;
  --dp-font-family: inherit;
}
</style>
