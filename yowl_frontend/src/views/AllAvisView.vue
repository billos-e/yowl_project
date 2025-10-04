<script setup>
import { reactive } from 'vue'
import {onMounted} from "vue";
import {useAvisStore} from "../stores/Avis.js";
import avisCard from "../components/Avis/avisCard.vue"

const store = useAvisStore();
const allAvis = reactive([])

onMounted(async () => {
  await store.fetchAvis();
})
</script>

<template>

  <avisCard
      v-for= "avis in store.avisList" :key="avis.id"
    :avis="avis"
  />

</template>

<style scoped lang="scss">

</style>