<script setup>
import { useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';
import { useAvisStore } from '../stores/Avis';
import { useFollowStore } from '../stores/Follow';
import { onMounted, reactive, watch, ref, computed } from 'vue';
import AvisListforUser from "../components/Avis/avisListforUser.vue";
import FollowersList from "../components/Follow/follower.vue";
import FollowingsList from "../components/Follow/followings.vue";
import FollowOrUnfollow from "../components/Follow/followOrUnfollow.vue";
import AppHeader from "../components/Layout/AppHeader.vue";

const store = useUsersStore();
const avisStore = useAvisStore();
const followStore = useFollowStore();
const router = useRouter();
const sidebarOpen = ref(false);
const activeView = ref('posts'); // 'posts', 'followers', 'following', 'users'

const updateUserInfos = async () => {
  if (!store.currentUser?.id) return;

  const id = store.currentUser.id;
  const ownPostsList = await avisStore.getAvisByUser(id);
  const ownFollower = await followStore.followers(id);
  const ownFollowing = await followStore.followings(id);

  stats.followers = ownFollower.length
  stats.following = ownFollowing.length
  stats.posts = ownPostsList.length

  console.log('Stats updated:', stats);
}

onMounted(() => {
  updateUserInfos();
});

let user = reactive({});
const stats = reactive({
  posts: 0,
  following: 0,
  followers: 0
});

const loadingUsers = ref(false);

watch(
    () => store.currentUser,
    (newData) => {
      user = {...newData}
      if (newData?.id) {
        updateUserInfos();
      }
    },
    { immediate: true },
)

const addAvis = () => {
  router.push({ name: 'AddAvis' });
}

if (!store.currentUser) router.push({ name: 'Login' });


const setActiveView = (view) => {
  activeView.value = view;
  sidebarOpen.value = false;
}

const allUsers = computed(() => {
  const usersList = store.usersList || [];
  console.log('All users from store:', usersList); // Debug
  console.log('Current user ID:', store.currentUser?.id); // Debug
  return usersList.filter(u => u.id !== store.currentUser?.id);
});

// Charger tous les utilisateurs
onMounted(async () => {
  await updateUserInfos();
  loadingUsers.value = true;
  try {
    await store.fetchAllUsers();
    console.log('Users loaded:', store.usersList); // Debug
  } catch (error) {
    console.error('Error loading users:', error);
  } finally {
    loadingUsers.value = false;
  }
});
</script>

<template>
  <AppHeader activeRoute="AvisUser" />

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
          <button
              @click="setActiveView('posts')"
              :class="[
                'w-full flex items-center gap-3 px-4 py-3 rounded-lg transition group font-medium',
                activeView === 'posts' ? 'text-purple-600 bg-purple-50' : 'text-gray-700 hover:bg-gray-100'
              ]"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Mes publications</span>
          </button>

          <button
              @click="setActiveView('followers')"
              :class="[
                'w-full flex items-center gap-3 px-4 py-3 rounded-lg transition group font-medium',
                activeView === 'followers' ? 'text-purple-600 bg-purple-50' : 'text-gray-700 hover:bg-gray-100'
              ]"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span>Mes abonnés</span>
            <span class="ml-auto text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ stats.followers }}</span>
          </button>

          <button
              @click="setActiveView('following')"
              :class="[
                'w-full flex items-center gap-3 px-4 py-3 rounded-lg transition group font-medium',
                activeView === 'following' ? 'text-purple-600 bg-purple-50' : 'text-gray-700 hover:bg-gray-100'
              ]"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <span>Mes abonnements</span>
            <span class="ml-auto text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ stats.following }}</span>
          </button>

          <div class="border-t border-gray-200 my-2"></div>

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
        <!-- En-tête avec statistiques -->
        <div v-if="activeView === 'posts'" class="mb-8">
          <h1 class="text-3xl font-bold text-gray-900 mb-6">Mon Espace Personnel</h1>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <!-- Posts -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition cursor-pointer" @click="setActiveView('posts')">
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

            <!-- Abonnés (Followers) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition cursor-pointer" @click="setActiveView('followers')">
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

            <!-- Suivis (Following) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition cursor-pointer" @click="setActiveView('following')">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Suivis</p>
                  <p class="text-3xl font-bold text-gray-900">{{ stats.following }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Vue: Mes Publications -->
        <section v-if="activeView === 'posts'">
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

        <!-- Vue: Mes Abonnés -->
        <section v-if="activeView === 'followers'">
          <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Mes Abonnés</h2>
            <p class="text-gray-600">{{ stats.followers }} personne(s) vous suit</p>
          </div>
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <FollowersList :profileId="user.id" />
          </div>
        </section>

        <!-- Vue: Mes Abonnements -->
        <section v-if="activeView === 'following'">
          <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Mes Abonnements</h2>
            <p class="text-gray-600">Vous suivez {{ stats.following }} personne(s)</p>
          </div>
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <FollowingsList :profileId="user.id" />
          </div>
        </section>

        <!-- Vue: Découvrir des utilisateurs -->
        <section v-if="activeView === 'users'">
          <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Découvrir des utilisateurs</h2>
            <p class="text-gray-600">Trouvez et suivez d'autres membres de la communauté</p>
          </div>
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="space-y-3">
              <!-- Loading -->
              <div v-if="loadingUsers" class="text-center py-8">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600 mx-auto"></div>
                <p class="text-gray-500 mt-3 text-sm">Chargement des utilisateurs...</p>
              </div>

              <!-- Empty state -->
              <div v-else-if="allUsers.length === 0" class="text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <p class="text-gray-500 font-medium">Aucun utilisateur trouvé</p>
                <p class="text-gray-400 text-sm mt-1">Total users: {{ store.usersList?.length || 0 }}</p>
              </div>

              <!-- Users list -->
              <div
                  v-else
                  v-for="u in allUsers"
                  :key="u.id"
                  class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition"
              >
                <div class="flex items-center gap-3">
                  <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center ring-2 ring-purple-100">
                    <span class="text-white font-semibold">
                      {{ u.username?.charAt(0).toUpperCase() || 'U' }}
                    </span>
                  </div>
                  <div>
                    <p class="font-semibold text-gray-900">{{ u.username }}</p>
                    <p class="text-sm text-gray-500">{{ u.email }}</p>
                  </div>
                </div>
                <FollowOrUnfollow :profileId="u.id" />
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>
  </div>
</template>