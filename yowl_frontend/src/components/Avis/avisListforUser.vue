<script setup>
import { reactive } from 'vue'
import {onMounted} from "vue";
import {useAvisStore} from "../../stores/Avis.js"
import avisCard from "../Avis/avisCard.vue"

const store = useAvisStore();

const props = defineProps({
  id: {
    type: Number,
    required: true,
  }
})
const avisAboutUser = reactive({})

onMounted(async () => {
  const result= await store.getAvisByUser(props.id);
  Object.assign(avisAboutUser, result);
})
</script>

<template>

  <avisCard
      v-for= "avis in avisAboutUser" :key="avis.id"
      :avis="avis"
  />

</template>

<style scoped lang="scss">

</style>