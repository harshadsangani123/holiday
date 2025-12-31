<template>
  <div class="filters">
    <h3>Filters</h3>
    
    <div class="filters__group">
      <label>Price Range</label>
      <div class="filters__price-range">
        <input 
          v-model.number="localFilters.min_price" 
          type="number" 
          placeholder="Min"
          class="form__input"
        />
        <input 
          v-model.number="localFilters.max_price" 
          type="number" 
          placeholder="Max"
          class="form__input"
        />
      </div>
    </div>

    <div class="form__group">
      <label class="form__label">Location</label>
      <input 
        v-model="localFilters.location" 
        type="text" 
        placeholder="Search location..."
        class="form__input"
      />
    </div>

    <div class="form__group">
      <label class="form__label">Amenities</label>
      <div v-for="amenity in amenities" :key="amenity.id">
        <label>
          <input 
            type="checkbox" 
            :value="amenity.id"
            v-model="localFilters.amenities"
          />
          {{ amenity.name }}
        </label>
      </div>
    </div>

    <button @click="applyFilters" class="btn btn--primary">Apply Filters</button>
    <button @click="clearFilters" class="btn btn--outline">Clear</button>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  amenities: Array,
  filters: Object,
})

const emit = defineEmits(['filter'])

const localFilters = ref({
  min_price: props.filters?.min_price || null,
  max_price: props.filters?.max_price || null,
  location: props.filters?.location || '',
  amenities: props.filters?.amenities || [],
})

const applyFilters = () => {
  emit('filter', localFilters.value)
}

const clearFilters = () => {
  localFilters.value = {
    min_price: null,
    max_price: null,
    location: '',
    amenities: [],
  }
  emit('filter', localFilters.value)
}
</script>

