<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { 
  HeartIcon, 
  BriefcaseIcon, 
  ShieldCheckIcon, 
  ScaleIcon, 
  ArrowRightIcon 
} from '@heroicons/vue/24/outline';
import type { SupportProps, SupportCard, IconName } from '@/types';

const props = defineProps<SupportProps>();

// Icon mapping component with proper typing
const iconComponents: Record<IconName, any> = {
  heart: HeartIcon,
  briefcase: BriefcaseIcon,
  'shield-check': ShieldCheckIcon,
  scale: ScaleIcon,
  'arrow-right': ArrowRightIcon
};

// Helper function to safely get icon
const getIconComponent = (iconName: string) => {
  return iconComponents[iconName as IconName] || HeartIcon; // fallback
};
</script>

<template>
    <div>
        <Head title="Youth Support" />

        <div class="py-20 px-10 bg-gradient-to-b from-white to-purple-50"
            :style="`background-image: url('${backgroundImage}'); background-size: cover;`">
            <!-- Section header -->
            <div class=" mb-16">
                <h2 class="text-5xl font-bold mb-6">
                    <span class="text-[var(--youth-purple)]">20 million young people</span>
                    <span class="block mt-2">aged 15-24 in Southern Africa</span>
                </h2>
                <p class="text-2xl font-medium text-gray-600">
                    This is how we support them, and their communities
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div v-for="(card, index) in cards" :key="index"
                    class="relative overflow-hidden rounded-2xl shadow-xl group cursor-pointer h-[350px]"
                    :style="`background: linear-gradient(135deg, ${card.gradient[0]} 0%, ${card.gradient[1]} 100%);`">
                    <!-- Front content -->
                    <div
                        class="absolute inset-0 p-6 flex flex-col justify-between text-white transition-transform duration-500 group-hover:-translate-y-full">
                        <div>
                            <div
                                class="w-14 h-14 bg-white/20 rounded-xl backdrop-blur-sm flex items-center justify-center mb-6">
                                <component 
                                  :is="getIconComponent(card.icon)" 
                                  class="w-8 h-8 text-white" 
                                />
                            </div>
                            <h3 class="text-2xl font-bold mb-3">{{ card.title }}</h3>
                            <p class="text-lg font-medium">{{ card.description }}</p>
                        </div>
                        <img :src="card.image" :alt="card.title"
                            class="w-full h-32 object-cover rounded-xl border-2 border-white/30" />
                    </div>

                    <!-- Back content (revealed on hover) -->
                    <div
                        class="absolute inset-0 p-6 flex flex-col justify-between text-white translate-y-full transition-transform duration-500 group-hover:translate-y-0">
                        <div>
                            <h3 class="text-xl font-bold mb-3">This matters because...</h3>
                            <p class="text-center text-2xl font-bold mb-3">{{ card.stat }}</p>
                            <p class="text-base">{{ card.reason }}</p>
                            <p class="text-xs font-bold mt-4">{{ card.source }}</p>
                        </div>
                        <div class="bg-white/20 py-3 px-4 rounded-xl backdrop-blur-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium">Learn more</span>
                                <ArrowRightIcon class="w-5 h-5" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>