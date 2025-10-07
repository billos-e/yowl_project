<script setup>
import { reactive,ref ,computed} from 'vue'
import {onMounted} from "vue";
import {useAvisStore} from "../stores/Avis.js";
import avisCard from "../components/Avis/avisCard.vue";
const store = useAvisStore();
const allAvis = reactive([])
const searchAvis=ref('es')
const site_name=ref([])
const selectedOption=ref('')
const selected=ref('')

onMounted(async () => {
   await store.fetchAvis(

  );
  // console.log(result)
})

const search = async () => {

  await store.fetchAvis(
      {

        search: searchAvis.value,
      }
  );
}


const doubleCount = ( async () => {


  await store.fetchAvis(
      {

        order: selectedOption.value ,
        by_title: selected.value,
      }
  );
})

const titres = store.avisList.map(item => item.site_title)
const titresUniques = new Set(titres)
site_name.value = [...titresUniques]

console.log(site_name.value)


</script>

<template>

  <div>
    <select v-model="selectedOption">
      <option disabled value="">Veuillez sélectionner une option</option>
      <option value="1">Ordonner par ordre alphabétique</option>
      <option value="2">Ordonner par ordre désalphabétique</option>
    </select>

    <select v-model="selected">
      <option disabled value="">Veuillez sélectionner une option</option>
      <option :value="name" v-for="name in site_name" > {{ name }} </option>

    </select>


    <button @click="doubleCount" >Tester</button>
  </div>
    <div class="min-h-screen bg-gray-50">

      <header class="bg-white border-b border-gray-200 py-4 px-6 lg:px-20 sticky top-0 z-50">
        <nav class="flex items-center justify-between">
          <div class="text-2xl font-bold text-purple-600">YOWL</div>

          <div class="hidden md:flex items-center gap-8">
            <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Home</a>
            <a href="#" class="text-purple-600 font-semibold">Tout les avis</a>
            <a href="#" class="text-gray-700 hover:text-purple-600 font-medium">Espace personnel</a>
          </div>

          <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2.5 rounded-lg font-medium flex items-center gap-2">
            <span class="text-xl">+</span>
            <span class="hidden sm:inline">Laisser un avis</span>
          </button>
        </nav>
      </header>

      <section class="bg-gradient-to-br from-purple-600 to-purple-800 text-white px-6 lg:px-20 py-16 lg:py-20">
        <div class="max-w-4xl mx-auto text-center">
          <h1 class="text-4xl lg:text-5xl font-bold mb-6">
            Découvrez tous les avis
          </h1>
          <p class="text-lg lg:text-xl text-white/90 mb-8 max-w-2xl mx-auto">
            Explorez les discussions et opinions partagées par la communauté YOWL sur le contenu web.
          </p>

          <div class="max-w-2xl mx-auto">
            <div class="relative">
              <input v-model="searchAvis"
                     @keyup.enter="search"
                     @blur="search"
                  type="text"
                  placeholder="Rechercher un avis..."
                  class="w-full px-6 py-4 pr-12 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-white shadow-lg"
              >
              <button class="absolute right-3 top-1/2 -translate-y-1/2 bg-purple-600 hover:bg-purple-700 text-white p-2.5 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </section>


      <section class="px-6 lg:px-20 py-12">
        <div class="max-w-6xl mx-auto">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <avisCard
                v-for= "avis in store.avisList" :key="avis.id"
                :avis="avis"
            />
          </div>

          <div class="flex justify-center items-center gap-2 mt-12">
            <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 disabled:opacity-50" disabled>
              Précédent
            </button>
            <button class="px-4 py-2 bg-purple-600 text-white rounded-lg font-medium">
              1
            </button>
            <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
              2
            </button>
            <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
              3
            </button>

            <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
              Suivant
            </button>
          </div>
        </div>
      </section>

    </div>


</template>

<style scoped lang="scss">

</style>