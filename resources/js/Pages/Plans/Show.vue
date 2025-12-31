<template>
  <Layout>
    <div class="plan-detail">
    <div class="container">
      <Head :title="plan.title" />

      <ImageGallery :images="plan.images" />

      <div class="plan-detail__content">
        <div class="plan-detail__info">
          <h1>{{ plan.title }}</h1>
          <p class="plan-detail__location">{{ plan.location }}</p>
          <p class="plan-detail__description">{{ plan.description }}</p>

          <div class="plan-detail__meta">
            <div>
              <strong>Duration:</strong> {{ plan.duration }}
            </div>
            <div>
              <strong>Max People:</strong> {{ plan.max_people }}
            </div>
            <div>
              <strong>Price:</strong> ${{ plan.price }}
            </div>
          </div>

          <div v-if="plan.amenities && plan.amenities.length" class="plan-detail__amenities">
            <h3>Amenities</h3>
            <ul>
              <li v-for="amenity in plan.amenities" :key="amenity.id">
                {{ amenity.name }}
              </li>
            </ul>
          </div>
        </div>

        <div class="plan-detail__actions">
          <Link :href="`/plans/${plan.id}/bookings/create`" class="btn btn--primary">
            Book Now
          </Link>
          <Link href="/inquiries/create" :data="{ plan_id: plan.id }" class="btn btn--outline">
            Send Inquiry
          </Link>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import Layout from '@/Components/Layout.vue'
import ImageGallery from '@/Components/ImageGallery.vue'

defineProps({
  plan: Object,
})
</script>

