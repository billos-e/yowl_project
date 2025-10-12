<script setup>
import { ref, onMounted } from 'vue';
import { useAvisStore } from '../../stores/Avis';
import { useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';

const emit = defineEmits(['close']);
const avisStore = useAvisStore();
const router = useRouter();
const toast = useToast();

const avisList = ref([]);
const loading = ref(true);
const deletingId = ref(null);

onMounted(async () => {
  await loadAvis();
});

const loadAvis = async () => {
  loading.value = true;
  try {
    await avisStore.fetchAvis();
    avisList.value = avisStore.avisList || [];
    console.log('Avis loaded:', avisList.value);
  } catch (error) {
    console.error('Erreur chargement avis:', error);
    toast.error('Erreur lors du chargement des avis');
  } finally {
    loading.value = false;
  }
};

const goToAvis = (avisId) => {
  router.push({ name: 'AvisUnique', params: { id: avisId } });
  emit('close');
};

const deleteAvis = async (avisId) => {
  if (!confirm('Êtes-vous sûr de vouloir supprimer cet avis définitivement ?')) {
    return;
  }

  deletingId.value = avisId;

  try {
    await avisStore.deleteAvis(avisId);
    avisList.value = avisList.value.filter(a => a.id !== avisId);
    toast.success('Avis supprimé avec succès');
  } catch (error) {
    console.error('Erreur suppression avis:', error);
    toast.error('Erreur lors de la suppression');
  } finally {
    deletingId.value = null;
  }
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });
};

const truncateText = (text, maxLength = 80) => {
  if (!text) return '';
  return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Tous les avis</h2>
        <p class="text-gray-600 mt-1">Gérer tous les avis publiés sur la plateforme</p>
      </div>
      <button
        @click="emit('close')"
        class="p-2 hover:bg-gray-100 rounded-lg transition"
      >
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600"></div>
    </div>

    <div v-else-if="avisList.length === 0" class="bg-white rounded-xl border border-gray-200 shadow-sm">
      <div class="text-center py-12">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
        </svg>
        <p class="text-gray-500 font-medium">Aucun avis publié</p>
        <p class="text-gray-400 text-sm mt-1">Les avis apparaîtront ici</p>
      </div>
    </div>

    <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="hidden lg:block overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                Avis
              </th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                Auteur
              </th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                Site
              </th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                Date
              </th>
              <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr
              v-for="avis in avisList"
              :key="avis.id"
              class="hover:bg-gray-50 transition"
            >
              <td class="px-6 py-4">
                <div class="max-w-xs">
                  <p class="font-medium text-gray-900 truncate">
                    {{ avis.title || 'Sans titre' }}
                  </p>
                  <p class="text-sm text-gray-500 truncate">
                    {{ truncateText(avis.content, 60) }}
                  </p>
                </div>
              </td>

              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center shadow-sm">
                    <span class="text-white font-bold text-sm">
                      {{ avis.user?.username?.charAt(0).toUpperCase() }}
                    </span>
                  </div>
                  <div>
                    <p class="font-medium text-gray-900">{{ avis.user?.username }}</p>
                    <p class="text-sm text-gray-500">{{ avis.user?.email }}</p>
                  </div>
                </div>
              </td>

              <td class="px-6 py-4">
                <div class="max-w-xs">
                  <p class="font-medium text-gray-900 truncate">
                    {{ avis.site_title || 'Non spécifié' }}
                  </p>
                  <a
                    v-if="avis.site_url"
                    :href="avis.site_url"
                    target="_blank"
                    class="text-xs text-blue-600 hover:text-blue-800 truncate block"
                  >
                    {{ truncateText(avis.site_url, 40) }}
                  </a>
                </div>
              </td>

              <td class="px-6 py-4">
                <p class="text-sm text-gray-600">{{ formatDate(avis.created_at) }}</p>
              </td>

              <td class="px-6 py-4">
                <div class="flex items-center justify-center gap-3">
                  <button
                    @click="goToAvis(avis.id)"
                    class="group relative p-2 hover:bg-blue-50 rounded-lg transition"
                    title="Voir l'avis"
                  >
                    <svg class="w-5 h-5 text-gray-600 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 text-xs text-white bg-gray-900 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
                      Voir l'avis
                    </span>
                  </button>

                  <button
                    @click="deleteAvis(avis.id)"
                    :disabled="deletingId === avis.id"
                    class="group relative p-2 hover:bg-red-50 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed"
                    title="Supprimer l'avis"
                  >
                    <svg v-if="deletingId === avis.id" class="w-5 h-5 text-red-600 animate-spin" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg v-else class="w-5 h-5 text-gray-600 group-hover:text-red-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    <span class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 text-xs text-white bg-gray-900 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
                      Supprimer
                    </span>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="lg:hidden divide-y divide-gray-200">
        <div
          v-for="avis in avisList"
          :key="avis.id"
          class="p-4 hover:bg-gray-50 transition"
        >
          <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-500">{{ formatDate(avis.created_at) }}</span>
          </div>

          <div class="mb-3">
            <h3 class="font-medium text-gray-900 mb-1">
              {{ avis.title || 'Sans titre' }}
            </h3>
            <p class="text-sm text-gray-600 line-clamp-2 mb-2">
              {{ avis.content }}
            </p>
            <p class="text-xs text-blue-600" v-if="avis.site_title">
              {{ avis.site_title }}
            </p>
          </div>

          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center shadow-sm">
              <span class="text-white font-bold text-sm">
                {{ avis.user?.username?.charAt(0).toUpperCase() }}
              </span>
            </div>
            <div>
              <p class="font-medium text-gray-900 text-sm">{{ avis.user?.username }}</p>
              <p class="text-xs text-gray-500">{{ avis.user?.email }}</p>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <button
              @click="goToAvis(avis.id)"
              class="flex-1 flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
              Voir
            </button>

            <button
              @click="deleteAvis(avis.id)"
              :disabled="deletingId === avis.id"
              class="flex-1 flex items-center justify-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition disabled:opacity-50"
            >
              <svg v-if="deletingId === avis.id" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
              Supprimer
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="!loading && avisList.length > 0" class="bg-gray-50 rounded-lg p-4">
      <div class="flex items-center justify-between text-sm">
        <span class="text-gray-600">Total des avis</span>
        <span class="font-bold text-gray-900">{{ avisList.length }}</span>
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>