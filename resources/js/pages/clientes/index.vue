<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';

// Definimos los datos que vienen desde el ClienteController de Laravel
defineProps<{
    clientes: Array<{
        id: number;
        nombres: string;
        telefono: string;
    }>;
}>();

// Formulario reactivo con Inertia
const form = useForm({
    nombres: '',
    telefono: '',
});

const submit = () => {
    form.post('/clientes', {
        onSuccess: () => form.reset(),
    });
};

const eliminarCliente = (id: number) => {
    if (confirm('¿Estás seguro de eliminar este cliente? Se borrarán también sus vehículos.')) {
        form.delete(`/clientes/${id}`);
    }
};
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Clientes', href: '/clientes' }]">
        <div class="p-6 max-w-6xl mx-auto space-y-6">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Gestión de Clientes (Taller Mecánico)</h1>

            <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm max-w-md">
                <h2 class="text-lg font-semibold mb-4 text-slate-700 dark:text-slate-300">Registrar Nuevo Cliente</h2>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Nombres Completos</label>
                        <input v-model="form.nombres" type="text" required class="w-full px-3 py-2 border rounded-lg dark:bg-slate-800 dark:border-slate-700 text-slate-900 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Teléfono / Celular</label>
                        <input v-model="form.telefono" type="text" required class="w-full px-3 py-2 border rounded-lg dark:bg-slate-800 dark:border-slate-700 text-slate-900 dark:text-white" />
                    </div>
                    <button type="submit" :disabled="form.processing" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        Guardar Cliente
                    </button>
                </form>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400">ID</th>
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400">Nombres</th>
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400">Teléfono</th>
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        <tr v-for="cliente in clientes" :key="cliente.id" class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50">
                            <td class="p-4 text-sm text-slate-600 dark:text-slate-400">{{ cliente.id }}</td>
                            <td class="p-4 text-sm font-medium text-slate-900 dark:text-white">{{ cliente.nombres }}</td>
                            <td class="p-4 text-sm text-slate-600 dark:text-slate-400">{{ cliente.telefono }}</td>
                            <td class="p-4 text-sm text-right">
                                <button @click="eliminarCliente(cliente.id)" class="text-red-600 hover:text-red-700 font-medium">Eliminar</button>
                            </td>
                        </tr>
                        <tr v-if="clientes.length === 0">
                            <td colspan="4" class="p-4 text-sm text-center text-slate-400">No hay clientes registrados aún.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>