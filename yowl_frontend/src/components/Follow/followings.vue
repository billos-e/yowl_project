<script setup>
import { ref, onMounted } from 'vue'
import { useFollowStore } from '../../stores/Follow.js'

const props = defineProps({
  profileId: Number
})

const followStore = useFollowStore()
const Followings = ref([])
const isLoading = ref(true)

const getInitials = (username) => {
  return username?.substring(0, 2).toUpperCase() || 'U';
};

onMounted(async () => {
  isLoading.value = true
  Followings.value = await followStore.followings(props.profileId)
  isLoading.value = false
})
</script>

<template>
  <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <div v-if="isLoading" class="p-8 text-center">
      <div class="inline-block w-8 h-8 border-4 border-purple-200 border-t-purple-600 rounded-full animate-spin"></div>
      <p class="mt-4 text-gray-600">Chargement des abonnements...</p>
    </div>

    <div v-else-if="Followings.length === 0" class="p-12 text-center">
      <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucun abonnement</h3>
      <p class="text-gray-600 text-sm">Ce profil ne suit personne pour le moment</p>
    </div>

    <div v-else class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-purple-50 border-b border-purple-100">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-semibold text-purple-900 uppercase tracking-wider">
              Abonnement
            </th>
            <th class="px-6 py-4 text-right text-xs font-semibold text-purple-900 uppercase tracking-wider">
              Action
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr
            v-for="follow in Followings"
            :key="follow.id"
            class="hover:bg-purple-50 transition-colors duration-200 group"
          >
            <td class="px-6 py-4">
              <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-600 to-purple-800 flex items-center justify-center text-white font-semibold text-sm flex-shrink-0 ">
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