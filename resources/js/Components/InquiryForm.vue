<template>
  <form @submit.prevent="submit" class="form">
    <div class="form__group">
      <label class="form__label">Name</label>
      <input 
        v-model="form.name" 
        type="text" 
        class="form__input"
        required
      />
      <div v-if="form.errors.name" class="form__error">{{ form.errors.name }}</div>
    </div>

    <div class="form__group">
      <label class="form__label">Email</label>
      <input 
        v-model="form.email" 
        type="email" 
        class="form__input"
        required
      />
      <div v-if="errors.email" class="form__error">{{ errors.email }}</div>
    </div>

    <div class="form__group">
      <label class="form__label">Phone</label>
      <input 
        v-model="form.phone" 
        type="tel" 
        class="form__input"
        required
      />
      <div v-if="errors.phone" class="form__error">{{ errors.phone }}</div>
    </div>

    <div class="form__group">
      <label class="form__label">Message</label>
      <textarea 
        v-model="form.message" 
        class="form__textarea"
        rows="5"
        required
      ></textarea>
      <div v-if="errors.message" class="form__error">{{ errors.message }}</div>
    </div>

    <button type="submit" class="btn btn--primary" :disabled="form.processing">
      Send Inquiry
    </button>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  plan: Object,
})

const form = useForm({
  plan_id: props.plan?.id || null,
  name: '',
  email: '',
  phone: '',
  message: '',
})

const submit = () => {
  form.post('/inquiries')
}
</script>

