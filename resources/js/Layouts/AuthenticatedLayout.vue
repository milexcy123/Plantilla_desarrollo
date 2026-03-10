<template>
  <v-app>
    <v-navigation-drawer permanent>
      <v-list-item title="Sistema Educativo" subtitle="Panel Control"></v-list-item>
      <v-divider></v-divider>

      <v-list density="compact" nav>
        <v-list-item 
          prepend-icon="mdi-view-dashboard" 
          title="Dashboard" 
          :href="route('dashboard')"
        ></v-list-item>

        <v-list-item 
          prepend-icon="mdi-account-group" 
          title="Estudiantes" 
          :href="route('student.index')"
        ></v-list-item>
      

      <v-list-item 
          prepend-icon="mdi-account-group" 
          title="Docentes" 
          :href="route('teachers.index')"
        ></v-list-item>
      

      <v-list-item 
          prepend-icon="mdi-account-group" 
          title="Cursos" 
          :href="route('courses.index')"
        ></v-list-item>
      

      <v-list-item 
          prepend-icon="mdi-account-group" 
          title="enrollments" 
          :href="route('enrollments.index')"
        ></v-list-item>
      </v-list>


    <NavLink :href="route('teachers.index')" :active="route().current('teachers.*')">
        <i class="fas fa-chalkboard-teacher mr-2"></i> Docentes
    </NavLink>

    </v-navigation-drawer>

    <v-app-bar>
      <v-app-bar-title>Mi Proyecto</v-app-bar-title>
      <v-spacer></v-spacer>
      <v-btn @click="logout" color="error">Cerrar Sesión</v-btn>
    </v-app-bar>

    <v-main>
      <v-container fluid>
        <slot />
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { router } from '@inertiajs/vue3';


const logout = () => {
  router.post(route('logout'));
};


</script>

