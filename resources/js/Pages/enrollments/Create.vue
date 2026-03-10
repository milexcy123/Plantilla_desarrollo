<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({ student_id: null, course_id: null, date: '', status: 'pending' });
</script>

<template>
  <Head title="Crear Matrícula" />
  <AuthenticatedLayout>
    <v-card max-width="600" class="mx-auto pa-4">
      <v-card-title class="text-h5 font-weight-bold text-success">FORMULARIO DE MATRÍCULA</v-card-title>
      <v-form @submit.prevent="form.post(route('enrollments.store'))">
        <v-select v-model="form.student_id" label="Seleccionar Estudiante" :items="['Ana Sofia', 'Luis Miguel']" variant="outlined" class="mb-2"></v-select>
        <v-select v-model="form.course_id" label="Seleccionar Curso" :items="['Programación Web', 'Base de Datos II']" variant="outlined" class="mb-2"></v-select>
        <v-text-field v-model="form.date" label="Fecha de Matrícula" type="date" variant="outlined" class="mb-2"></v-text-field>
        <v-select v-model="form.status" label="Estado" :items="[{title:'Confirmado', value:'confirmed'}, {title:'Pendiente', value:'pending'}]" variant="outlined"></v-select>
        <v-btn type="submit" color="success" block size="large" class="mt-4">REGISTRAR MATRÍCULA</v-btn>
        <v-btn variant="text" block class="mt-2" @click="$inertia.visit(route('enrollments.index'))">CANCELAR</v-btn>
      </v-form>
    </v-card>
  </AuthenticatedLayout>
</template>