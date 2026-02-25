<template>
  <v-app>
    <v-navigation-drawer expand-on-hover rail>
      <v-list>
        <v-list-item prepend-icon="mdi-school" title="Sistema Educativo" subtitle="Panel Control"></v-list-item>
      </v-list>
      <v-divider></v-divider>
      <v-list density="compact" nav>
        <v-list-item prepend-icon="mdi-view-dashboard" title="Dashboard" value="dashboard"></v-list-item>
        <v-list-item prepend-icon="mdi-account-group" title="Estudiantes" value="students"></v-list-item>
      </v-list>
    </v-navigation-drawer>

    <v-app-bar elevation="1">
      <v-app-bar-title>Mi Proyecto Laravel</v-app-bar-title>
      <v-spacer></v-spacer>
      <v-btn variant="text" icon="mdi-logout" @click="logout"></v-btn>
    </v-app-bar>

    <v-main style="min-height: 300px;">
      <v-container fluid>
        <slot /> </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { router } from '@inertiajs/vue3';

const logout = () => {
    router.post(route('logout'));
};
</script>