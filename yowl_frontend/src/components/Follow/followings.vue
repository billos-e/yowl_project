<script setup>
import { ref, onMounted } from 'vue'
import { useFollowStore } from '../../stores/Follow.js'

const props = defineProps({
  profileId: Number
})

const followStore = useFollowStore()
const Followings = ref([])

onMounted(async () => {
  Followings.value = await followStore.followings(props.profileId)
})

</script>

<template>
  <div v-for="follow in Followings" :key="follow.id" >
    {{ follow.username }}
  </div>
</template>
