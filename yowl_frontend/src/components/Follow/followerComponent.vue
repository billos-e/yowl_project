<script setup>
import { ref, onMounted } from 'vue'
import { useFollowStore } from '../../stores/Follow.js'

const props = defineProps({
  profileId: Number
})

const followStore = useFollowStore()
const Follower = ref([])
const isLoading = ref(true)

const getInitials = (username) => {
  return username?.substring(0, 2).toUpperCase() || 'U';
};

onMounted(async () => {
  isLoading.value = true
  Follower.value = await followStore.followers(props.profileId)
  isLoading.value = false
})
</script>

<template>
  <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <div v-if="isLoading" class="p-8 text-center">
      <div class="inline-block w-8 h-8 border-4 border-purple-200 border-t-purple-600 rounded-full animate-spin"></div>
      <p class="mt-4 text-gray-600">Chargement des abonnés...</p>
    </div>

    <div v-else-if="Follower.length === 0" class="p-12 text-center">
      <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucun abonné</h3>
      <p class="text-gray-600 text-sm">Ce profil n'a pas encore d'abonnés</p>
    </div>

    <div v-else class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-purple-50 border-b border-purple-100">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-semibold text-purple-900 uppercase tracking-wider">
              Abonné
            </th>
            <th class="px-6 py-4 text-right text-xs font-semibold text-purple-900 uppercase tracking-wider">
              Action
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr
            v-for="follow in Follower"
            :key="follow.id"
            class="hover:bg-purple-50 transition-colors duration-200 group"
          >
            <td class="px-6 py-4">
              <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-600 to-purple-800 flex items-center justify-center text-white font-semibold text-sm flex-shrink-0  transition-transform duration-200">
                  {{ getInitials(follow.username) }}
                </div>
                <div>
                  <p class="font-semibold text-gray-900 group-hover:text-purple-700 transition-colors">
                    {{ follow.username }}
                  </p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-right">
              <router-link
                :to="{ name: 'ShowUser', params: { id: follow?.id } }"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-purple-700  rounded-lg  transition-colors duration-200"
              >
                Voir
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </router-link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>