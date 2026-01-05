<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    eventos: Array,
});

const eliminarEvento = (id) => {
    if (confirm('¿Estás seguro de eliminar este evento?')) {
        router.delete(route('eventos.destroy', id));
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

const getTipoColor = (tipo) => {
    const colores = {
        reunion: 'bg-blue-100 text-blue-800',
        conferencia: 'bg-purple-100 text-purple-800',
        cita: 'bg-green-100 text-green-800',
        fiesta: 'bg-pink-100 text-pink-800',
        otro: 'bg-gray-100 text-gray-800'
    };
    return colores[tipo] || colores.otro;
};
</script>

<template>
    <Head title="Eventos" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Mis Eventos
                </h2>
                <Link :href="route('eventos.create')">
                    <PrimaryButton>Crear Evento</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div v-if="eventos.length === 0" class="text-center text-gray-500 py-8">
                            No tienes eventos registrados
                        </div>

                        <div v-else class="space-y-4">
                            <div
                                v-for="evento in eventos"
                                :key="evento.id"
                                class="border rounded-lg p-6 hover:shadow-md transition-shadow"
                            >
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h3 class="text-xl font-semibold text-gray-800">
                                                {{ evento.titulo }}
                                            </h3>
                                            <span
                                                :class="getTipoColor(evento.tipo)"
                                                class="px-2 py-1 rounded-full text-xs font-medium"
                                            >
                                                {{ evento.tipo }}
                                            </span>
                                        </div>

                                        <p v-if="evento.descripcion" class="text-gray-600 mb-3">
                                            {{ evento.descripcion }}
                                        </p>

                                        <div class="space-y-2 text-sm text-gray-700">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span><strong>Inicio:</strong> {{ formatearFecha(evento.fecha_inicio) }}</span>
                                            </div>

                                            <div v-if="evento.fecha_fin" class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span><strong>Fin:</strong> {{ formatearFecha(evento.fecha_fin) }}</span>
                                            </div>

                                            <div v-if="evento.ubicacion" class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <span>{{ evento.ubicacion }}</span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <span><strong>Creador:</strong> {{ evento.creador.name }}</span>
                                            </div>

                                            <div v-if="evento.participantes.length > 0" class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <span><strong>Participantes:</strong> {{ evento.participantes.length }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex gap-2 ml-4">
                                        <Link :href="route('eventos.show', evento.id)">
                                            <button class="px-3 py-2 text-sm text-blue-600 hover:text-blue-800">
                                                Ver
                                            </button>
                                        </Link>
                                        <Link
                                            v-if="evento.user_id === $page.props.auth.user.id"
                                            :href="route('eventos.edit', evento.id)"
                                        >
                                            <button class="px-3 py-2 text-sm text-green-600 hover:text-green-800">
                                                Editar
                                            </button>
                                        </Link>
                                        <button
                                            v-if="evento.user_id === $page.props.auth.user.id"
                                            @click="eliminarEvento(evento.id)"
                                            class="px-3 py-2 text-sm text-red-600 hover:text-red-800"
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
