<template>
  <form @submit.prevent="submit" class="form">
    <div class="form__group">
      <label class="form__label">Full Name</label>
      <input 
        v-model="form.full_name" 
        type="text" 
        class="form__input"
        required
      />
      <div v-if="form.errors.full_name" class="form__error">{{ form.errors.full_name }}</div>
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
      <label class="form__label">Booking Date</label>
      <input 
        v-model="form.booking_date" 
        type="date" 
        class="form__input"
        required
      />
      <div v-if="errors.booking_date" class="form__error">{{ errors.booking_date }}</div>
    </div>

    <div class="form__group">
      <label class="form__label">Number of People (Max: {{ plan.max_people }})</label>
      <input 
        v-model.number="form.number_of_people" 
        type="number" 
        class="form__input"
        :max="plan.max_people"
        min="1"
        required
      />
      <div v-if="errors.number_of_people" class="form__error">{{ errors.number_of_people }}</div>
    </div>

    <div class="form__group">
      <label class="form__label">Message (Optional)</label>
      <textarea 
        v-model="form.message" 
        class="form__textarea"
        rows="5"
      ></textarea>
      <div v-if="errors.message" class="form__error">{{ errors.message }}</div>
    </div>

    <button type="submit" class="btn btn--primary" :disabled="form.processing">
      Submit Booking
    </button>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  plan: Object,
})

const form = useForm({
  plan_id: props.plan.id,
  full_name: '',
  email: '',
  phone: '',
  booking_date: '',
  number_of_people: 1,
  message: '',
})

const submit = () => {
  form.post('/bookings')
}
</script>

