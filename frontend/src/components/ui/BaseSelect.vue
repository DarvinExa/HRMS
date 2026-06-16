<script setup>
defineProps({
  modelValue: { type: [String, Number, null], default: '' },
  label: { type: String, default: '' },
  options: { type: Array, default: () => [] },
  placeholder: { type: String, default: 'Pilih...' },
  error: { type: String, default: '' },
  required: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
})
defineEmits(['update:modelValue'])

function normalize(opt) {
  if (opt && typeof opt === 'object') return opt
  return { value: opt, label: String(opt) }
}
</script>

<template>
  <div class="form-control w-full">
    <label v-if="label" class="label">
      <span class="label-text font-medium">{{ label }}<span v-if="required" class="text-error">&nbsp;*</span></span>
    </label>
    <select
      :value="modelValue"
      :disabled="disabled"
      class="select select-bordered w-full"
      :class="{ 'select-error': error }"
      @change="$emit('update:modelValue', $event.target.value)"
    >
      <option value="">{{ placeholder }}</option>
      <option v-for="opt in options.map(normalize)" :key="opt.value" :value="opt.value">
        {{ opt.label }}
      </option>
    </select>
    <label v-if="error" class="label">
      <span class="label-text-alt text-error">{{ error }}</span>
    </label>
  </div>
</template>
