<template>
  <Link :href="`/plans/${plan.slug}`" class="card">
    <img 
      v-if="plan.images && plan.images.length" 
      :src="`/storage/${plan.images[0].image_path}`" 
      :alt="plan.title"
      class="card__image"
    />
    <div class="card__body">
      <h3 class="card__title">{{ plan.title }}</h3>
      <p class="card__meta">{{ plan.location }}</p>
      <p class="card__price">${{ plan.price }}</p>
    </div>
  </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  plan: Object,
})
</script>

