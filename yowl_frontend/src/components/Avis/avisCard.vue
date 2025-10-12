<script setup>
import { ref, onMounted} from 'vue'
import { useAvisStore } from "../../stores/Avis.js"
import { useReportStore} from "../../stores/Report.js";
import { useUsersStore} from "../../stores/User.js";
import { useToast } from 'vue-toastification'

const userstore = useUsersStore();
const store = useAvisStore();

const editing = ref(false);
const editedContent = ref("");

const props = defineProps({
  avis: {
    type: Object,
    required: true,
  },
})

const likeCount = ref(0);
const dislikeCount = ref(0);
const linkPreview = ref({
  image: null,
  title: null,
  description: null,
  loading: true,
  error: false
});

onMounted(async () => {
  const liketable = await store.getVotesByAvis(props.avis.id)
  likeCount.value = liketable.like
  dislikeCount.value = liketable.dislike

  await fetchLinkPreview();

  try {
    hasReported.value = await reportStore.hasReported(props.avis.id)
  } catch (error) {
    console.error('Erreur vérification signalement:', error)
  }
})

const fetchLinkPreview = async () => {
  if (!props.avis.site_url) {
    linkPreview.value.loading = false;
    return;
  }

  try {
    const response = await fetch(`https://api.microlink.io?url=${encodeURIComponent(props.avis.site_url)}`);
    const data = await response.json();

    if (data.status === 'success' && data.data) {
      linkPreview.value.image = data.data.image?.url || data.data.logo?.url;
      linkPreview.value.title = data.data.title;
      linkPreview.value.description = data.data.description;
    }
  } catch (error) {
    console.error('[v0] Error fetching link preview:', error);
    linkPreview.value.error = true;
  } finally {
    linkPreview.value.loading = false;
  }
};

const toggleDislike = async () => {
  const reset = await store.createVote(props.avis.id, {
    'vote': 'dislike',
  })
  dislikeCount.value = reset.dislike
  likeCount.value = reset.like
};

const timeDiff = (date) => {
  const creatDate = new Date(date);
  const today = new Date();

  const diffInSeconds = Math.floor((today - creatDate) / 1000);

  if (diffInSeconds < 60) {
    return `Il y a ${diffInSeconds} seconde${diffInSeconds > 1 ? 's' : ''}`;
  } else if (diffInSeconds < (60*60)) {
    const minutes = Math.floor(diffInSeconds / 60);
    return `Il y a ${minutes} minute${minutes > 1 ? 's' : ''}`;
  } else if (diffInSeconds < (24*60*60)) {
    const hours = Math.floor(diffInSeconds / (60*60));
    return `Il y a ${hours} heure${hours > 1 ? 's' : ''}`;
  } else if (diffInSeconds < (30*24*60*60)) {
    const days = Math.floor(diffInSeconds / (24*60*60));
    return `Il y a ${days} jour${days > 1 ? 's' : ''}`;
  } else if (diffInSeconds < (12*30*24*60*60)) {
    const months = Math.floor(diffInSeconds / (30*24*60*60));
    return `Il y a ${months} mois`;
  } else {
    const years = Math.floor(diffInSeconds / (12*30*24*60*60));
    return `Il y a ${years} an${years > 1 ? 's' : ''}`;
  }
};

const toggleliKe = async () => {
  const reset = await store.createVote(props.avis.id, {
    'vote': 'like',
  })
  likeCount.value = reset.like
  dislikeCount.value = reset.dislike
};

const cancelEdit = () => {
  editing.value = false;
  editedContent.value = "";
};

const reportStore = useReportStore()
const toast = useToast()

const hasReported = ref(false)
const isReporting = ref(false)

const handleReport = async () => {
  if (hasReported.value) {
    toast.warning('Vous avez déjà signalé cet avis')
    return
  }

  isReporting.value = true
  try {
    await reportStore.reportAvis(props.avis.id)
    hasReported.value = true
    toast.success('Avis signalé avec succès')
  } catch (error) {
    toast.error('Erreur lors du signalement')
    console.log(error)
  } finally {
    isReporting.value = false
  }
}
</script>

<template>
  <article class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
    <div class="p-6">
      <div class="flex items-start gap-3 mb-4">
        <div class="relative w-10 h-10 overflow-hidden bg-gray-100 rounded-full dark:bg-gray-600">
          <svg class="absolute w-12 h-12 text-gray-400 -left-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
          </svg>
        </div>

        <div class="flex-1 min-w-0">
          <router-link
            :to="{ name: 'ShowUser', params: { id: avis.user?.id } }"
            class="flex items-center gap-2 mb-1"
          >
            <p class="font-bold text-gray-900">{{ avis.user.username }}</p>
            <span class="text-gray-400">·</span>
            <p class="text-sm text-gray-500">{{ timeDiff(avis.created_at) }}</p>
          </router-link>

          <router-link :to="{ name: 'AvisUnique', params: { id: avis?.id } }">
            <h3 class="font-bold text-lg text-gray-900 mb-2 text-balance leading-snug break-words">
              {{ avis.title }}
            </h3>
          </router-link>

          <div v-if="!editing" class="line-clamp-2 text-gray-900 text-base leading-relaxed mb-3">
            <p>{{ avis.content }}</p>
          </div>

          <div v-else class="mb-3">
            <textarea
              v-model="editedContent"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none text-gray-900"
              rows="6"
              placeholder="Modifier votre avis..."
            ></textarea>
            <div class="flex gap-2 mt-3">
              <button @click="saveEdit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-full font-medium text-sm transition">
                Enregistrer
              </button>
              <button @click="cancelEdit" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-full font-medium text-sm transition">
                Annuler
              </button>
            </div>
          </div>
        </div>
      </div>



        <div class="aspect-[2/1] bg-gradient-to-br from-purple-50 to-blue-50 relative overflow-hidden">
          <div v-if="linkPreview.loading" class="absolute inset-0 flex items-center justify-center">
            <svg class="w-8 h-8 text-purple-400 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>

          <img
            v-else-if="linkPreview.image && !linkPreview.error"
            :src="linkPreview.image"
            :alt="linkPreview.title || avis.site_title"
            class="w-full h-full object-cover"
            @error="linkPreview.error = true"
          />

          <div v-else class="absolute inset-0 flex items-center justify-center">
            <svg class="w-12 h-12 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
            </svg>
          </div>
        </div>

        <div class="p-4 bg-gray-50 border-t border-gray-100">
          <p class="font-semibold text-sm text-gray-900 mb-1 line-clamp-1 group-hover:text-purple-600 transition">
            {{ linkPreview.title || avis.site_title }}
          </p>
          <p v-if="linkPreview.description" class="text-xs text-gray-600 line-clamp-2 mb-2">
            {{ linkPreview.description }}
          </p>
          <p class="text-xs text-gray-500 truncate flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9-9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
            </svg>
            {{ avis.site_url }}
          </p>
        </div>


      <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
        <button
          @click="toggleliKe"
          class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-50 transition group flex-1 justify-center"
        >
          <svg class="w-5 h-5 text-gray-500 group-hover:text-green-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
          </svg>
          <span class="text-sm font-semibold text-gray-700 group-hover:text-green-600 transition">
            {{ likeCount }}
          </span>
        </button>

        <button
          @click="toggleDislike"
          class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-red-50 transition group flex-1 justify-center"
        >
          <svg class="w-5 h-5 text-gray-500 group-hover:text-red-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h-2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"></path>
          </svg>
          <span class="text-sm font-semibold text-gray-700 group-hover:text-red-600 transition">
            {{ dislikeCount }}
          </span>
        </button>

        <router-link
          class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-blue-50 transition group flex-1 justify-center"
          :to="{ name: 'AvisUnique', params: { id: avis?.id } }"
        >
          <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
          </svg>
          <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-600 transition">
            {{ avis.replies.length }}
          </span>
        </router-link>

        <button
          v-if="userstore.currentUser?.id !== avis.user?.id"
          @click="handleReport"
          :disabled="hasReported || isReporting"
          class="flex items-center gap-2 px-4 py-2 rounded-lg transition group flex-1 justify-center"
          :class="{
            'hover:bg-orange-50': !hasReported && !isReporting,
            'bg-gray-100 cursor-not-allowed': hasReported || isReporting
          }"
        >
          <svg v-if="isReporting" class="w-5 h-5 text-orange-500 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <svg v-else class="w-5 h-5 transition"
            :class="hasReported ? 'text-orange-600' : 'text-gray-500 group-hover:text-orange-600'"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path>
          </svg>
          <span v-if="hasReported" class="text-sm font-semibold text-orange-600">
            Signalé
          </span>
        </button>
      </div>
    </div>
  </article>
</template>

<style scoped lang="scss">
</style>