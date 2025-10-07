<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import avisUnique from '../components/Avis/avisUnique.vue'
import { useUsersStore } from '../stores/User';

const route=useRoute()
const router=useRouter()
const users = useUsersStore()
const id=route.params.id

if(!users.currentUser) router.push({ name: 'home' });

</script>

<template>
  <header class="bg-white border-b border-gray-200 py-4 px-6 lg:px-20 sticky top-0 z-50">
    <nav class="flex items-center justify-between">
      <div class="text-2xl font-bold text-purple-600">YOWL</div>

      <div class="hidden md:flex items-center gap-8">
        <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Home</a>
        <a href="#" class="text-purple-600 font-semibold">Tout les avis</a>
        <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Espace personnel</a>
      </div>

      <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2.5 rounded-lg font-medium flex items-center gap-2">
        <span class="text-xl">+</span>
        <span class="hidden sm:inline">Laisser un avis</span>
      </button>
    </nav>
  </header>

  <avisUnique
      :id= "route.params.id"
      :key="route.params.id"
   />
</template>

<style scoped lang="scss">

</style>