<template>
  <div class="image-gallery">
    <div v-if="images && images.length" class="image-gallery__main">
      <img 
        :src="`/storage/${images[currentIndex].image_path}`" 
        :alt="`Image ${currentIndex + 1}`"
        class="image-gallery__image"
      />
      <button 
        v-if="images.length > 1"
        @click="prevImage" 
        class="image-gallery__nav image-gallery__nav--prev"
      >
        ‹
      </button>
      <button 
        v-if="images.length > 1"
        @click="nextImage" 
        class="image-gallery__nav image-gallery__nav--next"
      >
        ›
      </button>
    </div>
    <div v-if="images && images.length > 1" class="image-gallery__thumbnails">
      <img
        v-for="(image, index) in images"
        :key="image.id"
        :src="`/storage/${image.image_path}`"
        :alt="`Thumbnail ${index + 1}`"
        @click="currentIndex = index"
        :class="{ 'active': currentIndex === index }"
        class="image-gallery__thumbnail"
      />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
  images: Array,
})

const currentIndex = ref(0)

const nextImage = () => {
  if (currentIndex.value < props.images.length - 1) {
    currentIndex.value++
  } else {
    currentIndex.value = 0
  }
}

const prevImage = () => {
  if (currentIndex.value > 0) {
    currentIndex.value--
  } else {
    currentIndex.value = props.images.length - 1
  }
}
</script>

