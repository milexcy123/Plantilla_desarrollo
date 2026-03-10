<script setup>
import { Link } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';

defineProps({
    teachers: Array
});
</script>

<template>
  <v-container>
    <v-row class="mb-4" align="center">
      <v-col>
        <h1 class="text-h4">Gestión de Docentes</h1>
      </v-col>
      
      <v-col class="text-right">
        <Link :href="route('teachers.create')" style="text-decoration: none;">
          <v-btn
            color="primary"
            prepend-icon="mdi-plus"
            elevation="2"
            rounded="lg"
          >
            Nuevo Docente
          </v-btn>
        </Link>
      </v-col>
    </v-row>

    <v-card elevation="1">
      <v-table>
        <thead>
          <tr>
            <th class="text-left">Nombre</th>
            <th class="text-left">Correo Electrónico</th>
            <th class="text-left">Especialidad</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="teacher in teachers" :key="teacher.id">
            <td>{{ teacher.name }}</td>
            <td>{{ teacher.email }}</td>
            <td>
              <v-chip color="success" size="small">
                {{ teacher.specialty }}
              </v-chip>
            </td>
          </tr>
          <tr v-if="teachers.length === 0">
            <td colspan="3" class="text-center py-4 text-grey">
              No hay docentes registrados.
            </td>
          </tr>
        </tbody>
      </v-table>
    </v-card>
  </v-container>
</template>

