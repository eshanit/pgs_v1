<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { 
  differenceInDays, 
  differenceInHours, 
  differenceInMinutes, 
  differenceInSeconds 
} from 'date-fns';
import {
  MapPinIcon,
  TicketIcon,
  GlobeAltIcon,
  AcademicCapIcon,
  BookOpenIcon
} from '@heroicons/vue/24/outline';
import type { WorkshopCountdownProps } from '@/types';

const props  = defineProps<
  {
    details: WorkshopCountdownProps
  }
>()

const targetDate = new Date(props.details.date) // Assuming details.date is a valid date string

const days = ref(0);
const hours = ref(0);
const minutes = ref(0);
const seconds = ref(0);

const updateCountdown = () => {
  const now = new Date();
  days.value = Math.max(0, differenceInDays(targetDate, now));
  hours.value = Math.max(0, differenceInHours(targetDate, now) % 24);
  minutes.value = Math.max(0, differenceInMinutes(targetDate, now) % 60);
  seconds.value = Math.max(0, differenceInSeconds(targetDate, now) % 60);
};

onMounted(() => {
  updateCountdown();
  const timer = setInterval(updateCountdown, 1000);
  onUnmounted(() => clearInterval(timer));
});
</script>

<template>
  <div class="py-20 px-10 bg-gradient-to-br from-cyan-50 to-purple-50">
    <div class="max-w-6xl mx-auto px-6 py-12 grid lg:grid-cols-2 gap-12 items-center">
      <!-- Workshop info -->
      <div class="space-y-6 relative z-10">
        <!-- Floating stickers -->
        <div class="absolute -top-10 -left-8 z-0">
          <div class="relative w-32 h-32">
            <div class="absolute w-full h-full bg-[var(--youth-pink)] rounded-full opacity-20 animate-ping"></div>
            <div class="absolute w-full h-full bg-green-500 opacity-10 rounded-full"></div>
            <span class="absolute inset-0 flex items-center justify-center text-white font-bold rotate-[-15deg]">HOT!</span>
          </div>
        </div>
        
        <span class="inline-block px-4 py-2 bg-orange-100 text-orange-600 rounded-full text-sm font-bold mb-4 z-10 relative">
          {{ props.details.date }}
        </span>

        <h1 class="text-5xl font-bold mb-6">
          <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-600 to-purple-600">
            {{ props.details.title }}
          </span>
        </h1>
        
        <div class="flex items-center text-lg text-gray-600">
          <MapPinIcon class="w-6 h-6 mr-2 text-[var(--youth-purple)]" />
          <span class="font-bold text-[var(--youth-purple)]">Masvingo, Zimbabwe</span>
        </div>
        
        <p class="text-xl text-gray-700 leading-relaxed">
          Join <span class="font-bold text-[var(--youth-cyan)]">300+ youth advocates</span> for our most interactive workshop yet! 
          Featuring live music, VR experiences, and hands-on activities.
        </p>
        
        <!-- Countdown with animated numbers -->
        <div class="py-6">
          <h3 class="text-lg font-semibold text-gray-500 uppercase tracking-wider mb-4">Starts in:</h3>
          <div class="grid grid-cols-4 gap-4">
            <div 
              v-for="(value, unit) in { days, hours, minutes, seconds }" 
              :key="unit"
              class="text-center bg-white/80 backdrop-blur-sm p-4 rounded-2xl shadow-lg border border-white"
            >
              <div class="text-4xl font-extrabold bg-gradient-to-br from-orange-500 to-purple-600 bg-clip-text text-transparent">
                {{ value }}
              </div>
              <div class="text-sm font-bold text-gray-600 uppercase mt-1 tracking-wider">{{ unit }}</div>
            </div>
          </div>
        </div>
        
        <button 
          class="mt-4 group animate-pulse hover:animate-none px-8 py-4 text-white font-bold rounded-lg transition-all duration-300 flex items-center justify-center relative overflow-hidden"
          :style="{ background: 'linear-gradient(90deg, var(--youth-pink), var(--youth-purple))' }"
        >
          <span class="font-bold relative z-10">Book Your Seat Now</span>
          <TicketIcon class="ml-2 w-6 h-6 group-hover:rotate-[30deg] transition-transform relative z-10" />
          <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-500 group-hover:from-pink-500 group-hover:to-purple-600 transition-all duration-500"></div>
        </button>
      </div>
      
      <!-- Speaker section -->
      <div class="relative">
        <!-- Animated border effect -->
        <div class="absolute -inset-4 rounded-3xl bg-gradient-to-r from-[var(--youth-cyan)] to-[var(--youth-green)] animate-rotate"></div>
        
        <div class="relative bg-white rounded-2xl overflow-hidden shadow-2xl">
          <img
            :src="props.details.mc_image"
            class="w-full h-[500px] object-cover"
            alt="Speaker"
          />

          <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black to-transparent">
            <h3 class="text-2xl font-bold text-white">{{ props.details.mc_name }}</h3>
            <p class="text-cyan-300 font-medium">{{ props.details.mc_title }}, {{ props.details.mc_company }}</p>
            
            <!-- Social icons -->
            <div class="flex space-x-3 mt-3">
              <div class="w-10 h-10 rounded-full bg-[var(--youth-pink)] flex items-center justify-center">
                <GlobeAltIcon class="w-5 h-5 text-white" />
              </div>
              <div class="w-10 h-10 rounded-full bg-[var(--youth-cyan)] flex items-center justify-center">
                <AcademicCapIcon class="w-5 h-5 text-white" />
              </div>
              <div class="w-10 h-10 rounded-full bg-[var(--youth-purple)] flex items-center justify-center">
                <BookOpenIcon class="w-5 h-5 text-white" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Rotating gradient animation */
@keyframes rotate {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.animate-rotate {
  animation: rotate 8s linear infinite;
  z-index: 0;
}

/* Hover effect for buttons */
button.group:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(138, 43, 226, 0.4);
  transition: all 0.3s ease;
}
</style>