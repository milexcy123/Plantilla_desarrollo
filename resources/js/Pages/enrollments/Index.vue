<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const enrollments = [
  { id: 1, student: 'Ana Sofia', course: 'Programación Web', date: '2026-03-01', status: 'confirmed' },
  { id: 2, student: 'Luis Miguel', course: 'Base de Datos II', date: '2026-03-02', status: 'pending' },
  { id: 3, student: 'Elena Gómez', course: 'Redes I', date: '2026-03-02', status: 'confirmed' },
  { id: 4, student: 'Mario Bros', course: 'Diseño Gráfico', date: '2026-03-03', status: 'confirmed' },
  { id: 5, student: 'Luigi Verde', course: 'Sistemas Operativos', date: '2026-03-04', status: 'pending' },
  { id: 6, student: 'Zelda Real', course: 'Análisis de Sistemas', date: '2026-03-05', status: 'confirmed' },
  { id: 7, student: 'Link Valiente', course: 'Seguridad Informática', date: '2026-03-05', status: 'confirmed' },
  { id: 8, student: 'Ledin Alvarado', course: 'Ética Profesional', date: '2026-03-06', status: 'pending' },
  { id: 9, student: 'Cristiano Ronaldo', course: 'IA', date: '2026-03-07', status: 'confirmed' },
  { id: 10, student: 'Milexcy Perez', course: 'Estructura Datos', date: '2026-03-08', status: 'confirmed' },
];
</script>

<template>
  <Head title="Matrículas" />
  <AuthenticatedLayout>
    <v-card elevation="2">
      <v-card-title class="d-flex justify-space-between align-center pa-4">
        <h2 class="text-h5 font-weight-bold">MATRÍCULAS REGISTRADAS</h2>
        <v-btn color="success" @click="$inertia.visit(route('enrollments.create'))" prepend-icon="mdi-account-plus">
          NUEVA MATRÍCULA
        </v-btn>
      </v-card-title>
      <v-table hover>
        <thead>
          <tr>
            <th class="font-weight-bold">ESTUDIANTE</th>
            <th class="font-weight-bold">CURSO</th>
            <th class="font-weight-bold">FECHA</th>
            <th class="font-weight-bold">ESTADO</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in enrollments" :key="item.id">
            <td>{{ item.student }}</td>
            <td>{{ item.course }}</td>
            <td>{{ item.date }}</td>
            <td>
              <v-chip :color="item.status === 'confirmed' ? 'success' : 'warning'" size="small">
                {{ item.status === 'confirmed' ? 'CONFIRMADO' : 'PENDIENTE' }}
              </v-chip>
            </td>
          </tr>
        </tbody>
      </v-table>
    </v-card>
  </AuthenticatedLayout>
</template>