<!-- resources/js/Components/AppLogo.vue -->
<script setup>
import AppLogoIcon from '@/components/AppLogoIcon.vue';

defineProps({
    showText: {
        type: Boolean,
        default: true
    },
    size: {
        type: String,
        default: 'default', // 'sm', 'default', 'lg', 'navbar'
        validator: (value) => ['sm', 'default', 'lg', 'navbar'].includes(value)
    }
});

const sizeClasses = {
    sm: {
        container: 'size-6',
        text: 'text-xs'
    },
    default: {
        container: 'size-8',
        text: 'text-sm'
    },
    lg: {
        container: 'size-10',
        text: 'text-base'
    },
    navbar: {
        container: '', // No container size for navbar
        text: 'text-base'
    }
};
</script>

<template>
    <div class="flex items-center">
        <!-- For navbar, use the full size without container constraints -->
        <AppLogoIcon 
            v-if="size === 'navbar'" 
            size="navbar" 
            class="w-full"
        />
        <!-- For other sizes, use the constrained version -->
        <AppLogoIcon 
            v-else 
            :size="size" 
            :class="sizeClasses[size].container"
        />
    </div>
</template>