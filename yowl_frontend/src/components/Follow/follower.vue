<script setup>
import { ref, onMounted } from 'vue'
import { useFollowStore } from '../../stores/Follow.js'

const props = defineProps({
  profileId: Number
})

const followStore = useFollowStore()
const Follower = ref([])

onMounted(async () => {
  Follower.value = await followStore.followers(props.profileId)
})

</script>

<template>
  <div v-for="follow in Follower" :key="follow.id" >
    {{ follow.username }}
  </div>
</template>
