<template>
  <Layout>
    <div class="hero">
      <div class="container">
        <h1 class="hero__title">Discover Amazing Plans</h1>
        <p class="hero__subtitle">Find the perfect plan for your next adventure</p>
        <a href="/plans" class="btn btn--primary">Explore Plans</a>
      </div>
    </div>

    <div class="featured-plans">
      <div class="container">
        <h2>Featured Plans</h2>
        <div class="grid grid--3-col">
          <PlanCard v-for="plan in featuredPlans" :key="plan.id" :plan="plan" />
        </div>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import Layout from '@/Components/Layout.vue'
import PlanCard from '@/Components/PlanCard.vue'

defineProps({
  featuredPlans: Array,
})
</script>

