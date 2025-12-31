<template>
  <div>
    <header class="header">
      <div class="header__container">
        <Link href="/" class="header__logo">Holiday Plans</Link>
        <nav class="header__nav">
          <Link href="/">Home</Link>
          <Link href="/plans">Plans</Link>
          <Link href="/inquiries/create">Contact</Link>
        </nav>
      </div>
    </header>

    <main>
      <slot />
    </main>

    <footer class="footer">
      <div class="footer__container">
        <p>&copy; {{ new Date().getFullYear() }} Holiday Plans. All rights reserved.</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>

