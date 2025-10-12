<script setup>
import { ref, onMounted } from 'vue'
import { useAvisStore } from "../../stores/Avis.js"
import { useUsersStore } from "../../stores/User.js"
import commentUnique from "../Comments/commentUnique.vue"
import addComment from "../Comments/addComments.vue"
import { useRouter } from 'vue-router'
import ReportAvis from "../Report/ReportAvis.vue"

const props = defineProps({
  id: {
    type: String,
    required: true,
  },
})

const store = useAvisStore();
const userstore = useUsersStore();
const avisUnique = ref({})
const likeCount = ref(0);
const dislikeCount = ref(0);
const afficheLogin = ref(false);
const afficheCountComment = ref(false)
const openform = ref(false);
const editing = ref(false);
const editedContent = ref("");
const showMenu = ref(false);
const router = useRouter()


onMounted(async () => {
  avisUnique.value = await store.fetchSingleAvis(props.id)
  if (avisUnique.value.parent_id)  { await router.push({ name: 'AvisUnique', params: { id: avisUnique.value.parent_id } }); return }
  afficheLogin.value = true
  afficheCountComment.value = true
  console.log(`Avis ${avisUnique.value?.title} fetched`)
  const liketable = await store.getVotesByAvis(props.id)
  likeCount.value = liketable.like
  dislikeCount.value = liketable.dislike
})

const handleCreateComment = async () => {
  openform.value = false;
  avisUnique.value = await store.fetchSingleAvis(props.id)
}

const toggleDislike = async () => {
  const reset = await store.createVote(props.id, {
    'vote': 'dislike',
  })
  likeCount.value = reset.like
  dislikeCount.value = reset.dislike
}
const handleDeleteComment = async () => {
  avisUnique.value = await store.fetchSingleAvis(props.id)

}


const toggleliKe = async () => {
  const reset = await store.createVote(props.id, {
    'vote': 'like',
  })
  likeCount.value = reset.like
  dislikeCount.value = reset.dislike
};

const startEdit = () => {
  editing.value = true;
  editedContent.value = avisUnique.value.content;
  showMenu.value = false;
};

const saveEdit = async () => {
  const updated = await store.updateAvis(avisUnique.value.id, {
    content: editedContent.value,
  });
  avisUnique.value.content = updated.content;
  editing.value = false;
};

const cancelEdit = () => {
  editing.value = false;
  editedContent.value = "";
};

const deleteAvis = async () => {
  showMenu.value = false;
  if (confirm("Êtes-vous sûr de vouloir supprimer cet avis ?")) {
    await store.deleteAvis(avisUnique.value.id);
    router.push({ name: 'AllAvis'})

  }
};
</script>

<template>
  <div class="min-h-screen bg-gray-50">

    <main class="max-w-2xl mx-auto px-4 sm:px-6 py-6">

      <article class="bg-white border border-gray-200 rounded-xl overflow-hidden mb-4">

        <div class="p-4 sm:p-6">
          <div class="flex gap-3">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-purple-500  rounded-full flex items-center justify-center">
                <span class="text-white font-semibold text-lg">
                  {{ avisUnique.user?.username?.charAt(0).toUpperCase() || 'U' }}
                </span>
              </div>
            </div>

            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between">
                <div>
                  <router-link :to="{ name: 'ShowUser', params: { id: avisUnique.user?.id } }">
                    <p v-if="afficheLogin && avisUnique.user" class="font-bold text-gray-900 text-base hover:underline cursor-pointer">
                      {{ avisUnique.user.username }}
                    </p>
                  </router-link>
                  <p class="text-sm text-gray-500">
                    {{ new Date(avisUnique.created_at).toLocaleDateString('fr-FR', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                  }) }}
                  </p>
                </div>

                <div class="relative">
                  <button
                      @click="showMenu = !showMenu" v-if="userstore.currentUser?.id ===avisUnique.user?.id"
                      class="p-2 hover:bg-purple-50 rounded-full transition"
                      @blur="setTimeout(() => showMenu = false, 200)"
                  >
                    <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                    </svg>
                  </button>

                  <div v-if="showMenu" class="absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-xl border border-gray-200 py-1 z-10">
                    <button 
                        @click="startEdit"
                        class="w-full px-4 py-2.5 text-left text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-3"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                      <span>Modifier</span>
                    </button>
                    <button
                        @click="deleteAvis" 
                        class="w-full px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50 flex items-center gap-3"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                      <span>Supprimer</span>
                    </button>
                  </div>
                </div>
              </div>

              <h1 v-if="avisUnique.title" class="text-xl font-bold text-gray-900 mt-3 mb-2">
                {{ avisUnique.title }}
              </h1>

              <div v-if="!editing" class="text-gray-900 text-base leading-relaxed mb-3">
                <p>{{ avisUnique.content }}</p>
              </div>

              <div v-else class="mb-3">
                <textarea
                    v-model="editedContent"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none text-base"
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

              <a v-if="avisUnique.site_url" :href="avisUnique.site_url" target="_blank" class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-700 text-sm font-medium mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>Voir le contenu commenté</span>
              </a>
            </div>
          </div>
        </div>

        <div v-if="avisUnique.site_image" class="border-t border-b border-gray-200">
          <img :src="avisUnique.site_image" alt="Image du site" class="w-full object-cover max-h-96">
        </div>

        <div class="px-4 sm:px-6 py-3 border-t border-gray-200">
          <div class="flex items-center gap-4 text-sm text-gray-500 mb-3">
            <span>{{ likeCount }} 👍</span>
            <span>{{ dislikeCount }} 👎</span>
            <span>{{ avisUnique.replies?.length || 0 }} commentaires</span>
          </div>

          <div class="flex items-center justify-around border-t border-gray-200 pt-2">
            <button
                @click="toggleliKe"
                class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100 rounded-lg transition flex-1 justify-center"
                :class="{ 'text-purple-600': likeCount > 0 }"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
              </svg>
              <span class="font-medium text-sm">J'aime</span>
            </button>

            <button
                @click="toggleDislike"
                class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100 rounded-lg transition flex-1 justify-center"
                :class="{ 'text-red-600': dislikeCount > 0 }"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5" />
              </svg>
              <span class="font-medium text-sm">Dislike</span>
            </button>


            <ReportAvis :id="avisUnique.id" v-if="userstore.currentUser?.id !== avisUnique.user?.id" />
            <button
                @click="openform = !openform"
                class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100 rounded-lg transition flex-1 justify-center"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
              <span class="font-medium text-sm">Commenter</span>
            </button>
          </div>
        </div>
      </article>

      <div v-if="openform" class="mb-4">
        <addComment
            :id="avisUnique.id"
            @comment_created="handleCreateComment"
        />
      </div>

      <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">
          Commentaires ({{ avisUnique.replies?.length || 0 }})
        </h2>

        <div v-if="avisUnique.replies && avisUnique.replies.length" class="space-y-6">
          <commentUnique
              v-for="reply in avisUnique.replies"
              :key="reply.id"
              :comment="reply"
              :depth="0"
              @comment_created="handleCreateComment"
              @comment_deleted="handleDeleteComment"
              @comment_updated="handleCreateComment"

          />
        </div>

        <div v-else class="text-center py-8">
          <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
          <p class="text-gray-500 text-base mb-4">Aucun commentaire pour le moment</p>
          <button
              @click="openform = true"
              class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-full font-medium text-sm transition"
          >
            Soyez le premier à commenter
          </button>
        </div>
      </div>

    </main>
  </div>
</template>

<style scoped>

article {
  animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>