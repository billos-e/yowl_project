<script setup>
import { reactive, ref } from "vue";

import { useAvisStore } from "../../stores/Avis.js";

const store = useAvisStore()

const formData = reactive({
  content: '',
})

const props = defineProps({
  id: {
    type: String,
    required: true,
  },
})

const emit = defineEmits(['comment_created'])
const isFocused = ref(false);

const addComments = async () => {
  if (!formData.content || formData.content.trim() === '') {
    return
  }

  await store.createAvis({
    parent_id: props.id,
    content: formData.content,
  })

  formData.content = ''
  isFocused.value = false;

  emit("comment_created")
}

const cancelComment = () => {
  formData.content = '';
  isFocused.value = false;
  emit("comment_created");
}
</script>

<template>
  <div class="bg-white border border-gray-200 rounded-xl p-4">
    <form @submit.prevent="addComments">
      <div class="flex gap-3">

        <div class="flex-1">
          <textarea
              v-model="formData.content"
              @focus="isFocused = true"
              rows="3"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none transition text-base placeholder-gray-500"
              :placeholder="isFocused ? 'Écrivez votre commentaire...' : 'Ajouter un commentaire...'"
              required
          ></textarea>

          <div v-if="isFocused || formData.content" class="flex items-center justify-between mt-3">
            <p class="text-xs text-gray-500">
              {{ formData.content.length }} / 500
            </p>

            <div class="flex gap-2">
              <button
                  type="button"
                  @click="cancelComment"
                  class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-full font-medium text-sm transition"
              >
                Annuler
              </button>
              <button
                  type="submit"
                  :disabled="!formData.content.trim()"
                  class="px-5 py-2 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-medium rounded-full text-sm transition"
              >
                Commenter
              </button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>

<style scoped>
textarea:focus {
  outline: none;
}

button:active:not(:disabled) {
  transform: scale(0.97);
}
</style>