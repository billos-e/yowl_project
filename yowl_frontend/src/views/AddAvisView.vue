<script setup>
import {useAvisStore} from "../stores/Avis.js";
import addAvis from "../components/Avis/addAvis.vue"


const store = useAvisStore()

</script>

<template>
  <addAvis  />

</template>

<style scoped lang="scss">

</style>