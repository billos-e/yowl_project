<script setup>
import { onMounted, ref, watch } from 'vue';
import { useUsersStore } from '../../stores/User';


const store = useUsersStore();
const users = ref([]);
const emit = defineEmits(['close'])

const deleteUser = (id) => {
    store.deleteUser(id)

    store.fetchAllUsers();
}

const toAdmin = async (id, admin = 1) => {
    store.makeAdmin(id, admin)
    await store.fetchAllUsers();
    users.value = store.users

}

onMounted(()=>{
    store.fetchAllUsers();
    users.value = store.users
})

watch(
  () => store.users,
  (newData) => {
    users.data = newData
  },
  { immediate: true },
)




</script>

<template>

  <div class="space-y-6">
    <!-- En-tête -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Gestion des utilisateurs</h2>
        <p class="text-sm text-gray-600 mt-1">2 utilisateur(s) total</p>
      </div>
      <button
          @click="$emit('close')"
          class="p-2 hover:bg-gray-100 rounded-lg transition"
      >
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>


    <!-- Filtres et recherche -->
    <div class="bg-white border border-gray-200 rounded-lg p-4">
      <div class="flex flex-col sm:flex-row gap-4">
        <!-- Recherche -->
        <div class="flex-1">
          <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input
                v-model="searchQuery"
                type="text"
                placeholder="Rechercher par nom ou email..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            >
          </div>
        </div>

        <!-- Filtre par rôle -->
        <select
            v-model="filterRole"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        >
          <option value="all">Tous les rôles</option>
          <option value="admin">Administrateurs</option>
          <option value="user">Utilisateurs</option>
        </select>
      </div>
    </div>

    <!-- Liste des utilisateurs -->
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
      <div class="overflow-x-auto">



        <table class="w-full" id="export-table">
          <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
          </thead>

          <tbody class="divide-y divide-gray-200">






          <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br bg-purple-500  rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-white font-semibold text-sm">
                                            {{ user.username.charAt(0).toUpperCase() }}
                                        </span>
                </div>
                <div>
                  <p class="font-medium text-gray-900">{{ user.username }}</p>
                  <p class="text-xs text-gray-500">ID: {{ user.id }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
              {{ user.email }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    v-if="user.is_admin===1"
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800"
                                >
                                    Admin
                                </span>
              <span
                  v-else
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800"
              >
                                    Utilisateur
                                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
              <div v-if="user.is_admin === 0" class="flex items-center justify-end gap-2">
                <!-- Changer le rôle -->
                <button
                    v-if="user.is_admin === 0"
                    @click="toAdmin(user.id, 1)"
                    class="px-3 py-1.5 text-xs font-medium text-purple-600 hover:bg-purple-50 rounded-lg transition"
                    title="Promouvoir admin"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                  </svg>
                </button>
                <button
                    v-else
                    @click="toAdmin(user.id, 0)"
                    class="px-3 py-1.5 text-xs font-medium text-orange-600 hover:bg-orange-50 rounded-lg transition"
                    title="Rétrograder"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                  </svg>
                </button>

                <!-- Supprimer -->
                <button
                    @click="deleteUser(user.id)"
                    class="px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition"
                    title="Supprimer"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                </button>
              </div>
            </td>
          </tr>




          </tbody>
        </table>

        <div v-if="users.length === 0" class="text-center py-12">
          <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
          <p class="text-gray-500">Aucun utilisateur trouvé</p>
        </div>

      </div>
    </div>
  </div>

</template>