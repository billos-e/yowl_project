<script setup>
import { onMounted, ref, computed } from 'vue';
import { useUsersStore } from '../stores/User';
import followOrUnfollow from '../components/Follow/followOrUnfollow.vue'
import { Search, Users } from 'lucide-vue-next';
import { useRouter } from 'vue-router';
import AppHeader from "../components/Layout/AppHeader.vue";


const store = useUsersStore();
const users = ref([]);
const searchQuery = ref('');
const router = useRouter();
const emit = defineEmits(['close']);

if(!store.currentUser) router.push({ name: 'home' });


// Filtrer les utilisateurs selon la recherche
const filteredUsers = computed(() => {
  if (!searchQuery.value) return users.value;

  const query = searchQuery.value.toLowerCase();
  return users.value.filter(user =>
      user.username?.toLowerCase().includes(query) ||
      user.name?.toLowerCase().includes(query)
  );
});

const getInitials = (username) => {
  return username?.substring(0, 2).toUpperCase() || 'U';
};

onMounted(() => {
  store.fetchAllUsers();
  users.value = store.users;
});
</script>

<template>
  <AppHeader activeRoute="AllUser" />
  <div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-r bg-purple-600  pt-16 pb-32">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3 text-white">
          <Users class="w-8 h-8" />
          <h1 class="text-3xl font-bold">Utilisateurs</h1>
        </div>
        <p class="text-purple-100 mt-2">Découvrez et suivez d'autres utilisateurs</p>
      </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 pb-12">
      <!-- Barre de recherche -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div class="relative">
          <Search class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
          <input
              v-model="searchQuery"
              type="text"
              placeholder="Rechercher un utilisateur..."
              class="w-full bg-gray-50 border border-gray-300 rounded-lg pl-12 pr-4 py-3 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
          />
        </div>
      </div>

      <!-- Liste des utilisateurs -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <ul class="divide-y divide-gray-200">
          <li
              v-for="user in filteredUsers"
              :key="user.id"
              class="group hover:bg-gray-50 transition-colors duration-200"
          >
            <div class="flex items-center justify-between p-4">
              <div class="flex items-center gap-4 flex-1 min-w-0">
                <!-- Avatar -->
                <div
                    class=" w-12 h-12 rounded-full bg-purple-600  flex items-center justify-center text-white font-semibold text-sm flex-shrink-0',
                    "
                >
                  {{ getInitials(user.username) }}
                </div>

                <div class="flex-1 min-w-0">
                  <router-link :to="{ name: 'ShowUser', params: { id: user?.id } }">

                    <div class="flex items-center gap-2">
                      <h3 class="font-medium text-gray-900 truncate">
                        {{ user.name || user.username }}
                      </h3>
                    </div>
                    <p class="text-sm text-gray-600 truncate">
                      {{ user.email }}
                    </p>
                  </router-link>
                </div>
              </div>

              <div class="flex-shrink-0 ml-4">
                <followOrUnfollow
                    v-if="store.currentUser.id !== user.id"
                    :profileId="user.id"
                />
              </div>
            </div>
          </li>
        </ul>

        <div
            v-if="filteredUsers.length === 0"
            class="p-12 text-center text-gray-500"
        >
          <Users class="w-12 h-12 mx-auto mb-3 opacity-50" />
          <p class="text-lg font-medium">Aucun utilisateur trouvé</p>
          <p class="text-sm mt-1">Essayez une autre recherche</p>
        </div>
      </div>

      <div class="mt-4 text-center text-sm text-gray-600">
        {{ filteredUsers.length }} utilisateur{{ filteredUsers.length > 1 ? 's' : '' }}
        <span v-if="searchQuery"> trouvé{{ filteredUsers.length > 1 ? 's' : '' }}</span>
      </div>
    </div>
  </div>
</template>