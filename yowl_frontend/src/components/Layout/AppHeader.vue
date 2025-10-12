<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useUsersStore } from '../../stores/User';
import { Menu, X, Plus, User, LogOut, Home, MessageSquare, Users } from 'lucide-vue-next';

const router = useRouter();
const userStore = useUsersStore();
const props = defineProps({
  activeRoute: {
    type: String,
    default: ''
  }
});

const mobileMenuOpen = ref(false);
const userMenuOpen = ref(false);

const isLoggedIn = computed(() => !!userStore.currentUser);

const getUserInitial = computed(() => {
  return userStore.currentUser?.username?.charAt(0).toUpperCase() || 'U';
});

const navigateTo = (routeName) => {
  router.push({ name: routeName });
  mobileMenuOpen.value = false;
  userMenuOpen.value = false;
  console.log(props.activeRoute);
};

const logout = async () => {
  userMenuOpen.value = false;
  await userStore.doLogout();
  router.push({ name: 'Login' });
};

const closeMobileMenu = () => {
  mobileMenuOpen.value = false;
};

// Fermer le menu utilisateur lors d'un clic à l'extérieur
const handleClickOutside = (event) => {
  const userMenu = document.querySelector('.user-menu-dropdown');
  const userMenuButton = document.querySelector('.user-menu-button');

  if (userMenuOpen.value &&
      userMenu &&
      !userMenu.contains(event.target) &&
      userMenuButton &&
      !userMenuButton.contains(event.target)) {
    userMenuOpen.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
  <header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <router-link to="/" class="flex items-center gap-2 group">
          <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center shadow-sm group-hover:shadow-md transition">
            <span class="text-white font-bold text-lg">Y</span>
          </div>
          <span class="text-2xl font-bold text-purple-600">YOWL</span>
        </router-link>

        <div class="hidden md:flex items-center gap-8">
          <router-link
              to="/"
              :class="[
                'flex items-center gap-2 font-medium transition-colors',
                activeRoute === 'home'
                  ? 'text-purple-600'
                  : 'text-gray-700 hover:text-purple-600'
              ]"
          >
            <Home :size="18" />
            <span>Accueil</span>
          </router-link>

          <router-link
              :to="{ name: 'AllAvis' }"
              :class="[
                'flex items-center gap-2 font-medium transition-colors',
                activeRoute === 'AllAvis'
                  ? 'text-purple-600'
                  : 'text-gray-700 hover:text-purple-600'
              ]"
          >
            <MessageSquare :size="18" />
            <span>Tous les avis</span>
          </router-link>

          <router-link
              v-if="isLoggedIn"
              :to="{ name: 'AvisUser' }"
              :class="[
                'flex items-center gap-2 font-medium transition-colors',
                activeRoute === 'AvisUser'
                  ? 'text-purple-600'
                  : 'text-gray-700 hover:text-purple-600'
              ]"
          >
            <User :size="18" />
            <span>Mon espace</span>
          </router-link>

          <router-link
              v-if="isLoggedIn"
              :to="{ name: 'AllUser' }"
              :class="[
                'flex items-center gap-2 font-medium transition-colors',
                activeRoute === 'AllUser'
                  ? 'text-purple-600'
                  : 'text-gray-700 hover:text-purple-600'
              ]"
          >
            <Users :size="18" />
            <span>Utilisateurs</span>
          </router-link>
        </div>

        <div class="flex items-center gap-4">
          <div v-if="isLoggedIn" class="flex items-center gap-4">
            <button
                @click="navigateTo('AddAvis')"
                class="hidden sm:flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition shadow-sm hover:shadow-md"
            >
              <Plus :size="18" />
              <span>Laisser un avis</span>
            </button>

            <div class="relative">
              <button
                  @click.stop="userMenuOpen = !userMenuOpen"
                  class="user-menu-button flex items-center gap-2 p-1.5 rounded-lg hover:bg-gray-100 transition"
              >
                <div class="w-9 h-9 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center shadow-sm">
                  <span class="text-white font-semibold text-sm">{{ getUserInitial }}</span>
                </div>
              </button>

              <div
                  v-if="userMenuOpen"
                  class="user-menu-dropdown absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-2"
              >
                <div class="px-4 py-3 border-b border-gray-100">
                  <p class="text-sm font-semibold text-gray-900">{{ userStore.currentUser?.username }}</p>
                  <p class="text-xs text-gray-500 truncate">{{ userStore.currentUser?.email }}</p>
                </div>
                <div v-if="userStore.currentUser?.is_admin === 1">
                  <router-link to="/admin"

                      class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-black hover:bg-red-50 transition"
                  >
                    <User :size="16" />
                    <span>Mon espace Admin</span>
                  </router-link>
                </div>

                <button
                    @click.stop="logout"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition"
                >
                  <LogOut :size="16" />
                  <span>Déconnexion</span>
                </button>
              </div>
            </div>
          </div>

          <div v-else class="flex items-center gap-4">
            <router-link :to="{ name: 'Login' }"
                         class="hidden sm:block text-gray-700 hover:text-purple-600 font-medium transition"
            >
              Se connecter
            </router-link>
            <router-link :to="{ name: 'Register' }"
                         class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition shadow-sm hover:shadow-md"
            >
              S'inscrire
            </router-link>
          </div>

          <button
              @click="mobileMenuOpen = !mobileMenuOpen"
              class="md:hidden p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition"
          >
            <Menu v-if="!mobileMenuOpen" :size="24" />
            <X v-else :size="24" />
          </button>
        </div>
      </div>

      <div v-if="mobileMenuOpen" class="md:hidden border-t border-gray-200 py-4">
        <div class="space-y-1">
          <router-link
              to="/"
              @click="closeMobileMenu"
              :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition',
                activeRoute === 'home'
                  ? 'text-purple-600 bg-purple-50'
                  : 'text-gray-700 hover:bg-gray-50'
              ]"
          >
            <Home :size="20" />
            <span>Accueil</span>
          </router-link>

          <router-link
              :to="{ name: 'AllAvis' }"
              @click="closeMobileMenu"
              :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition',
                activeRoute === 'AllAvis'
                  ? 'text-purple-600 bg-purple-50'
                  : 'text-gray-700 hover:bg-gray-50'
              ]"
          >
            <MessageSquare :size="20" />
            <span>Tous les avis</span>
          </router-link>

          <div v-if="isLoggedIn">
            <router-link
                :to="{ name: 'AvisUser' }"
                @click="closeMobileMenu"
                :class="[
                  'flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition',
                  activeRoute === 'AvisUser'
                    ? 'text-purple-600 bg-purple-50'
                    : 'text-gray-700 hover:bg-gray-50'
                ]"
            >
              <User :size="20" />
              <span>Mon espace</span>
            </router-link>

            <router-link
                :to="{ name: 'AllUser' }"
                @click="closeMobileMenu"
                :class="[
                  'flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition',
                  activeRoute === 'AllUser'
                    ? 'text-purple-600 bg-purple-50'
                    : 'text-gray-700 hover:bg-gray-50'
                ]"
            >
              <Users :size="20" />
              <span>Utilisateurs</span>
            </router-link>

            <button
                @click="navigateTo('AddAvis')"
                class="w-full flex items-center gap-3 px-4 py-3 text-purple-600 bg-purple-50 rounded-lg font-medium"
            >
              <Plus :size="20" />
              <span>Laisser un avis</span>
            </button>

            <div class="border-t border-gray-200 my-2"></div>



            <button
                @click="logout"
                class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg font-medium transition"
            >
              <LogOut :size="20" />
              <span>Déconnexion</span>
            </button>
          </div>

          <div v-else>
            <router-link :to="{ name: 'Login' }"
                         class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg font-medium transition"
            >
              Se connecter
            </router-link>
          </div>
        </div>
      </div>
    </nav>
  </header>
</template>

<style scoped>
/* Smooth transitions */
.transition {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}
</style>