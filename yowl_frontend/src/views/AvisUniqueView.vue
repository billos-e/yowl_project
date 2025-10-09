<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import avisUnique from '../components/Avis/avisUnique.vue'
import { useUsersStore } from '../stores/User';
import AppHeader from "../components/Layout/AppHeader.vue";
import { useToast } from "vue-toastification";

const toast = useToast()
const route=useRoute()
const router=useRouter()
const users = useUsersStore()
const id=route.params.id

if(!users.currentUser) {

  router.push({ name: 'Login' });
  toast.warning('Connectez-vous')
}

</script>

<template>
  <AppHeader activeRoute="AvisUnique" />

  <avisUnique
      :id= "route.params.id"
      :key="route.params.id"
   />
</template>

<style scoped lang="scss">

</style>