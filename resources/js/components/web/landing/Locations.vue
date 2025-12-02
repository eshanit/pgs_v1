<script setup lang="ts">
import { ref } from 'vue';

// Define props for locations data
const props = defineProps<{
  locations?: Array<{
    name: string;
    active: boolean;
  }>;
  backgroundImage?: string;
  mapImage?: string;
}>();

// Default locations data
const locations = ref(props.locations || [
  { name: 'South Africa', active: true },
  { name: 'Zambia', active: false },
  { name: 'Zimbabwe', active: false }
]);

const showAll = ref(false);

// Function to toggle location active state
const toggleLocation = (location: any) => {
  locations.value.forEach(loc => {
    loc.active = loc.name === location.name;
  });
};
</script>

<template>
  <div class="w-full" :style="`background-image: url('${props.backgroundImage || '/img/6006701.jpg'}'); background-size: cover;`">
    <div class="w-full px-8 xl:px-12 2xl:px-16 py-16 md:py-24">
      <!-- Section Header -->
      <div class="section-header mb-16">
        <h2 class="section-title text-4xl md:text-5xl lg:text-6xl font-bold">
          Youth <span class="gradient-text">Across Southern Africa</span>
        </h2>
        <p class="section-subtitle text-xl md:text-2xl text-gray-600 mt-6 max-w-3xl">
          Empowering communities and transforming lives through our presence in multiple countries
        </p>
      </div>

      <!-- Main Content -->
      <div class="relative overflow-hidden rounded-3xl shadow-2xl h-[600px] md:h-[700px] lg:h-[800px]">
        <!-- Background Image -->
        <img 
          :src="props.mapImage || '/img/locations.png'" 
          alt="African landscape map showing our locations"
          class="absolute inset-0 h-full w-full object-cover"
        />

        <!-- Gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>

        <!-- Content container -->
        <div class="relative h-full flex flex-col justify-end p-8 md:p-16 lg:p-20">
          <!-- Main heading -->
          <h2 class="mb-8 text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight">
            Discover Where<br>We Make Impact!
          </h2>

          <!-- Location buttons grid -->
          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6 max-w-4xl">
            <button 
              v-for="location in locations" 
              :key="location.name" 
              :class="[
                'px-6 py-4 rounded-2xl border-2 text-lg font-bold transition-all duration-300 transform hover:scale-105',
                'focus:outline-none focus:ring-4 focus:ring-cyan-500/50 focus:ring-offset-2',
                location.active 
                  ? 'bg-white text-gray-900 border-white shadow-2xl' 
                  : 'border-white/80 text-white hover:bg-white/20 hover:shadow-xl'
              ]" 
              @click="toggleLocation(location)"
            >
              {{ location.name }}
              <div v-if="location.active" class="w-2 h-2 bg-cyan-500 rounded-full mx-auto mt-2 animate-pulse"></div>
            </button>
          </div>

          <!-- Stats Bar -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 max-w-4xl">
            <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 text-center border border-white/30">
              <div class="text-3xl md:text-4xl font-bold text-white mb-2">5+</div>
              <div class="text-white/90 font-semibold">Countries</div>
            </div>
            <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 text-center border border-white/30">
              <div class="text-3xl md:text-4xl font-bold text-white mb-2">50+</div>
              <div class="text-white/90 font-semibold">Communities</div>
            </div>
            <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 text-center border border-white/30">
              <div class="text-3xl md:text-4xl font-bold text-white mb-2">10K+</div>
              <div class="text-white/90 font-semibold">Youth Reached</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Additional Info Section -->
      <div class="grid lg:grid-cols-2 gap-12 mt-16">
        <div class="bg-white/95 backdrop-blur-md rounded-3xl p-8 md:p-12 shadow-2xl border border-gray-200/50">
          <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Our Regional Presence</h3>
          <p class="text-lg text-gray-700 mb-6 leading-relaxed">
            With strategic locations across Southern Africa, we're able to deliver targeted programs that address 
            local challenges while maintaining our core mission of youth empowerment and substance abuse prevention.
          </p>
          <ul class="space-y-4">
            <li class="flex items-center text-lg text-gray-700">
              <div class="w-3 h-3 bg-cyan-500 rounded-full mr-4"></div>
              Community-led initiatives in urban and rural areas
            </li>
            <li class="flex items-center text-lg text-gray-700">
              <div class="w-3 h-3 bg-purple-500 rounded-full mr-4"></div>
              Partnerships with local organizations and governments
            </li>
            <li class="flex items-center text-lg text-gray-700">
              <div class="w-3 h-3 bg-green-500 rounded-full mr-4"></div>
              Culturally adapted programs for maximum impact
            </li>
          </ul>
        </div>

        <div class="bg-gradient-to-br from-cyan-500 to-purple-600 rounded-3xl p-8 md:p-12 shadow-2xl text-white">
          <h3 class="text-2xl md:text-3xl font-bold mb-6">Expand Our Reach</h3>
          <p class="text-lg mb-8 leading-relaxed opacity-95">
            Help us bring our programs to more communities across Southern Africa. 
            Your support enables us to establish new locations and reach more youth.
          </p>
          <div class="space-y-4">
            <button class="w-full bg-white text-cyan-600 font-bold py-4 px-6 rounded-2xl hover:bg-gray-100 transform hover:-translate-y-1 transition-all duration-300 text-lg shadow-lg">
              Support Our Expansion
            </button>
            <button class="w-full bg-transparent border-2 border-white text-white font-bold py-4 px-6 rounded-2xl hover:bg-white/10 transform hover:-translate-y-1 transition-all duration-300 text-lg">
              Partner With Us
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
:root {
  --youth-cyan: #00F5FF;
  --youth-purple: #8A2BE2;
  --youth-pink: #FF3E9D;
  --youth-green: #7BFF7B;
}

.section-header {
  text-align: start;
}

.section-title {
  font-weight: 800;
  color: #111827;
}

.gradient-text {
  background: linear-gradient(90deg, var(--youth-cyan), var(--youth-purple));
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

/* Enhanced animations */
@keyframes float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-10px);
  }
}

.floating {
  animation: float 6s ease-in-out infinite;
}

/* Smooth transitions */
* {
  transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .section-title {
    font-size: 2.5rem;
  }
  
  .section-header {
    text-align: center;
  }
}
</style>