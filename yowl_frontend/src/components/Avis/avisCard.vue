<script setup>
 import { ref } from 'vue'
 import {onMounted} from "vue";
 import { useAvisStore } from "../../stores/Avis.js"
 import editAvis from "./editAvis.vue"
import { ref } from 'vue'

import {onMounted} from "vue";

import { useAvisStore } from "../../stores/Avis.js"

const props = defineProps({

  avis: {

    type: Object,

    required: true,

  },

})

const emit = defineEmits(['edit', 'delete'])

const store = useAvisStore();

const likeCount = ref(0);

const dislikeCount = ref(0);

onMounted(async () => {

  const liketable= await store.getVotesByAvis(props.avis.id)

  likeCount.value=liketable.like

  dislikeCount.value=liketable.dislike

})

const toggleDislike = async  () => {

  const reset= await store.createVote(props.avis.id,

      {

        'vote': 'dislike',

      })

  dislikeCount.value = reset.dislike

  likeCount.value = reset.like

};

const toggleliKe = async  () => {

  const reset= await store.createVote(props.avis.id,

      {

        'vote': 'like',

      })

  likeCount.value = reset.like

  dislikeCount.value = reset.dislike

};

const handleEdit = () => {

  emit('edit', props.avis)

}

const handleDelete = () => {

  emit('delete', props.avis.id)

}

</script>

<template>

  <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition border border-gray-200 relative">

    <div class="absolute top-4 right-4 flex items-center gap-2">

      <button
          @click="handleEdit"
          class="w-8 h-8 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center transition"
          title="Modifier"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
      </button>

      <button
          @click="handleDelete"
          class="w-8 h-8 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg flex items-center justify-center transition"
          title="Supprimer"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
        </svg>
      </button>

    </div>

    <div class="p-6">

      <div class="flex items-center gap-3 mb-4">

        <div class="w-10 h-10 bg-purple-600 rounded-full"></div>

        <div class="flex-1">

          <p class="font-semibold text-gray-900">{{ avis.user.username }}</p>

          <p class="text-xs text-gray-500">Il y a 2 heures</p>

        </div>

      </div>


      <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-1">

        {{ avis.title }}

      </h3>

      <p class="text-gray-600 text-sm mb-4 line-clamp-3">

        {{ avis.content }}

      </p>

      <div class="text-xs text-gray-700 font-medium mb-2 line-clamp-1">

        {{ avis.site_title }}

      </div>

      <a :href="avis.site_url" target="_blank" class="text-xs text-purple-600 hover:underline mb-4 block truncate">

        🔗 {{ avis.site_url }}

      </a>

      <!-- Stats -->
      <div class="flex items-center gap-4 pt-4 border-t border-gray-100">

        <div class="flex items-center gap-1 text-gray-600">

          <span>👍</span>

          <span class="text-sm font-medium">{{ likeCount }}</span>

        </div>

        <div class="flex items-center gap-1 text-gray-600">

          <span>👎</span>

          <span class="text-sm font-medium">{{ dislikeCount }}</span>

        </div>

        <div class="flex items-center gap-1 text-gray-600">

          <span>💬</span>
          <span class="text-sm font-medium">{{ avis.replies.length }}</span>
        </div>
      </div>

      <div class="flex items-center gap-2 mt-4">
        <button
            @click="toggleliKe"
            class="flex-1 px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-600 rounded-lg text-sm font-medium transition"
        >
          👍 Like
        </button>

        <button
            @click="toggleDislike"
            class="flex-1 px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-600 rounded-lg text-sm font-medium transition"
        >
          👎 Dislike
        </button>

  <button>
    Modifier
  </button>

  <button>
    Supprimer
  </button>

  <editAvis
      :formData="props.avis"
  />
      </div>
    </div>
  </div>
</template>

<style scoped lang="scss">

</style>
