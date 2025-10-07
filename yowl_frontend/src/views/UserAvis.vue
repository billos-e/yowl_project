<script setup>
import { useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';
import { onMounted, reactive, watch, ref } from 'vue';
import AvisListforUser from "../components/Avis/avisListforUser.vue";

const store = useUsersStore();
const router = useRouter();
const sidebarOpen = ref(false);

let user = reactive({});
const stats = reactive({
  posts: 24,
  likes: 156,
  followers: 89
});

watch(
    () => store.currentUser,
    (newData) => {
      user = {...newData}
    },
    { immediate: true },
)

if (!store.currentUser) router.push({ name: 'Login' });

const addAvis = () => {
  router.push({ name: 'AddAvis' });
}
</script>

<template>
  <header class="bg-white border-b border-gray-200 py-4 px-6 lg:px-20 sticky top-0 z-40">
    <nav class="flex items-center justify-between">
      <div class="text-2xl font-bold text-purple-600">YOWL</div>

      <div class="hidden md:flex items-center gap-8">
        <router-link to="/" class="text-gray-700 hover:text-purple-600 font-medium transition">
          Home
        </router-link>
        <router-link :to="{ name: 'AllAvis' }" class="text-gray-700 hover:text-purple-600 font-medium transition">
          Tous les avis
        </router-link>
        <router-link :to="{name : 'AvisUser'}" class="text-purple-600 font-semibold border-b-2 border-purple-600 pb-1">
          Espace personnel
        </router-link>
      </div>

      <button @click="addAvis" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2.5 rounded-lg font-medium flex items-center gap-2 transition shadow-sm hover:shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        <span>Laisser un avis</span>
      </button>
    </nav>
  </header>

  <div class="min-h-screen bg-gray-50 flex">
    <div
        v-if="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"
    ></div>

    <aside
        :class="[
        'fixed lg:static inset-y-0 left-0 z-30 w-72 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full'
      ]"
    >
      <div class="flex flex-col h-full">
        <div class="px-6 py-6 border-b border-gray-200">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center shadow-lg">
              <span class="text-white font-bold text-2xl">
                {{ user.username?.charAt(0).toUpperCase() }}
              </span>
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-bold text-gray-900 text-lg truncate">{{ user.username }}</p>
              <p class="text-sm text-gray-500 truncate">{{ user.email }}</p>
            </div>
          </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
          <router-link
              :to="{name : 'AvisUser'}"
              class="flex items-center gap-3 px-4 py-3 text-purple-600 bg-purple-50 rounded-lg transition group font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Mon espace personnel</span>
          </router-link>

          <router-link
              :to="{name : 'EditUser'}"
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition group font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>Mon profil</span>
          </router-link>

          <router-link
              :to="{name : 'AllAvis'}"
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition group font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <span>Tous les avis</span>
          </router-link>
        </nav>

        <div class="px-4 py-4 border-t border-gray-200">
          <button
              @click="store.doLogout"
              class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span>Déconnexion</span>
          </button>
        </div>
      </div>
    </aside>

    <main class="flex-1 overflow-x-hidden">
      <header class="lg:hidden bg-white border-b border-gray-200 px-4 py-3 sticky top-0 z-10">
        <div class="flex items-center justify-between">
          <button
              @click="sidebarOpen = true"
              class="p-2 hover:bg-gray-100 rounded-lg transition"
          >
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
          <span class="font-bold text-gray-900">Mon Espace</span>
          <div class="w-10"></div>
        </div>
      </header>

      <div class="p-4 sm:p-6 lg:p-8 max-w-6xl mx-auto">
        <div class="mb-8">
          <h1 class="text-3xl font-bold text-gray-900 mb-6">Mon Espace Personnel</h1>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Posts</p>
                  <p class="text-3xl font-bold text-gray-900">{{ stats.posts }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Likes reçus</p>
                  <p class="text-3xl font-bold text-gray-900">{{ stats.likes }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Abonnés</p>
                  <p class="text-3xl font-bold text-gray-900">{{ stats.followers }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>

        <section>
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Mes Publications</h2>
            <button @click="addAvis" class="text-purple-600 hover:text-purple-700 font-medium flex items-center gap-2 transition">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              <span>Nouveau post</span>
            </button>
          </div>

          <AvisListforUser :id="user.id" />
        </section>
      </div>
    </main>
  </div>
</template>
