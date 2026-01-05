<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    evento: Object,
    amigos: Array,
});

const form = useForm({
    titulo: props.evento.titulo,
    descripcion: props.evento.descripcion,
    tipo: props.evento.tipo,
    fecha_inicio: props.evento.fecha_inicio?.substring(0, 16),
    fecha_fin: props.evento.fecha_fin?.substring(0, 16) || '',
    ubicacion: props.evento.ubicacion || '',
    participantes: props.evento.participantes.map(p => p.id),
});

const submit = () => {
    form.put(route('eventos.update', props.evento.id));
};
</script>

<template>
    <Head title="Editar Evento" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Editar Evento
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <InputLabel for="titulo" value="Título *" />
                                <TextInput
                                    id="titulo"
                                    v-model="form.titulo"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="form.errors.titulo" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="descripcion" value="Descripción" />
                                <textarea
                                    id="descripcion"
                                    v-model="form.descripcion"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    rows="4"
                                ></textarea>
                                <InputError :message="form.errors.descripcion" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="tipo" value="Tipo de Evento *" />
                                <select
                                    id="tipo"
                                    v-model="form.tipo"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                >
                                    <option value="reunion">Reunión</option>
                                    <option value="conferencia">Conferencia</option>
                                    <option value="cita">Cita</option>
                                    <option value="fiesta">Fiesta</option>
                                    <option value="otro">Otro</option>
                                </select>
                                <InputError :message="form.errors.tipo" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <InputLabel for="fecha_inicio" value="Fecha y Hora de Inicio *" />
                                    <TextInput
                                        id="fecha_inicio"
                                        v-model="form.fecha_inicio"
                                        type="datetime-local"
                                        class="mt-1 block w-full"
                                        required
                                    />
                                    <InputError :message="form.errors.fecha_inicio" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="fecha_fin" value="Fecha y Hora de Fin" />
                                    <TextInput
                                        id="fecha_fin"
                                        v-model="form.fecha_fin"
                                        type="datetime-local"
                                        class="mt-1 block w-full"
                                    />
                                    <InputError :message="form.errors.fecha_fin" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <InputLabel for="ubicacion" value="Ubicación" />
                                <TextInput
                                    id="ubicacion"
                                    v-model="form.ubicacion"
                                    type="text"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.ubicacion" class="mt-2" />
                            </div>

                            <div v-if="amigos.length > 0">
                                <InputLabel value="Invitar Participantes" />
                                <div class="mt-3 space-y-2 max-h-60 overflow-y-auto border rounded-md p-4">
                                    <label
                                        v-for="amigo in amigos"
                                        :key="amigo.id"
                                        class="flex items-center"
                                    >
                                        <input
                                            type="checkbox"
                                            :value="amigo.id"
                                            v-model="form.participantes"
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        />
                                        <span class="ml-2 text-sm text-gray-700">
                                            {{ amigo.name }} ({{ amigo.email }})
                                        </span>
                                    </label>
                                </div>
                                <InputError :message="form.errors.participantes" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end gap-4">
                                <Link
                                    :href="route('eventos.index')"
                                    class="text-sm text-gray-600 hover:text-gray-900"
                                >
                                    Cancelar
                                </Link>
                                <PrimaryButton :disabled="form.processing">
                                    Actualizar Evento
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
