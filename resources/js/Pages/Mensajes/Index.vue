<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    mensajesRecibidos: Array,
    mensajesEnviados: Array,
});

const activeTab = ref('recibidos');

const marcarLeido = (mensajeId) => {
    router.patch(route('mensajes.marcar-leido', mensajeId), {}, {
        preserveScroll: true,
    });
};

const eliminarMensaje = (mensajeId) => {
    if (confirm('¿Estás seguro de eliminar este mensaje?')) {
        router.delete(route('mensajes.destroy', mensajeId));
    }
};

const formatearFecha = (fecha) => {
    return new Date(fecha).toLocaleString('es-ES', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <Head title="Mensajes" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Mensajes
                </h2>
                <Link :href="route('mensajes.create')">
                    <PrimaryButton>Nuevo Mensaje</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="border-b border-gray-200 mb-6">
                            <nav class="flex gap-4">
                                <button
                                    @click="activeTab = 'recibidos'"
                                    :class="[
                                        'py-2 px-4 font-medium text-sm border-b-2 transition',
                                        activeTab === 'recibidos'
                                            ? 'border-indigo-500 text-indigo-600'
                                            : 'border-transparent text-gray-500 hover:text-gray-700'
                                    ]"
                                >
                                    Recibidos ({{ mensajesRecibidos.length }})
                                </button>
                                <button
                                    @click="activeTab = 'enviados'"
                                    :class="[
                                        'py-2 px-4 font-medium text-sm border-b-2 transition',
                                        activeTab === 'enviados'
                                            ? 'border-indigo-500 text-indigo-600'
                                            : 'border-transparent text-gray-500 hover:text-gray-700'
                                    ]"
                                >
                                    Enviados ({{ mensajesEnviados.length }})
                                </button>
                            </nav>
                        </div>

                        <div v-if="activeTab === 'recibidos'">
                            <div v-if="mensajesRecibidos.length === 0" class="text-center text-gray-500 py-8">
                                No tienes mensajes recibidos
                            </div>

                            <div v-else class="space-y-3">
                                <div
                                    v-for="mensaje in mensajesRecibidos"
                                    :key="mensaje.id"
                                    :class="[
                                        'border rounded-lg p-4 transition-all',
                                        mensaje.leido
                                            ? 'bg-white'
                                            : 'bg-blue-50 border-blue-200'
                                    ]"
                                >
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span v-if="mensaje.es_global" class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded">
                                                    GLOBAL
                                                </span>
                                                <span v-if="!mensaje.leido" class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded">
                                                    NUEVO
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2 mb-2">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <span class="font-semibold text-gray-800">{{ mensaje.remitente.name }}</span>
                                                <span class="text-sm text-gray-500">{{ formatearFecha(mensaje.created_at) }}</span>
                                            </div>

                                            <p class="text-gray-700 whitespace-pre-line">{{ mensaje.contenido }}</p>
                                        </div>

                                        <button
                                            v-if="!mensaje.leido"
                                            @click="marcarLeido(mensaje.id)"
                                            class="ml-4 text-sm text-blue-600 hover:text-blue-800"
                                        >
                                            Marcar como leído
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="activeTab === 'enviados'">
                            <div v-if="mensajesEnviados.length === 0" class="text-center text-gray-500 py-8">
                                No has enviado mensajes
                            </div>

                            <div v-else class="space-y-3">
                                <div
                                    v-for="mensaje in mensajesEnviados"
                                    :key="mensaje.id"
                                    class="border rounded-lg p-4 bg-white"
                                >
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span v-if="mensaje.es_global" class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded">
                                                    GLOBAL
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2 mb-2">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                                </svg>
                                                <span class="text-gray-600">
                                                    Para: <span class="font-semibold text-gray-800">
                                                        {{ mensaje.es_global ? 'Todos' : mensaje.destinatario?.name }}
                                                    </span>
                                                </span>
                                                <span class="text-sm text-gray-500">{{ formatearFecha(mensaje.created_at) }}</span>
                                            </div>

                                            <p class="text-gray-700 whitespace-pre-line">{{ mensaje.contenido }}</p>
                                        </div>

                                        <button
                                            @click="eliminarMensaje(mensaje.id)"
                                            class="ml-4 text-sm text-red-600 hover:text-red-800"
                                        >
                                            Eliminar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
