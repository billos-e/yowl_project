<script setup>
import { useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';
import { useAvisStore } from '../stores/Avis';
import UsersList from "../components/Users/UsersList.vue"
import AvisList from "../components/Avis/AvisList.vue"
import ReportsList from "../components/Report/ReportsList.vue"
import AppHeader from "../components/Layout/AppHeader.vue";
import { reactive, ref, watch, onMounted } from 'vue';
import {useReportStore} from "../stores/Report.js";

const router = useRouter();
const store = useUsersStore();
const avisStore = useAvisStore();
const reportStore = useReportStore();
const show = ref(null);
const sidebarOpen = ref(false);
const allAvis=ref([]);
const allReport = ref([]);

if (store.currentUser.is_admin !== 1) router.push({ name: 'AvisUser' });

let admin = reactive({});

const adminStats = reactive({
  totalUsers: 0,
  totalAvis: 0,
  totalSites: 0,
  totalLikes: 0
});

const showList = () => {
  show.value = 'usersList';
}

const showAvisList = () => {
  show.value = 'avisList';
}

const showReports = () => {
  show.value = 'reportsList';
}

const hideList = () => {
  show.value = null;
}

const updateAdminStats = async () => {
  await store.fetchAllUsers();
  adminStats.totalUsers = store.users?.length || 0;

  await avisStore.fetchAvis();
  const avisList = avisStore.avisList || [];
  allAvis.value = avisList;
  adminStats.totalAvis = avisList.length;

  allReport.value = await reportStore.fetchReports()
  console.log(allReport.value)
  const titres = avisStore.avisList.map(item => item.site_title)
  const titresUniques = new Set(titres)
  const site_name = [...titresUniques]

  adminStats.totalSites = site_name.length

  adminStats.totalLikes = await avisStore.fetchAllVotes()

  console.log('Admin stats updated:', adminStats);
}

watch(
    () => store.currentUser,
    (newData) => {
      admin = {...newData}
    },
    { immediate: true },
)

onMounted(async () => {
  await updateAdminStats();
});
</script>

<template>
  <AppHeader activeRoute="Admin" />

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
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center shadow-sm">
              <span class="text-white font-bold text-xl">Y</span>
            </div>
            <span class="text-xl font-bold text-gray-900">YOWL Admin</span>
          </div>
        </div>

        <div class="px-6 py-5 border-b border-gray-200">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center shadow-lg">
              <span class="text-white font-bold text-xl">
                {{ admin.username?.charAt(0).toUpperCase() }}
              </span>
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-bold text-gray-900 text-base truncate">{{ admin.username }}</p>
              <p class="text-sm text-purple-600 font-medium">Administrateur</p>
            </div>
          </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
          <router-link
              :to="{ name: 'Admin' }"
              class="flex items-center gap-3 px-4 py-3 text-purple-600 bg-purple-50 rounded-lg transition group font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Dashboard</span>
          </router-link>

          <button
              @click="showAvisList"
              class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
            <span>Tous les avis</span>
          </button>

          <button
              @click="showReports"
              class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <span>Avis signalés</span>
            <span v-if="allReport.length > 0" class="ml-auto bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
              {{ allReport.length }}
            </span>
          </button>

          <button
              @click="showList"
              class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span>Tous les utilisateurs</span>
          </button>

          <router-link
              :to="{ name: 'EditUser' }"
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>Mon compte</span>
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
          <span class="font-bold text-gray-900">YOWL Admin</span>
          <div class="w-10"></div>
        </div>
      </header>

      <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">
        <div v-if="!show" class="space-y-8">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
              Tableau de bord
            </h1>
            <p class="text-gray-600">Bienvenue, {{ admin.username }}</p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Utilisateurs</p>
                  <p class="text-3xl font-bold text-gray-900">{{ adminStats.totalUsers }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Avis publiés</p>
                  <p class="text-3xl font-bold text-gray-900">{{ adminStats.totalAvis }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Sites évalués</p>
                  <p class="text-3xl font-bold text-gray-900">{{ adminStats.totalSites }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600 mb-1">Nombre de réactions</p>
                  <p class="text-3xl font-bold text-gray-900">{{ adminStats.totalLikes }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-orange-600 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h.01M8.99 9H9m12 3a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM6.6 13a5.5 5.5 0 0 0 10.81 0H6.6Z"/>
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-5 border-b border-gray-200">
              <h2 class="text-xl font-bold text-gray-900">Activité récente</h2>
            </div>
            <div class="p-6">
              <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <p class="text-gray-500 font-medium">Aucune activité récente</p>
                <p class="text-gray-400 text-sm mt-1">Les activités apparaîtront ici</p>
              </div>
            </div>
          </div>
        </div>

        <UsersList v-if="show==='usersList'" @close="hideList"/>
        <AvisList v-if="show==='avisList'" @close="hideList"/>
        <ReportsList v-if="show==='reportsList'" @close="hideList"/>
      </div>
    </main>
  </div>
</template>