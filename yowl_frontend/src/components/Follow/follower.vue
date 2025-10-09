<script setup>
import { ref, onMounted } from 'vue'
import { useFollowStore } from '../../stores/Follow.js'

const props = defineProps({
  profileId: Number
})

const followStore = useFollowStore()
const Follower = ref([])
const getInitials = (username) => {
  return username?.substring(0, 2).toUpperCase() || 'U';
};
onMounted(async () => {
  Follower.value = await followStore.followers(props.profileId)
})

</script>

<template>
  <div v-for="follow in Follower" :key="follow.id" >

    <div class="flex items-center justify-between p-4">
      <div class="flex items-center gap-4 flex-1 min-w-0">
        <!-- Avatar -->
        <div
            class=" w-12 h-12 rounded-full bg-purple-600  flex items-center justify-center text-white font-semibold text-sm flex-shrink-0',
                    "
        >
          {{ getInitials(follow.username) }}
        </div>

        <div class="flex-1 min-w-0">



          <router-link :to="{ name: 'ShowUser', params: { id: follow?.id } }">

            <div class="flex items-center gap-2">
              <h3 class="font-medium text-gray-900 truncate">
                {{ follow.username }}
              </h3>
            </div>

          </router-link>

        </div>
      </div>


    </div>



  </div>
</template>
