<script setup>

import {reactive} from "vue";

import {useAvisStore} from "../../stores/Avis.js";
import { useToast } from "vue-toastification";

const toast = useToast()


const store = useAvisStore()

const formData = reactive({

  title: '',

  site_url: '',

  content: ' ',

})

const emit = defineEmits(['avis-created'])

const addAvis = async () => {

  if (!formData.title || formData.title.trim() === '' || !formData.site_url || formData.site_url.trim() === '' || !formData.content || formData.content.trim() === '') {

    toast.error('Vous ne pouvez pas créer un avis sans avoir remplir tout les champs !')
    return

  }

  await store.createAvis({

    title: formData.title,

    content: formData.content,

    site_url: formData.site_url,

  })

}

</script>

<template>

  <div class="min-h-screen bg-gray-900">

    <header class="bg-white py-4 px-6 lg:px-20">

      <nav class="flex items-center justify-between">

        <div class="text-2xl font-bold text-purple-600">E</div>

        <div class="hidden md:flex items-center gap-8">

          <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Home</a>

          <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Tout les avis</a>

          <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Espace personnel</a>

        </div>

        <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2.5 rounded-lg font-medium flex items-center gap-2">

          <span class="text-xl">+</span>
          <span>Laisser un avis</span>
        </button>
      </nav>
    </header>

    <main class="px-6 lg:px-20 py-12 lg:py-20 flex items-center justify-center">

      <div class="w-full max-w-2xl bg-white rounded-3xl px-8 lg:px-12 py-10 lg:py-12">

        <h1 class="text-3xl lg:text-4xl font-bold text-purple-600 mb-4">

          Nouveau commentaire

        </h1>

        <p class="text-gray-700 mb-8 leading-relaxed">

          Partagez votre avis sur n'importe quel contenu du web. Vos données vous appartiennent.

        </p>

        <form class="space-y-6" @submit.prevent="addAvis">

          <div>

            <label class="block text-black font-medium mb-2">

              Titre de l'avis <span class="text-purple-600">*</span>

            </label>

            <input
                v-model="formData.title"
                type="text"
                id="email" name="email"
                placeholder="Ex: Excellent article sur la décentralisation"
                class="w-full px-4 py-3 bg-[#E8F0FE] text-black rounded-xl placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500"
            >
          </div>

          <!-- Lien du contenu -->
          <div>
            <label class="block text-black font-medium mb-2">
              Lien du contenu <span class="text-purple-600">*</span>
            </label>
            <input
                v-model="formData.site_url"
                type="url"
                placeholder="https://example.com/article"
                class="w-full px-4 py-3 bg-[#E8F0FE] text-black rounded-xl placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500"
            >
            <p class="text-sm text-gray-600 mt-2">
              L'URL complète du contenu que vous commentez
            </p>
          </div>
          <div v-if="formData.site_url">
            <iframe
                :src="formData.site_url"
                class="w-full h-64 rounded-xl border"
                frameborder="0"
            ></iframe>
          </div>

          <!-- Votre commentaire -->
          <div>
            <label class="block text-black font-medium mb-2">
              Votre commentaire <span class="text-purple-600">*</span>
            </label>
            <textarea
                v-model="formData.content"
                rows="6"
                placeholder="Partagez votre point de vue, vos réflexions..."
                class="w-full px-4 py-3 bg-[#E8F0FE] text-black rounded-xl placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 resize-none"
            ></textarea>
            <p class="text-sm text-gray-600 mt-2">
              Minimum 10 caractères
            </p>
          </div>

          <button
              type="submit"
              class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-4 rounded-xl transition duration-200 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2"
          >
            Publier le commentaire
          </button>

          <div class="border-t border-gray-300 pt-6">
            <p class="text-center text-sm text-gray-600">
              En publiant, vous acceptez les
              <a href="#" class="text-purple-600 hover:underline font-medium">conditions d'utilisation</a>
            </p>
          </div>
        </form>
      </div>
    </main>
  </div>
</template>

<style scoped lang="scss">

</style>