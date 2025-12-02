<!-- resources/js/Components/AppLogoIcon.vue -->
<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    className: {
        type: String,
        default: ''
    },
    href: {
        type: String,
        default: '/'
    },
    size: {
        type: String,
        default: 'md' // 'sm', 'md', 'lg', 'xl', 'navbar'
    }
});

const sizeClasses = {
    sm: 'h-8',
    md: 'h-12',
    lg: 'h-16',
    xl: 'h-24',
    navbar: 'h-14' // Adjusted for navbar height
};
</script>

<template>
    <Link :href="href" class="inline-block">
        <img
            src="/storage/img/pegi_logo2.png"
            alt="Peer Education Center"
            :class="[sizeClasses[size], 'w-auto', className]"
            v-bind="$attrs"
        />
    </Link>
</template>