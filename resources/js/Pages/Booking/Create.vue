<template>
  <Layout>
    <div class="booking-page">
    <div class="container">
      <Head title="Book Plan" />

      <h1>Book: {{ plan.title }}</h1>

      <BookingForm :plan="plan" @submitted="handleSubmitted" />
    </div>
  </Layout>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3'
import Layout from '@/Components/Layout.vue'
import BookingForm from '@/Components/BookingForm.vue'

defineProps({
  plan: Object,
})

const handleSubmitted = () => {
  // Handled by form component
}
</script>

