<script setup lang="ts">
import Carousel from '@/components/web/landing/Carousel.vue';
import Support from '@/components/web/landing/Support.vue';
import WorkshopCountdown from '@/components/web/landing/WorkshopCountdown.vue';
import YouthFuture from '@/components/web/landing/YouthFuture.vue';
import UpcomingEventsPlaceholder from '@/components/web/landing/UpcomingEventsPlaceholder.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head } from '@inertiajs/vue3';
import type { WelcomePageProps } from '@/types';
import { computed } from 'vue';
import Stories from '@/components/web/landing/Stories.vue';
import Locations from '@/components/web/landing/Locations.vue';

const props = defineProps<WelcomePageProps>();

// Check if workshop details exist and date is valid
const hasUpcomingWorkshop = computed(() => {
  return props.workShopDetails &&
    props.workShopDetails.date &&
    new Date(props.workShopDetails.date) > new Date();
});
</script>

<template>

  <Head>
    <title>Welcome to Pegisus</title>
  </Head>

  <WebLayout>
    <!--First Section-->
    <Carousel :images="props.images" :action-words="props.actionWords" />
    <!--Second Section - Youth Future -->
    <YouthFuture :background-image="props.youthFuture?.backgroundImage" :impact-approach-image="props.youthFuture?.impactApproachImage" :stats="props.youthFuture?.stats" />
    <!--Second Section-->
    <Support :cards="props.supportCards" :background-image="props.backgroundImage" />

    <!--Third Section - Only show if workshop exists and is upcoming -->
    <WorkshopCountdown v-if="hasUpcomingWorkshop" :details="props.workShopDetails!" />

    <!-- Alternative content when no workshop -->
    <UpcomingEventsPlaceholder v-else />

    <Stories v-bind="props.stories" />

    <!-- <Locations v-bind="props.locations" /> -->
  </WebLayout>
</template>