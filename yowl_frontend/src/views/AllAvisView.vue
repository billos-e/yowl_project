<script setup>
import { reactive,ref ,computed} from 'vue'
import {onMounted} from "vue";
import {useAvisStore} from "../stores/Avis.js";
import avisCard from "../components/Avis/avisCard.vue";
import { useUsersStore } from '../stores/User.js';
import { useRouter } from 'vue-router';
import { useFollowStore } from '../stores/Follow.js';

const store = useAvisStore();
const userstore = useUsersStore()
const followStore = useFollowStore()
const allAvis = reactive([])
const searchAvis=ref('')
const site_name=ref([])
const selectedOption=ref('')
const selected=ref('')
const router = useRouter()

const userStats = reactive({
  posts: 0,
  following: 0,
  followers: 0
});

if(!userstore.currentUser) router.push({ name: 'home' });

onMounted(async () => {
  await store.fetchAvis();
  updateSiteNames();
  updateUserInfos();
  
  console.log(userStats);
})

const search = async () => {

  await store.fetchAvis(
      {
        search: searchAvis.value,
      }
  );

  // updateSiteNames()
}


const doubleCount =  async () => {


  await store.fetchAvis(
      {
        order: selectedOption.value ,
        by_title: selected.value,
      }
  );

  // updateSiteNames()
}

const updateSiteNames = () => {
  const titres = store.avisList.map(item => item.site_title)
  const titresUniques = new Set(titres)
  site_name.value = [...titresUniques]
}
// const titres = store.avisList.map(item => item.site_title)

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


    <div class="bg-white p-4 rounded-lg shadow-sm mb-6 flex flex-wrap gap-4 items-center">
      <!-- Tri -->
      <select v-model="selectedOption" class="border border-gray-300 rounded-lg px-3 py-2">
        <option disabled value="">Trier par</option>
        <option value="1">Ordre alphabétique</option>
        <option value="2">Ordre désalphabétique</option>
      </select>

      <!-- Filtrer par site -->
      <select v-model="selected" class="border border-gray-300 rounded-lg px-3 py-2">
        <option disabled value="">Filtrer par site</option>
        <option v-for="name in site_name" :key="name" :value="name">{{ name }}</option>
      </select>

      <!-- Bouton -->
      <button
          @click="doubleCount"
          class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium"
      >
        Appliquer
      </button>
    </div>
    <div class="min-h-screen bg-gray-50">
      <header class="bg-white border-b border-gray-200 py-4 px-6 lg:px-20 sticky top-0 z-50">
        <nav class="flex items-center justify-between">
          <div class="text-2xl font-bold text-purple-600">YOWL</div>

          <div class="hidden md:flex items-center gap-8">
            <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Home</a>
            <a href="#" class="text-purple-600 font-semibold">Tout les avis</a>
            <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Espace personnel</a>
          </div>

          <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2.5 rounded-lg font-medium flex items-center gap-2">
            <span class="text-xl">+</span>
            <span class="hidden sm:inline">Laisser un avis</span>
          </button>
        </nav>
      </header>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

          <aside class="hidden lg:block lg:col-span-3">
            <div class="sticky top-24 space-y-4">
              <!-- Profile Card -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <router-link :to="{ name: 'AvisUser' }"
                  class="flex items-center gap-3 mb-4"
                >
                  <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full flex items-center justify-center ring-2 ring-purple-100">
                    <span class="text-white font-semibold text-lg">
                      {{ userstore.currentUser?.username?.charAt(0).toUpperCase() || 'U' }}
                    </span>
                  </div>
                  <div>
                    <p class="font-semibold text-gray-900">{{ userstore.currentUser?.username }}</p>
                    <p class="text-sm text-gray-500">{{ userstore.currentUser?.email }}</p>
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
                </div>
              </div>

              <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <h3 class="font-bold text-gray-900 mb-3 px-2">Navigation</h3>
                <nav class="space-y-1">
                  <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="text-sm font-medium">Accueil</span>
                  </a>
                  <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-purple-600 bg-purple-50 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    <span class="text-sm font-medium">Discussions</span>
                  </a>
                  <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="text-sm font-medium">Profil</span>
                  </a>
                </nav>
              </div>
            </div>
          </aside>

          <main class="lg:col-span-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-4 p-5">
              <h2 class="text-xl font-bold text-gray-900 mb-4">Fil d'actualité</h2>
              <div class="relative">
                <input
                    v-model="searchAvis"
                    @keyup.enter="search"
                    @blur="search"
                    type="text"
                    placeholder="Rechercher des avis..."
                    class="w-full px-4 py-3 pl-11 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                >
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
            </div>

            <div class="space-y-4">
              <avisCard
                  v-for="avis in store.avisList"
                  :key="avis.id"
                  :avis="avis"
                  @delete="handle"
              />
            </div>
          </main>


          <aside class="hidden lg:block lg:col-span-3">

          </aside>

        </div>
      </div>
    </div>


</template>

<style scoped lang="scss">

</style>
