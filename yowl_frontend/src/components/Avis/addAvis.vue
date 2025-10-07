<script setup>

import { ArrowLeft, Link2, FileText, Send } from 'lucide-vue-next';
import { useRouter } from 'vue-router';

import {reactive} from "vue";

import {useAvisStore} from "../../stores/Avis.js";
import { useToast } from "vue-toastification";

const toast = useToast()


const router = useRouter();
const store = useAvisStore();

const formData = reactive({
  title: '',
  site_url: '',
  content: '',
});

const emit = defineEmits(['avis-created']);

const addAvis = async () => {

  if (!formData.title || formData.title.trim() === '' || !formData.site_url || formData.site_url.trim() === '' || !formData.content || formData.content.trim() === '') {

    toast.error('Vous ne pouvez pas créer un avis sans avoir remplir tout les champs !')
    return

  }

  await store.createAvis({

    title: formData.title,

    content: formData.content,

    site_url: formData.site_url,


  });
  toast.success('Felicitation! Votre avis est en ligne ')
  router.push('/allAvis');

}
const goBack = () => {
  router.back()
}

</script>

<template>
  <div class="min-h-screen bg-gray-50">

    <header class="bg-white py-4 px-6 lg:px-20">

      <nav class="flex items-center justify-between">

        <div class="text-2xl font-bold text-purple-600">YOWL</div>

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

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-6 border-b border-gray-100">
          <h2 class="text-2xl font-bold text-gray-900 mb-2">
            Partagez votre avis
          </h2>
          <p class="text-gray-600 leading-relaxed">
            Commentez n'importe quel contenu du web et partagez votre point de vue avec la communauté.
          </p>
        </div>

        <form @submit.prevent="addAvis" class="px-6 py-6 space-y-6">
          <div>
            <label for="title" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
              <FileText :size="16" class="text-purple-600" />
              Titre de l'avis
              <span class="text-red-500">*</span>
            </label>

            <input
                v-model="formData.title"
                type="text"
                id="email" name="email"
                placeholder="Ex: Excellent article sur la décentralisation"
                class="w-full px-4 py-3 bg-white border border-gray-300 text-gray-900 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                required
            >
          </div>

          <!-- Lien du contenu -->
          <div>
            <label for="url" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-2">
              <Link2 :size="16" class="text-purple-600" />
              Lien du contenu
              <span class="text-red-500">*</span>
            </label>
            <input
                v-model="formData.site_url"
                type="url"
                id="url"
                placeholder="https://example.com/article"
                class="w-full px-4 py-3 bg-white border border-gray-300 text-gray-900 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                required
            >
            <p class="text-xs text-gray-500 mt-2">
              L'URL complète du contenu que vous souhaitez commenter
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
            <label for="content" class="flex items-center justify-between text-sm font-medium text-gray-700 mb-2">
              <span class="flex items-center gap-2">
                <FileText :size="16" class="text-purple-600" />
                Votre commentaire
                <span class="text-red-500">*</span>
              </span>
              <span class="text-xs text-gray-500">
                {{ formData.content.length }} caractères
              </span>
            </label>
            <textarea
                v-model="formData.content"
                id="content"
                rows="8"
                placeholder="Partagez votre point de vue, vos réflexions, votre analyse..."
                class="w-full px-4 py-3 bg-white border border-gray-300 text-gray-900 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all resize-none"
                required
            ></textarea>
            <p class="text-xs text-gray-500 mt-2">
              Minimum 10 caractères pour publier votre avis
            </p>
          </div>

          <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button
                type="button"
                @click="goBack"
                class="flex-1 px-6 py-3 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
            >
              Annuler
            </button>
            <button
                type="submit"
                class="flex-1 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 flex items-center justify-center gap-2"
            >
              <Send :size="18" />
              <span>Publier l'avis</span>
            </button>
          </div>
        </form>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
          <p class="text-center text-xs text-gray-600">
            En publiant, vous acceptez les
            <a href="#" class="text-purple-600 hover:text-purple-700 font-medium hover:underline">conditions d'utilisation</a>
            et la
            <a href="#" class="text-purple-600 hover:text-purple-700 font-medium hover:underline">politique de confidentialité</a>
          </p>
        </div>
      </div>

    </main>
  </div>
</template>

<style scoped lang="scss">

</style>
