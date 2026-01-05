<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    usuarios: Array,
});

const page = usePage();
const esPropietario = computed(() => page.props.auth.user.role === 'propietario');

const form = useForm({
    contenido: '',
    destinatario_id: null,
    es_global: false,
});

const submit = () => {
    form.post(route('mensajes.store'));
};
</script>

<template>
    <Head title="Nuevo Mensaje" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Nuevo Mensaje
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div v-if="esPropietario" class="flex items-center">
                                <Checkbox
                                    id="es_global"
                                    v-model:checked="form.es_global"
                                    class="mr-2"
                                />
                                <InputLabel for="es_global" value="Enviar mensaje global a todos los usuarios" class="cursor-pointer" />
                            </div>

                            <div v-if="!form.es_global">
                                <InputLabel for="destinatario_id" value="Destinatario *" />
                                <select
                                    id="destinatario_id"
                                    v-model="form.destinatario_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :required="!form.es_global"
                                >
                                    <option :value="null">Seleccionar destinatario...</option>
                                    <option
                                        v-for="usuario in usuarios"
                                        :key="usuario.id"
                                        :value="usuario.id"
                                    >
                                        {{ usuario.name }} ({{ usuario.email }}) - {{ usuario.role === 'propietario' ? 'Propietario' : 'Amigo' }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.destinatario_id" class="mt-2" />
                            </div>

                            <div v-else class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                <div class="flex items-center gap-2 text-purple-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="font-medium">Este mensaje será visible para todos los usuarios</span>
                                </div>
                            </div>

                            <div>
                                <InputLabel for="contenido" value="Mensaje *" />
                                <textarea
                                    id="contenido"
                                    v-model="form.contenido"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    rows="8"
                                    required
                                    placeholder="Escribe tu mensaje aquí..."
                                ></textarea>
                                <InputError :message="form.errors.contenido" class="mt-2" />
                            </div>

                            <div v-if="form.errors.error" class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">
                                {{ form.errors.error }}
                            </div>

                            <div class="flex items-center justify-end gap-4">
                                <Link
                                    :href="route('mensajes.index')"
                                    class="text-sm text-gray-600 hover:text-gray-900"
                                >
                                    Cancelar
                                </Link>
                                <PrimaryButton :disabled="form.processing">
                                    Enviar Mensaje
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
