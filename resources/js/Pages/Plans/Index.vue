<template>
  <Layout>
    <div class="plans-page">
    <div class="container">
      <h1>All Plans</h1>
      
      <PlanFilters :amenities="amenities" :filters="filters" @filter="handleFilter" />

      <div class="grid grid--3-col">
        <PlanCard 
          v-for="plan in plans.data" 
          :key="plan.id" 
          :plan="plan" 
        />
      </div>

      <div v-if="plans.links" class="pagination">
        <template v-for="link in plans.links" :key="link.label">
          <Link 
            :href="link.url" 
            :class="{ 'active': link.active }"
            v-html="link.label"
            v-if="link.url"
          />
          <span v-else v-html="link.label"></span>
        </template>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import Layout from '@/Components/Layout.vue'
import PlanCard from '@/Components/PlanCard.vue'
import PlanFilters from '@/Components/PlanFilters.vue'

defineProps({
  plans: Object,
  amenities: Array,
  filters: Object,
})

const handleFilter = (filters) => {
  router.get('/plans', filters, {
    preserveState: true,
    replace: true,
  })
}
</script>

