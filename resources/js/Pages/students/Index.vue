<template>
  <v-container fluid>
    <v-card elevation="2" class="pa-4">
      
      <v-card-title class="d-flex align-center justify-space-between">
        <span class="text-h5">Estudiantes</span>
        
        <v-btn color="primary" prepend-icon="mdi-plus">
          Registro Nuevo
        </v-btn>
      </v-card-title>

      <v-divider class="my-4"></v-divider>

      <v-data-table
        :headers="headers"
        :items="estudiantes"
        class="elevation-1"
        no-data-text="No hay estudiantes registrados"
      >
        <template v-slot:item.actions="{ item }">
          <v-icon size="small" class="me-2">mdi-pencil</v-icon>
          <v-icon size="small" color="error">mdi-delete</v-icon>
        </template>
      </v-data-table>

    </v-card>
  </v-container>
</template>

<script setup>
import { ref } from 'vue'


const headers = [
  { title: 'ID', key: 'id' },
  { title: 'Nombre', key: 'nombre' },
  { title: 'Carrera', key: 'carrera' },
  { title: 'Acciones', key: 'actions', sortable: false },
]


const estudiantes = ref([
  { id: 1, nombre: 'Milexcy Pérez', carrera: 'Ingeniería ICC' },
  { id: 2, nombre: 'Nicol Gonzalez', carrera: 'Arquitectura' },
  { id: 3, nombre: 'Florentino ', carrera: 'Ing Civil' },
  { id: 2, nombre: 'Odry', carrera: 'Lic Enfermeria' },
])
</script>