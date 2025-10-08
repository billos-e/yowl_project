<script setup>
import { reactive, ref } from 'vue'
import { onMounted } from "vue";
import { useAvisStore } from "../stores/Avis.js";
import avisCard from "../components/Avis/avisCard.vue";
import { useUsersStore } from '../stores/User.js';
import { useRouter } from 'vue-router';
import { useFollowStore } from '../stores/Follow.js';
import AppHeader from "../components/Layout/AppHeader.vue";
import { useToast } from "vue-toastification";

const toast = useToast()

const store = useAvisStore();
const userstore = useUsersStore()
const followStore = useFollowStore()
const searchAvis = ref('')
const site_name = ref([])
const selectedOption = ref('')
const selected = ref('')
const router = useRouter()

const userStats = reactive({
  posts: 0,
  following: 0,
  followers: 0
});

if (!userstore.currentUser) {
  router.push({ name: 'Login' })
  toast.warning('Connectez-vous');
};

onMounted(async () => {
  await store.fetchAvis();
  updateSiteNames();
  updateUserInfos();
})

const search = async () => {
  await store.fetchAvis({
    search: searchAvis.value,
  });
}

const applyFilters = async () => {
  await store.fetchAvis({
    order: selectedOption.value,
    by_title: selected.value,
  });
}

const resetFilters = async () => {
  selectedOption.value = '';
  selected.value = '';
  searchAvis.value = '';
  await store.fetchAvis();
}

const updateSiteNames = () => {
  const titres = store.avisList.map(item => item.site_title)
  const titresUniques = new Set(titres)
  site_name.value = [...titresUniques]
}

const updateUserInfos = async () => {
  const id = userstore.currentUser.id;
  const ownPostsList = await store.getAvisByUser(id);
  const ownFollower = await followStore.followers(id);
  const ownFollowing = await followStore.followings(id);

  userStats.followers = ownFollower.length
  userStats.following = ownFollowing.length
  userStats.posts = ownPostsList.length
}

const handle = async () => {
  await store.fetchAvis()
}
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <AppHeader activeRoute="AllAvis" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Sidebar Gauche - Profil Utilisateur -->
        <aside class="hidden lg:block lg:col-span-3">
          <div class="sticky top-24 space-y-4">
            <!-- Profile Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
              <router-link
                  :to="{ name: 'AvisUser' }"
                  class="flex items-center gap-3 mb-4 hover:opacity-80 transition"
              >
                <div class="w-14 h-14  bg-purple-500  rounded-full flex items-center justify-center ring-2 ring-purple-100">
                  <span class="text-white font-semibold text-lg">
                    {{ userstore.currentUser?.username?.charAt(0).toUpperCase() || 'U' }}
                  </span>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="font-semibold text-gray-900 truncate">{{ userstore.currentUser?.username }}</p>
                  <p class="text-sm text-gray-500 truncate">{{ userstore.currentUser?.email }}</p>
                </div>
              </router-link>

              <div class="flex gap-6 text-sm pt-4 border-t border-gray-100">
                <div>
                  <p class="font-bold text-gray-900">{{ userStats.posts }}</p>
                  <p class="text-gray-500">Avis</p>
                </div>
                <div>
                  <p class="font-bold text-gray-900">{{ userStats.followers }}</p>
                  <p class="text-gray-500">Abonnés</p>
                </div>
                <div>
                  <p class="font-bold text-gray-900">{{ userStats.following }}</p>
                  <p class="text-gray-500">Suivis</p>
                </div>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-sm p-6 text-white">
              <h3 class="font-bold mb-2">💡 Astuce</h3>
              <p class="text-sm text-purple-100 mb-4">
                Utilisez les filtres pour trouver rapidement les avis qui vous intéressent !
              </p>
              <router-link
                  :to="{ name: 'AddAvis' }"
                  class="block text-center bg-white text-purple-600 px-4 py-2 rounded-lg font-medium hover:bg-purple-50 transition text-sm"
              >
                Créer un avis
              </router-link>
            </div>
          </div>
        </aside>

        <!-- Contenu Principal -->
        <main class="lg:col-span-6">
          <!-- Header avec recherche -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-4 p-5">
            <div class="flex items-center justify-between mb-4">
              <h2 class="text-xl font-bold text-gray-900">Tous les avis</h2>
              <span class="text-sm text-gray-500">{{ store.avisList.length }} avis</span>
            </div>

            <div class="relative">
              <input
                  v-model="searchAvis"
                  @keyup.enter="search"
                  type="text"
                  placeholder="Rechercher par titre, contenu, site..."
                  class="w-full px-4 py-3 pl-11 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
              >
              <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
              <button
                  v-if="searchAvis"
                  @click="searchAvis = ''; search()"
                  class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- Liste des avis -->
          <div class="space-y-4">
            <div v-if="store.avisList.length === 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
              <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-900 mb-2">Aucun avis trouvé</h3>
              <p class="text-gray-500 mb-6">Essayez de modifier vos filtres ou votre recherche</p>
              <button
                  @click="resetFilters"
                  class="text-purple-600 hover:text-purple-700 font-medium text-sm"
              >
                Réinitialiser les filtres
              </button>
            </div>

            <avisCard
                v-for="avis in store.avisList"
                :key="avis.id"
                :avis="avis"
                @delete="handle"
            />
          </div>
        </main>

        <!-- Sidebar Droite - Filtres -->
        <aside class="hidden lg:block lg:col-span-3">
          <div class="sticky top-24">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
              <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-900">Filtres</h3>
                <button
                    v-if="selectedOption || selected"
                    @click="resetFilters"
                    class="text-sm text-purple-600 hover:text-purple-700 font-medium"
                >
                  Réinitialiser
                </button>
              </div>

              <div class="space-y-4">
                <!-- Tri -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path>
                    </svg>
                    Trier par
                  </label>
                  <select
                      v-model="selectedOption"
                      @change="applyFilters"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-gray-900 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                  >
                    <option value="">Par défaut</option>
                    <option value="1">A → Z</option>
                    <option value="2">Z → A</option>
                  </select>
                </div>

                <!-- Filtrer par site -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                    Filtrer par site
                  </label>
                  <select
                      v-model="selected"
                      @change="applyFilters"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-gray-900 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                  >
                    <option value="">Tous les sites</option>
                    <option v-for="name in site_name" :key="name" :value="name">
                      {{ name }}
                    </option>
                  </select>
                </div>

                <!-- Bouton Appliquer (optionnel si changement automatique) -->
                <button
                    v-if="selectedOption || selected"
                    @click="applyFilters"
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2.5 rounded-lg font-medium transition shadow-sm hover:shadow-md"
                >
                  Appliquer les filtres
                </button>
              </div>

              <!-- Stats des filtres -->
              <div v-if="selectedOption || selected" class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-500">
                  <span class="inline-flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ store.avisList.length }} résultat(s) avec les filtres actifs
                  </span>
                </p>
              </div>
            </div>

          </div>
        </aside>

      </div>
    </div>
  </div>
</template>

<style scoped>
/* Smooth scrolling */
html {
  scroll-behavior: smooth;
}
</style>