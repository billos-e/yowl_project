<script setup>
import {useAvisStore} from "../stores/Avis.js";
import addAvis from "../components/Avis/addAvis.vue"
import { useUsersStore } from "../stores/User.js";
import { useRouter } from "vue-router";
import AppHeader from "../components/Layout/AppHeader.vue";


const router = useRouter()
const store = useAvisStore()
const userstore = useUsersStore()

if(!userstore.currentUser) router.push({ name: 'home' });

</script>


<template>
  <AppHeader activeRoute="AddAvis" />

  <addAvis  />

</template>

<style scoped lang="scss">

</style>