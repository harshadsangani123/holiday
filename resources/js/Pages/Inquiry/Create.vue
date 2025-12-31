<template>
  <Layout>
    <div class="inquiry-page">
    <div class="container">
      <Head title="Send Inquiry" />

      <h1>Send Inquiry</h1>
      <p v-if="plan">About: {{ plan.title }}</p>

      <InquiryForm :plan="plan" />
    </div>
  </Layout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import Layout from '@/Components/Layout.vue'
import InquiryForm from '@/Components/InquiryForm.vue'

defineProps({
  plan: Object,
})
</script>

