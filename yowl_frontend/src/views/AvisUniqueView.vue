<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import avisUnique from '../components/Avis/avisUnique.vue'
import axios from 'axios';



const route=useRoute()
const router=useRouter()
const id=route.params.id

</script>

<template>

  <avisUnique
      :id= "id"
   />
</template>

<style scoped lang="scss">

</style>