<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '', code: '', description: '', credits: null, 
  teacher_id: null, academic_period: '', capacity: null, status: 'active'
});
</script>

<template>
  <Head title="Crear Curso" />
  <AuthenticatedLayout>
    <v-card max-width="800" class="mx-auto pa-4">
      <v-card-title class="text-h5 font-weight-bold text-primary">NUEVO CURSO</v-card-title>
      <v-form @submit.prevent="form.post(route('courses.store'))">
        <v-row>
          <v-col cols="12" md="6"><v-text-field v-model="form.name" label="Nombre" variant="outlined"></v-text-field></v-col>
          <v-col cols="12" md="6"><v-text-field v-model="form.code" label="Código" variant="outlined"></v-text-field></v-col>
          <v-col cols="12"><v-textarea v-model="form.description" label="Descripción" variant="outlined" rows="2"></v-textarea></v-col>
          <v-col cols="12" md="6"><v-text-field v-model="form.credits" label="Créditos" type="number" variant="outlined"></v-text-field></v-col>
          <v-col cols="12" md="6"><v-text-field v-model="form.capacity" label="Capacidad" type="number" variant="outlined"></v-text-field></v-col>
          <v-col cols="12" md="6">
            <v-select v-model="form.teacher_id" label="Docente" :items="['Ing. Carlos Pérez', 'Ing. María López']" variant="outlined"></v-select>
          </v-col>
          <v-col cols="12" md="6">
            <v-select v-model="form.academic_period" label="Periodo" :items="['Primero', 'Segundo', 'Tercero']" variant="outlined"></v-select>
          </v-col>
          <v-col cols="12">
            <v-select v-model="form.status" label="Estado" :items="[{title:'Activo', value:'active'}, {title:'Inactivo', value:'inactive'}]" variant="outlined"></v-select>
          </v-col>
        </v-row>
        <v-divider class="my-4"></v-divider>
        <v-btn type="submit" color="success" block size="large">GUARDAR CURSO</v-btn>
        <v-btn variant="text" block class="mt-2" @click="$inertia.visit(route('courses.index'))">CANCELAR</v-btn>
      </v-form>
    </v-card>
  </AuthenticatedLayout>
</template>