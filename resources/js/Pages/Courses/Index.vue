<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const courses = [
  { id: 1, name: 'Programación Web', code: 'PW-2026', description: 'Desarrollo con Laravel', credits: 4, teacher: 'Ing. Carlos Pérez', academic_period: 'Segundo', capacity: 30, status: 'active' },
  { id: 2, name: 'Base de Datos II', code: 'BD-2026', description: 'SQL Avanzado', credits: 3, teacher: 'Ing. María López', academic_period: 'Tercero', capacity: 25, status: 'active' },
  { id: 3, name: 'Análisis de Sistemas', code: 'AS-2026', description: 'Diagramas UML', credits: 4, teacher: 'Ing. Roberto Gómez', academic_period: 'Segundo', capacity: 20, status: 'active' },
  { id: 4, name: 'Redes I', code: 'RD-2026', description: 'Configuración Cisco', credits: 3, teacher: 'Ing. Ana Martínez', academic_period: 'Primero', capacity: 15, status: 'inactive' },
  { id: 5, name: 'Inteligencia Artificial', code: 'IA-2026', description: 'Modelos ML', credits: 5, teacher: 'Dr. Alan Turing', academic_period: 'Cuarto', capacity: 10, status: 'active' },
  { id: 6, name: 'Seguridad Informática', code: 'SI-2026', description: 'Criptografía', credits: 3, teacher: 'Ing. Kevin Mitnick', academic_period: 'Tercero', capacity: 22, status: 'active' },
  { id: 7, name: 'Estructura de Datos', code: 'ED-2026', description: 'Listas y Árboles', credits: 4, teacher: 'Ing. Niklaus Wirth', academic_period: 'Segundo', capacity: 28, status: 'active' },
  { id: 8, name: 'Diseño Gráfico', code: 'DG-2026', description: 'Adobe Suite', credits: 2, teacher: 'Lic. Paula Ruiz', academic_period: 'Primero', capacity: 15, status: 'active' },
  { id: 9, name: 'Sistemas Operativos', code: 'SO-2026', description: 'Kernel Linux', credits: 4, teacher: 'Ing. Linus Torvalds', academic_period: 'Tercero', capacity: 20, status: 'active' },
  { id: 10, name: 'Ética Profesional', code: 'EP-2026', description: 'Deontología', credits: 2, teacher: 'Lic. Sócrates Ramos', academic_period: 'Primero', capacity: 40, status: 'active' },
];
</script>

<template>
  <Head title="Cursos" />
  <AuthenticatedLayout>
    <v-card elevation="2">
      <v-card-title class="d-flex justify-space-between align-center pa-4">
        <h2 class="text-h5 font-weight-bold">LISTADO DE CURSOS</h2>
        <v-btn color="primary" @click="$inertia.visit(route('courses.create'))" prepend-icon="mdi-plus">
          CREAR CURSOS
        </v-btn>
      </v-card-title>
      <v-divider></v-divider>
      <v-table hover>
        <thead>
          <tr>
            <th class="font-weight-bold">NOMBRE</th>
            <th class="font-weight-bold">CODIGO</th>
            <th class="font-weight-bold">DESCRIPCION</th>
            <th class="font-weight-bold">CREDITOS</th>
            <th class="font-weight-bold">DOCENTE</th>
            <th class="font-weight-bold">PERIODO</th>
            <th class="font-weight-bold">CAPACIDAD</th>
            <th class="font-weight-bold">ESTADO</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="course in courses" :key="course.id">
            <td>{{ course.name }}</td>
            <td>{{ course.code }}</td>
            <td>{{ course.description }}</td>
            <td>{{ course.credits }}</td>
            <td>{{ course.teacher }}</td>
            <td>{{ course.academic_period }}</td>
            <td>{{ course.capacity }}</td>
            <td>
              <v-chip :color="course.status === 'active' ? 'success' : 'error'" size="small">
                {{ course.status === 'active' ? 'ACTIVO' : 'INACTIVO' }}
              </v-chip>
            </td>
          </tr>
        </tbody>
      </v-table>
    </v-card>
  </AuthenticatedLayout>
</template>