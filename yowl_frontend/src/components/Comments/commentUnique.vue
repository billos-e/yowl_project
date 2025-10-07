<script setup>
import { ref, onMounted } from 'vue'
import { useAvisStore } from "../../stores/Avis.js"
import commentUnique from "./commentUnique.vue"
import addComment from "./addComments.vue"
import { useUsersStore } from "../../stores/User.js"

const props = defineProps({
  comment: {
    type: Object,
    required: true,
  },
  depth: {
    type: Number,
    default: 0
  }
})

const store = useAvisStore()
const userstore = useUsersStore();
const emit = defineEmits(["comment_updated", "comment_deleted", "comment_created"])
const openform = ref(false);
const editMode = ref(false);
const showReplies = ref(true);
const editedContent = ref(props.comment.content);
const likeCount = ref(0);
const dislikeCount = ref(0);
const showMenu = ref(false);

const maxDepth = 3;

onMounted(async () => {
  const liketable = await store.getVotesByAvis(props.comment.id)
  likeCount.value = liketable.like
  dislikeCount.value = liketable.dislike
})

const toggleDislike = async () => {
  const reset = await store.createVote(props.comment.id, {
    'vote': 'dislike',
  })
  dislikeCount.value = reset.dislike
  likeCount.value = reset.like
};

const toggleliKe = async () => {
  const reset = await store.createVote(props.comment.id, {
    'vote': 'like',
  })
  likeCount.value = reset.like
  dislikeCount.value = reset.dislike
};

const enableEdit = () => {
  editMode.value = true;
  editedContent.value = props.comment.content;
  showMenu.value = false;
}

const cancelEdit = () => {
  editMode.value = false;
}

const handleCreateComment = () => {
  openform.value = false;
  emit("comment_created")
}

const saveEdit = async () => {
  const updated = await store.updateAvis(props.comment.id, {
    content: editedContent.value
  });
  if (updated) {
    props.comment.content = editedContent.value
    emit("comment_updated", updated)
    editMode.value = false;
  }
}

const deleteComment = async () => {
  showMenu.value = false;
  if (confirm("Êtes-vous sûr de vouloir supprimer ce commentaire ?")) {
    const deleted = await store.deleteAvis(props.comment.id);
    if (deleted) {
      emit("comment_deleted", props.comment.id)
    }
  }
  await store.deleteAvis(props.comment.id);
  emit("comment_deleted")
  alert("Deleted");
}

const toggleReplies = () => {
  showReplies.value = !showReplies.value;
}
</script>

<template>
  <div class="comment-wrapper">
    <div class="flex gap-2 sm:gap-3">
      <div class="flex-shrink-0">
        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-purple-600 rounded-full flex items-center justify-center">
          <span class="text-white font-semibold text-xs sm:text-sm">
            {{ props.comment.user.username.charAt(0).toUpperCase() }}
          </span>
        </div>
      </div>

      <div class="flex-1 min-w-0">
        <div class="flex items-start justify-between gap-2 mb-1">
          <div class="flex items-center gap-2 flex-wrap">
            <router-link :to="{ name: 'ShowUser', params: { id: props.comment.user?.id } }">
              <span class="font-semibold text-gray-900 text-sm sm:text-base">
                {{ props.comment.user.username }}
              </span>
            </router-link>
            <span class="text-xs text-gray-500">
              {{ new Date(props.comment.created_at).toLocaleDateString('fr-FR', {
              day: 'numeric',
              month: 'short',
              year: props.depth === 0 ? 'numeric' : undefined
            }) }}
            </span>
          </div>

          <div class="relative">
            <button
                v-if="userstore.currentUser?.id === props.comment.user?.id"
                @click="showMenu = !showMenu"
                class="p-1 text-gray-400 hover:text-gray-600 rounded transition"
                @blur="setTimeout(() => showMenu = false, 200)"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
              </svg>
            </button>

            <div v-if="showMenu" class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-10">
              <button
                  @click="enableEdit"
                  class="w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2"
              >
                <span>✏️</span>
                <span>Modifier</span>
              </button>
              <button
                  @click="deleteComment"
                  class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 flex items-center gap-2"
              >
                <span>🗑️</span>
                <span>Supprimer</span>
              </button>
            </div>
          </div>
        </div>

        <div v-if="!editMode" class="mb-2">
          <p class="text-gray-800 text-sm sm:text-base leading-relaxed break-words">
            {{ props.comment.content }}
          </p>
        </div>

        <div v-else class="mb-2">
          <textarea
              v-model="editedContent"
              class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none"
              rows="3"
          ></textarea>
          <div class="flex gap-2 mt-2">
            <button
                @click="saveEdit"
                class="px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-md text-xs font-medium transition"
            >
              Enregistrer
            </button>
            <button
                @click="cancelEdit"
                class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-xs font-medium transition"
            >
              Annuler
            </button>
          </div>
        </div>

        <div class="flex items-center gap-3 sm:gap-4 text-xs sm:text-sm">
          <button
              @click="toggleliKe"
              class="flex items-center gap-1 text-gray-600 hover:text-purple-600 font-medium transition"
          >
            <span>👍</span>
            <span v-if="likeCount > 0">{{ likeCount }}</span>
          </button>

          <button
              @click="toggleDislike"
              class="flex items-center gap-1 text-gray-600 hover:text-red-600 font-medium transition"
          >
            <span>👎</span>
            <span v-if="dislikeCount > 0">{{ dislikeCount }}</span>
          </button>

          <button
              @click="openform = !openform"
              class="text-gray-600 hover:text-purple-600 font-medium transition"
          >
            {{ openform ? 'Annuler' : 'Répondre' }}
          </button>

          <button
              v-if="props.comment.replies && props.comment.replies.length > 0"
              @click="toggleReplies"
              class="text-purple-600 hover:text-purple-700 font-medium transition flex items-center gap-1"
          >
            <span>{{ showReplies ? '▼' : '▶' }}</span>
            <span>{{ props.comment.replies.length }} {{ props.comment.replies.length > 1 ? 'réponses' : 'réponse' }}</span>
          </button>
        </div>

        <div v-if="openform" class="mt-3">
          <addComment
              :id="props.comment.id"
              @comment_created="handleCreateComment"
          />
        </div>

        <div v-if="showReplies && props.comment.replies && props.comment.replies.length" class="mt-3 space-y-3">
          <commentUnique
              v-for="reply in props.comment.replies"
              :key="reply.id"
              :comment="reply"
              :depth="Math.min(props.depth + 1, maxDepth)"
              @comment_updated="$emit('comment_updated', $event)"
              @comment_deleted="$emit('comment_deleted', $event)"
              @comment_created="$emit('comment_created')"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.comment-wrapper {
  animation: fadeIn 0.2s ease-in;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(5px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 640px) {
  .comment-wrapper {
    font-size: 14px;
  }
}
</style>