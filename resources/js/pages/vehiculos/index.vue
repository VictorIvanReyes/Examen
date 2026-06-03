<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';

// Definimos los tipos de datos que inyecta Laravel
defineProps<{
    vehiculos: Array<{
        id: number;
        placa: string;
        marca: string;
        modelo: string;
        foto: string | null;
        cliente?: { nombres: string };
    }>;
    clientes: Array<{
        id: number;
        nombres: string;
    }>;
}>();

const form = useForm({
    cliente_id: '',
    placa: '',
    marca: '',
    modelo: '',
    foto: null as File | null,
});

const handleFile = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        form.foto = target.files[0];
    }
};

const submit = () => {
    // Al usar form.post con un archivo, Inertia se encarga automáticamente del FormData
    form.post('/vehiculos', {
        onSuccess: () => form.reset(),
    });
};

const eliminarVehiculo = (id: number) => {
    if (confirm('¿Deseas dar de baja este vehículo?')) {
        form.delete(`/vehiculos/${id}`);
    }
};
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Vehículos', href: '/vehiculos' }]">
        <div class="p-6 max-w-6xl mx-auto space-y-6">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Gestión de Vehículos</h1>

            <div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm max-w-md">
                <h2 class="text-lg font-semibold mb-4 text-slate-700 dark:text-slate-300">Registrar Ingreso de Vehículo</h2>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Propietario (Cliente)</label>
                        <select v-model="form.cliente_id" required class="w-full px-3 py-2 border rounded-lg dark:bg-slate-800 dark:border-slate-700 text-slate-900 dark:text-white">
                            <option value="" disabled>Seleccione un cliente...</option>
                            <option v-for="cliente in clientes" :key="cliente.id" :value="cliente.id">
                                {{ cliente.nombres }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Placa</label>
                        <input v-model="form.placa" type="text" required class="w-full px-3 py-2 border rounded-lg dark:bg-slate-800 dark:border-slate-700 text-slate-900 dark:text-white" placeholder="ABC-123" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Marca</label>
                            <input v-model="form.marca" type="text" required class="w-full px-3 py-2 border rounded-lg dark:bg-slate-800 dark:border-slate-700 text-slate-900 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Modelo</label>
                            <input v-model="form.modelo" type="text" required class="w-full px-3 py-2 border rounded-lg dark:bg-slate-800 dark:border-slate-700 text-slate-900 dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Foto del Estado del Auto</label>
                        <input type="file" @change="handleFile" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-slate-800 dark:file:text-indigo-400" />
                    </div>
                    <button type="submit" :disabled="form.processing" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition w-full">
                        Registrar Entrada
                    </button>
                </form>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400">Foto</th>
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400">Placa</th>
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400">Marca / Modelo</th>
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400">Dueño</th>
                            <th class="p-4 text-sm font-semibold text-slate-600 dark:text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        <tr v-for="vehiculo in vehiculos" :key="vehiculo.id" class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50">
                            <td class="p-4 text-sm">
                                <img v-if="vehiculo.foto" :src="'/storage/' + vehiculo.foto" alt="Foto Vehículo" class="w-16 h-12 object-cover rounded-lg border dark:border-slate-700 shadow-sm" />
                                <span v-else class="text-xs text-slate-400 italic">Sin foto</span>
                            </td>
                            <td class="p-4 text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ vehiculo.placa }}</td>
                            <td class="p-4 text-sm text-slate-900 dark:text-white">{{ vehiculo.marca }} {{ vehiculo.modelo }}</td>
                            <td class="p-4 text-sm text-slate-600 dark:text-slate-400">{{ vehiculo.cliente ? vehiculo.cliente.nombres : 'Desconocido' }}</td>
                            <td class="p-4 text-sm text-right">
                                <button @click="eliminarVehiculo(vehiculo.id)" class="text-red-600 hover:text-red-700 font-medium">Eliminar</button>
                            </td>
                        </tr>
                        <tr v-if="vehiculos.length === 0">
                            <td colspan="5" class="p-4 text-sm text-center text-slate-400">No hay vehículos en taller actualmente.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>