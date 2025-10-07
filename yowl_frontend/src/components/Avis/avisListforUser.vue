<script setup>
import { ref , reactive } from 'vue'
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
const avisAboutUser = ref([])

onMounted(async () => {
  avisAboutUser.value =  await store.getAvisByUser(props.id);

})

const handle = async () => {
  alert("je suis dans handle")
  avisAboutUser.value =  await store.getAvisByUser(props.id);
}
</script>

<template>

  <avisCard
      v-for= "avis in avisAboutUser" :key="avis.id"
      :avis="avis"
      @delete="handle"
  />

</template>

<style scoped lang="scss">

</style>