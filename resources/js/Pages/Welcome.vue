<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const currentFeature = ref(0);
const features = [
    {
        title: 'Gestión de Eventos',
        description: 'Organiza reuniones, conferencias, citas y más',
        icon: 'calendar'
    },
    {
        title: 'Mensajería Integrada',
        description: 'Comunícate con tu equipo de forma eficiente',
        icon: 'message'
    },
    {
        title: 'Control de Acceso',
        description: 'Gestiona permisos y habilitaciones fácilmente',
        icon: 'users'
    }
];

onMounted(() => {
    setInterval(() => {
        currentFeature.value = (currentFeature.value + 1) % features.length;
    }, 3000);
});
</script>

<template>
    <Head title="Bienvenido - Gestión de Agenda" />

    <div class="min-h-screen bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-800">
        <!-- Navigation -->
        <nav class="relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-white">AgendaPro</span>
                    </div>

                    <div v-if="canLogin" class="flex gap-4">
                        <Link
                            :href="route('login')"
                            class="px-6 py-2 text-white hover:text-indigo-200 transition font-medium"
                        >
                            Iniciar Sesión
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="px-6 py-2 bg-white text-indigo-600 rounded-lg hover:bg-indigo-50 transition font-medium shadow-lg"
                        >
                            Registrarse
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-32">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <!-- Left Content -->
                    <div class="text-white space-y-8">
                        <div class="inline-block">
                            <span class="px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium border border-white/20">
                                ✨ Sistema de Gestión Profesional
                            </span>
                        </div>

                        <h1 class="text-5xl lg:text-6xl font-bold leading-tight">
                            Organiza tu tiempo de manera
                            <span class="bg-gradient-to-r from-yellow-400 to-pink-400 bg-clip-text text-transparent">
                                inteligente
                            </span>
                        </h1>

                        <p class="text-xl text-indigo-100 leading-relaxed">
                            La plataforma completa para gestionar eventos, mensajes y colaboradores.
                            Todo lo que necesitas en un solo lugar.
                        </p>

                        <div class="flex flex-wrap gap-4 pt-4">
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="px-8 py-4 bg-white text-indigo-600 rounded-xl hover:bg-indigo-50 transition font-semibold shadow-2xl hover:shadow-white/20 hover:scale-105 transform duration-200"
                            >
                                Comenzar Ahora
                            </Link>
                            <Link
                                v-if="canLogin"
                                :href="route('login')"
                                class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white rounded-xl hover:bg-white/20 transition font-semibold border border-white/20"
                            >
                                Iniciar Sesión
                            </Link>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-8 pt-8">
                            <div>
                                <div class="text-3xl font-bold text-white">100%</div>
                                <div class="text-sm text-indigo-200">Seguro</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-white">24/7</div>
                                <div class="text-sm text-indigo-200">Disponible</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-white">∞</div>
                                <div class="text-sm text-indigo-200">Eventos</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Content - Feature Card -->
                    <div class="relative">
                        <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 shadow-2xl border border-white/20">
                            <TransitionGroup name="fade" mode="out-in">
                                <div :key="currentFeature" class="space-y-6">
                                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-pink-400 rounded-2xl flex items-center justify-center">
                                        <svg v-if="features[currentFeature].icon === 'calendar'" class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <svg v-if="features[currentFeature].icon === 'message'" class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                        </svg>
                                        <svg v-if="features[currentFeature].icon === 'users'" class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-3xl font-bold text-white">
                                        {{ features[currentFeature].title }}
                                    </h3>
                                    <p class="text-lg text-indigo-100">
                                        {{ features[currentFeature].description }}
                                    </p>
                                </div>
                            </TransitionGroup>

                            <!-- Dots -->
                            <div class="flex gap-2 mt-8">
                                <button
                                    v-for="(feature, index) in features"
                                    :key="index"
                                    @click="currentFeature = index"
                                    :class="[
                                        'h-2 rounded-full transition-all',
                                        currentFeature === index ? 'w-8 bg-white' : 'w-2 bg-white/40'
                                    ]"
                                />
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute -z-10 top-1/4 -right-8 w-72 h-72 bg-pink-500/30 rounded-full blur-3xl animate-pulse"></div>
                        <div class="absolute -z-10 bottom-1/4 -left-8 w-72 h-72 bg-yellow-500/30 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="bg-white py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">
                        Todo lo que necesitas para organizarte
                    </h2>
                    <p class="text-xl text-gray-600">
                        Funcionalidades diseñadas para maximizar tu productividad
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="group p-8 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl hover:shadow-xl transition-all hover:-translate-y-2">
                        <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Eventos Inteligentes</h3>
                        <p class="text-gray-600">Crea y gestiona reuniones, conferencias, citas y eventos de todo tipo con facilidad.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="group p-8 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl hover:shadow-xl transition-all hover:-translate-y-2">
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Mensajería Avanzada</h3>
                        <p class="text-gray-600">Envía mensajes individuales o globales. Mantén a tu equipo siempre informado.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="group p-8 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl hover:shadow-xl transition-all hover:-translate-y-2">
                        <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Gestión de Equipo</h3>
                        <p class="text-gray-600">Administra permisos y controla quién tiene acceso a tu agenda personal.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="group p-8 bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl hover:shadow-xl transition-all hover:-translate-y-2">
                        <div class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Recordatorios</h3>
                        <p class="text-gray-600">Nunca olvides una reunión importante con nuestro sistema de recordatorios.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="group p-8 bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl hover:shadow-xl transition-all hover:-translate-y-2">
                        <div class="w-12 h-12 bg-red-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">100% Seguro</h3>
                        <p class="text-gray-600">Tus datos están protegidos con los más altos estándares de seguridad.</p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="group p-8 bg-gradient-to-br from-cyan-50 to-blue-50 rounded-2xl hover:shadow-xl transition-all hover:-translate-y-2">
                        <div class="w-12 h-12 bg-cyan-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Rápido y Eficiente</h3>
                        <p class="text-gray-600">Interfaz optimizada para que puedas trabajar sin interrupciones.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 py-20">
            <div class="max-w-4xl mx-auto text-center px-4">
                <h2 class="text-4xl font-bold text-white mb-6">
                    ¿Listo para organizar tu agenda?
                </h2>
                <p class="text-xl text-indigo-100 mb-8">
                    Únete hoy y comienza a gestionar tu tiempo de manera profesional
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-8 py-4 bg-white text-indigo-600 rounded-xl hover:bg-indigo-50 transition font-semibold shadow-xl hover:shadow-2xl hover:scale-105 transform duration-200"
                    >
                        Crear Cuenta Gratis
                    </Link>
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="px-8 py-4 bg-transparent text-white rounded-xl hover:bg-white/10 transition font-semibold border-2 border-white"
                    >
                        Ya Tengo Cuenta
                    </Link>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-400 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center gap-3 mb-4 md:mb-0">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">AgendaPro</span>
                    </div>
                    <div class="text-center md:text-right">
                        <p class="text-sm">
                            © 2026 AgendaPro. Sistema de Gestión de Agenda Personal
                        </p>
                        <p class="text-xs mt-1">
                            Desarrollado con Laravel + Vue.js + Inertia
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.5s ease;
}

.fade-enter-from {
    opacity: 0;
    transform: translateX(30px);
}

.fade-leave-to {
    opacity: 0;
    transform: translateX(-30px);
}

@keyframes pulse {
    0%, 100% {
        opacity: 0.3;
    }
    50% {
        opacity: 0.5;
    }
}

.animate-pulse {
    animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
