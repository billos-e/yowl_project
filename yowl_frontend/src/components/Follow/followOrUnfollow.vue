<script setup>
import { ref, onMounted } from 'vue'
import { useFollowStore } from '../../stores/Follow.js'

const props = defineProps({
  profileId: Number
})

const followStore = useFollowStore()
const isFollowing = ref(false)

onMounted(async () => {
  isFollowing.value = await followStore.checkIfFollowing(props.profileId)
})

const toggleFollow = async () => {
  if (isFollowing.value) {
    await followStore.unfollowUser(props.profileId)
    isFollowing.value = false
  } else {
    await followStore.followUser(props.profileId)
    isFollowing.value = true
  }
}
</script>

<template>
  <button
      @click="toggleFollow"
      class="px-4 py-2 rounded text-white"
      :class="isFollowing ? 'bg-red-500' : 'bg-blue-500'"
  >
    {{ isFollowing ? 'Se désabonner' : 'Suivre' }}
  </button>
</template>
