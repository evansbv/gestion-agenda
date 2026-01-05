<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    amigos: Array,
});

const page = usePage();
const esPropietario = computed(() => page.props.auth.user.role === 'propietario');

const habilitar = (usuarioId) => {
    router.patch(route('amigos.habilitar', usuarioId), {}, {
        preserveScroll: true,
    });
};

const deshabilitar = (usuarioId) => {
    if (confirm('¿Estás seguro de deshabilitar a este usuario?')) {
        router.patch(route('amigos.deshabilitar', usuarioId), {}, {
            preserveScroll: true,
        });
    }
};

const eliminar = (usuarioId) => {
    if (confirm('¿Estás seguro de eliminar a este usuario? Esta acción no se puede deshacer.')) {
        router.delete(route('amigos.destroy', usuarioId));
    }
};

const formatearFecha = (fecha) => {
    return new Date(fecha).toLocaleDateString('es-ES', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
};
</script>

<template>
    <Head title="Gestión de Amigos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Gestión de Amigos
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div v-if="!esPropietario" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-2 text-yellow-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span class="font-medium">Solo el propietario puede gestionar amigos</span>
                            </div>
                        </div>

                        <div v-if="amigos.length === 0" class="text-center text-gray-500 py-8">
                            No hay amigos registrados
                        </div>

                        <div v-else class="space-y-4">
                            <div class="mb-4 text-sm text-gray-600">
                                Total de amigos: {{ amigos.length }}
                                <span class="ml-4">Habilitados: {{ amigos.filter(a => a.habilitado).length }}</span>
                                <span class="ml-4">Pendientes: {{ amigos.filter(a => !a.habilitado).length }}</span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Usuario
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Email
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Estado
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Registrado
                                            </th>
                                            <th v-if="esPropietario" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <tr
                                            v-for="amigo in amigos"
                                            :key="amigo.id"
                                            :class="amigo.habilitado ? '' : 'bg-gray-50'"
                                        >
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-semibold">
                                                        {{ amigo.name.charAt(0).toUpperCase() }}
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ amigo.name }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ amigo.email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    :class="[
                                                        'px-2 inline-flex text-xs leading-5 font-semibold rounded-full',
                                                        amigo.habilitado
                                                            ? 'bg-green-100 text-green-800'
                                                            : 'bg-yellow-100 text-yellow-800'
                                                    ]"
                                                >
                                                    {{ amigo.habilitado ? 'Habilitado' : 'Pendiente' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ formatearFecha(amigo.created_at) }}
                                            </td>
                                            <td v-if="esPropietario" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end gap-2">
                                                    <button
                                                        v-if="!amigo.habilitado"
                                                        @click="habilitar(amigo.id)"
                                                        class="text-green-600 hover:text-green-900"
                                                    >
                                                        Habilitar
                                                    </button>
                                                    <button
                                                        v-else
                                                        @click="deshabilitar(amigo.id)"
                                                        class="text-yellow-600 hover:text-yellow-900"
                                                    >
                                                        Deshabilitar
                                                    </button>
                                                    <button
                                                        @click="eliminar(amigo.id)"
                                                        class="text-red-600 hover:text-red-900 ml-2"
                                                    >
                                                        Eliminar
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
