<!-- resources/js/Layouts/WebLayout.vue -->
<script setup>
import Navbar from '@/components/shared/NavBar.vue';
import Footer from '@/components/shared/Footer.vue'; // Add this import
</script>

<template>
    <div class="min-h-screen bg-white flex flex-col">
        <Navbar />
        <main class="flex-grow">
            <slot />
        </main>
        <Footer />
    </div>
</template>