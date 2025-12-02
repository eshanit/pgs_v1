<!-- resources/js/Shared/Navbar.vue -->
<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLogo from '@/components/AppLogo.vue';

const activeDropdown = ref(null);
const isMenuOpen = ref(false);

const toggleMenu = () => {
    isMenuOpen.value = !isMenuOpen.value;
};

const showDropdown = (menu) => {
    activeDropdown.value = menu;
};

const hideDropdown = () => {
    setTimeout(() => {
        if (!document.querySelector('.dropdown-container:hover')) {
            activeDropdown.value = null;
        }
    }, 100);
};

const menuItems = ['Home', 'What We Do', 'Who We Are', 'Where We Work', 'Contact'];
</script>

<template>
    <nav class="backdrop-blur-md bg-white/10 border-b border-white/20 py-4 sticky top-0 z-50 overflow-hidden"
        style="position: relative;">
        <div class="flex flex-col md:flex-row items-start md:items-center w-full mx-auto px-4 sm:px-6 lg:px-8 gap-5">
            <!-- Logo Section - Fixed alignment -->
            <div
                class="w-full md:w-auto mb-4 md:mb-0 flex items-center justify-center md:justify-start bg-white/90 rounded-lg p-2 shadow-lg">
                <AppLogo size="navbar" />
            </div>

            <!-- Rest of your navbar content remains the same -->
            <div class="w-full">
                <!-- Top Row - Title and Social Links -->
                <div class="flex flex-col md:flex-row items-center justify-between pb-4 border-b border-gray-300/50">
                    <!-- Title Section -->
                    <div class="flex-shrink-0 mb-4 md:mb-0">
                        <div class="flex items-center">
                            <div class="text-center md:text-left">
                                <div class="font-bold text-xl md:text-2xl text-gray-800">Peer Education Center</div>
                                <div class="text-xs md:text-sm text-gray-600 mt-1">Inclusion & Substance Use Prevention
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="flex space-x-3 justify-center md:justify-end w-full md:w-auto">
                        <a href="#" class="social-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                            </svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M12 2c2.717 0 3.056.01 4.122.06 1.065.05 1.79.217 2.428.465.66.254 1.216.598 1.772 1.153a4.908 4.908 0 0 1 1.153 1.772c.247.637.415 1.363.465 2.428.047 1.066.06 1.405.06 4.122 0 2.717-.01 3.056-.06 4.122-.05 1.065-.218 1.79-.465 2.428a4.883 4.883 0 0 1-1.153 1.772 4.915 4.915 0 0 1-1.772 1.153c-.637.247-1.363.415-2.428.465-1.066.047-1.405.06-4.122.06-2.717 0-3.056-.01-4.122-.06-1.065-.05-1.79-.218-2.428-.465a4.89 4.89 0 0 1-1.772-1.153 4.904 4.904 0 0 1-1.153-1.772c-.248-.637-.415-1.363-.465-2.428C2.013 15.056 2 14.717 2 12c0-2.717.01-3.056.06-4.122.05-1.066.217-1.79.465-2.428a4.88 4.88 0 0 1 1.153-1.772A4.897 4.897 0 0 1 5.45 2.525c.638-.248 1.362-.415 2.428-.465C8.944 2.013 9.283 2 12 2zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm6.5-.25a1.25 1.25 0 0 0-2.5 0 1.25 1.25 0 0 0 2.5 0zM12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6z" />
                            </svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Bottom Row - Navigation Menu -->
                <div class="flex flex-col md:flex-row items-start justify-between pt-4 w-full">
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-8 flex-1">
                        <Link v-for="item in menuItems" :key="item" href="#"
                            class="text-gray-800 hover:text-blue-600 font-medium transition-colors duration-300 relative group">
                        {{ item }}
                        <span
                            class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                        </Link>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-3 mt-4 md:mt-0">
                        <button class="action-btn donate-btn">Donate</button>
                        <button class="action-btn take-action-btn">Take Action!</button>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden mt-4">
                        <button @click="toggleMenu" class="mobile-menu-btn">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="md:hidden backdrop-blur-md bg-white/10 border border-white/20 rounded-lg shadow-xl mt-4 mx-4 overflow-hidden transition-all duration-500"
            :class="isMenuOpen ? 'max-h-96 py-4' : 'max-h-0'">
            <div class="space-y-2 px-4">
                <Link v-for="menu in menuItems" :key="menu" href="#"
                    class="block py-3 px-4 font-medium text-gray-800 hover:bg-blue-100 rounded-lg transition-colors duration-300">
                {{ menu }}
                </Link>
            </div>
            <div class="flex justify-center space-x-4 p-4">
                <button class="action-btn donate-btn w-full">Donate</button>
                <button class="action-btn take-action-btn w-full">Take Action!</button>
            </div>
        </div>
    </nav>
</template>

<style scoped>
/* Navbar animations */
.dropdown-enter-active,
.dropdown-leave-active {
    transition: all 0.3s ease;
    transform-origin: top center;
}

.dropdown-enter-from,
.dropdown-leave-to {
    opacity: 0;
    transform: translateY(-10px) scale(0.95);
}

/* Social Icons */
.social-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563eb 0%, #16a34a 100%);
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.social-icon:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.social-icon:nth-child(1) {
    background: linear-gradient(135deg, #3b5998, #4a69a8);
}

.social-icon:nth-child(2) {
    background: linear-gradient(135deg, #e1306c, #fd1d1d);
}

.social-icon:nth-child(3) {
    background: linear-gradient(135deg, #0077b5, #00a0dc);
}

.social-icon:nth-child(4) {
    background: linear-gradient(135deg, #ff0000, #ff5e3a);
}

/* Action Buttons */
.action-btn {
    font-weight: 600;
    padding: 0.5rem 1.25rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: none;
    cursor: pointer;
}

.donate-btn {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
}

.take-action-btn {
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: white;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

/* Modern shadow effect */
nav {
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

/* Mobile menu button */
.mobile-menu-btn {
    background: linear-gradient(135deg, #3b82f6, #10b981);
    color: white;
    padding: 0.5rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.mobile-menu-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

/* Enhanced animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

nav {
    animation: fadeInUp 0.5s ease-out;
}
</style>