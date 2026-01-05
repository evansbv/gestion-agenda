<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    evento: Object,
});

const eliminarEvento = () => {
    if (confirm('¿Estás seguro de eliminar este evento?')) {
        router.delete(route('eventos.destroy', props.evento.id));
    }
};

const formatearFecha = (fecha) => {
    return new Date(fecha).toLocaleString('es-ES', {
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const getTipoLabel = (tipo) => {
    const labels = {
        reunion: 'Reunión',
        conferencia: 'Conferencia',
        cita: 'Cita',
        fiesta: 'Fiesta',
        otro: 'Otro'
    };
    return labels[tipo] || tipo;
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
    <Head :title="evento.titulo" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Detalles del Evento
                </h2>
                <Link :href="route('eventos.index')">
                    <button class="text-sm text-gray-600 hover:text-gray-900">
                        Volver a la lista
                    </button>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-3">
                                <h1 class="text-3xl font-bold text-gray-900">
                                    {{ evento.titulo }}
                                </h1>
                                <span
                                    :class="getTipoColor(evento.tipo)"
                                    class="px-3 py-1 rounded-full text-sm font-medium"
                                >
                                    {{ getTipoLabel(evento.tipo) }}
                                </span>
                            </div>
                        </div>

                        <div v-if="evento.descripcion" class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Descripción</h3>
                            <p class="text-gray-600 whitespace-pre-line">{{ evento.descripcion }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="border-l-4 border-indigo-500 pl-4">
                                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Fecha de Inicio</h3>
                                <p class="text-lg text-gray-800">{{ formatearFecha(evento.fecha_inicio) }}</p>
                            </div>

                            <div v-if="evento.fecha_fin" class="border-l-4 border-indigo-500 pl-4">
                                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Fecha de Fin</h3>
                                <p class="text-lg text-gray-800">{{ formatearFecha(evento.fecha_fin) }}</p>
                            </div>
                        </div>

                        <div v-if="evento.ubicacion" class="mb-8">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-700">Ubicación</h3>
                            </div>
                            <p class="text-gray-800 ml-7">{{ evento.ubicacion }}</p>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-700 mb-3">Organizador</h3>
                            <div class="flex items-center gap-3 bg-gray-50 rounded-lg p-4">
                                <div class="w-12 h-12 rounded-full bg-indigo-500 flex items-center justify-center text-white font-semibold text-lg">
                                    {{ evento.creador.name.charAt(0).toUpperCase() }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ evento.creador.name }}</p>
                                    <p class="text-sm text-gray-600">{{ evento.creador.email }}</p>
                                </div>
                            </div>
                        </div>

                        <div v-if="evento.participantes.length > 0" class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-700 mb-3">
                                Participantes ({{ evento.participantes.length }})
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div
                                    v-for="participante in evento.participantes"
                                    :key="participante.id"
                                    class="flex items-center gap-3 bg-gray-50 rounded-lg p-3"
                                >
                                    <div class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white font-semibold">
                                        {{ participante.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ participante.name }}</p>
                                        <p class="text-sm text-gray-600">{{ participante.email }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            v-if="evento.user_id === $page.props.auth.user.id"
                            class="flex items-center justify-end gap-3 pt-6 border-t"
                        >
                            <Link :href="route('eventos.edit', evento.id)">
                                <PrimaryButton>Editar Evento</PrimaryButton>
                            </Link>
                            <DangerButton @click="eliminarEvento">
                                Eliminar Evento
                            </DangerButton>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
