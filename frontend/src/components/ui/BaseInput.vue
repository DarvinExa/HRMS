<script setup>
import { computed } from 'vue'

const props = defineProps({
  modelValue: { type: [String, Number], default: '' },
  label: { type: String, default: '' },
  type: { type: String, default: 'text' },
  placeholder: { type: String, default: '' },
  error: { type: String, default: '' },
  required: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
})
defineEmits(['update:modelValue'])

// Tipe input yang punya pemilih kalender/jam bawaan browser.
const pickerTypes = ['date', 'month', 'week', 'time', 'datetime-local']
const isPickerType = computed(() => pickerTypes.includes(props.type))

// Buka kalender saat seluruh field diklik (bukan hanya ikon kecilnya).
function openPicker(e) {
  if (isPickerType.value && typeof e.target.showPicker === 'function') {
    try {
      e.target.showPicker()
    } catch (err) {
      /* sebagian tipe input tidak mendukung showPicker */
    }
  }
}
</script>

<template>
  <div class="form-control w-full">
    <label v-if="label" class="label">
      <span class="label-text font-medium">{{ label }}<span v-if="required" class="text-error">&nbsp;*</span></span>
    </label>
    <input
      :type="type"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      class="input input-bordered w-full"
      :class="{ 'input-error': error, 'cursor-pointer': isPickerType }"
      @input="$emit('update:modelValue', $event.target.value)"
      @click="openPicker"
    />
    <label v-if="error" class="label">
      <span class="label-text-alt text-error">{{ error }}</span>
    </label>
  </div>
</template>
