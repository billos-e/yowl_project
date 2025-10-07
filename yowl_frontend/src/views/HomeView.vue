<script setup>

import HelloWorld from '../components/HelloWorld.vue'
import authstor from '../api/auth.js'
import { reactive } from 'vue'
import {onMounted} from "vue";
import {useAvisStore} from "../stores/Avis.js";
import avisCard from "../components/Avis/avisCard.vue"

const store = useAvisStore();
const allAvis = reactive([])

onMounted(async () => {
  await store.fetchAvis();
})

const login = {
  // username: 'login',
  email:'josuetest@gmail.com',
  //   birthday: '1970-01-01',
  password:'12345678',
}


onMounted( async () => {
      // await store.createAvis(data)
      // await store.fetchAvis()
      // await store.updateAvis(1, data)
      // await store.deleteAvis(1)
      //  await store.fetchSingleAvis(2)
      // await authstor.login(login)


    }



)

</script>

<template>
  <div class="bg-gray-900 text-white min-h-screen">
    <header class="bg-white text-gray-900 py-4 px-6 lg:px-20">
      <nav class="flex items-center justify-between">
        <div class="text-2xl font-bold text-purple-600">YOWL</div>

        <div class="hidden md:flex items-center gap-8">
          <a href="" class="text-gray-700 hover:text-purple-600">Home</a>
          <!-- <a href="#" class="text-gray-700 hover:text-purple-600">Espace partenariat</a> -->
          <a href="allAvis" class="text-gray-700 hover:text-purple-600">Tous les avis</a>
          <!-- <a href="#" class="text-gray-700 hover:text-purple-600">Communauté</a> -->
           <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-full font-medium">
            <a href="login" >
            Se connecter
            </a>
          </button>
          <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-full font-medium">
            <a href="register" >
            S'inscrire
          </a>
            <!-- S'inscrire -->
          </button>
        </div>

        <button class="md:hidden text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </nav>
    </header>


    <section class="bg-white dark:bg-gray-900">
      <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
        <div class="mr-auto place-self-center lg:col-span-7">
          <h1 class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl dark:text-white">Le web a enfin
            son forum
            universel.</h1>
          <p class="max-w-2xl mb-6 font-light text-gray-500 lg:mb-8 md:text-lg lg:text-xl dark:text-gray-400">YOWL est la communauté où tu peux commenter n'importe quelle page web. Rejoins des millions de membres pour discuter, partager et découvrir le web autrement.</p>

          <a href="register" class="inline-flex items-center bg-purple-600 justify-center px-5 py-3 text-base font-medium text-center text-gray-900 border border-gray-300 rounded-lg hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800">
            S'inscrire
          </a>
          <div class="hidden lg:flex lg:gap-12 lg:mt-12">
            <div>
              <p class="text-4xl font-bold">800</p>
              <p class="text-gray-400 text-sm">Users actifs</p>
            </div>
            <div>
              <p class="text-4xl font-bold">550</p>
              <p class="text-gray-400 text-sm">Axis créer</p>
            </div>
          </div>
        </div>
        <div class=" lg:mt-0 lg:col-span-5 lg:flex">
          <img src="/boy.png" alt="mockup">
        </div>
      </div>
    </section>

    <section class="px-6 lg:px-20 py-12">
      <div class="max-w-4xl mx-auto bg-purple-600 rounded-3xl px-8 lg:px-16 py-12 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold mb-6">Le web est devenu silencieux.</h2>
        <p class="text-white/90 max-w-3xl mx-auto leading-relaxed">
          Les commentaires sont enfermés dans des réseaux sociaux. Tu quittez Twitter, tu perds la discussion.
          Tu quittes Reddit, le débat s'arrête. L'information est éparpillée et les communautés sont divisées.
        </p>
      </div>
    </section>

    <!-- QUelques commentaires -->
    <section class="px-6 lg:px-20 py-16">
      <div class="">
        <div class="text-center mb-16">
          <h2 class="text-3xl lg:text-4xl font-bold mb-4">Pourquoi choisir YOWL ?</h2>
          <p class="text-gray-400 max-w-2xl mx-auto">
            Une plateforme pensée pour rassembler les discussions dispersées sur le web et créer une vraie communauté universelle.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Feature 1 -->
          <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
            <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
              <span class="text-2xl">🌐</span>
            </div>
            <h3 class="text-2xl font-bold mb-4">Discussions universelles</h3>
            <p class="text-gray-400">
              Connecte n'importe quel contenu web à YOWL. Articles, vidéos, blogs - tout devient un espace de discussion ouvert et accessible à tous.
            </p>
          </div>

          <!-- Feature 2 -->
          <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
            <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
              <span class="text-2xl">💬</span>
            </div>
            <h3 class="text-2xl font-bold mb-4">Communauté engagée</h3>
            <p class="text-gray-400">
              Rejoins une communauté de penseurs, créateurs et curieux qui partagent leurs idées sans frontières ni limitations de plateforme.
            </p>
          </div>

          <!-- Feature 3 -->
          <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
            <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
              <span class="text-2xl">⚡</span>
            </div>
            <h3 class="text-2xl font-bold mb-4">Rapide et intuitif</h3>
            <p class="text-gray-400">
              En quelques clics, colle un lien et lance une conversation. Pas de compte à créer sur 10 plateformes différentes, tout est centralisé ici.
            </p>
          </div>

          <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
            <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
              <span class="text-2xl">⚡</span>
            </div>
            <h3 class="text-2xl font-bold mb-4">Rapide et intuitif</h3>
            <p class="text-gray-400">
              En quelques clics, colle un lien et lance une conversation. Pas de compte à créer sur 10 plateformes différentes, tout est centralisé ici.
            </p>
          </div>

          <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
            <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
              <span class="text-2xl">⚡</span>
            </div>
            <h3 class="text-2xl font-bold mb-4">Rapide et intuitif</h3>
            <p class="text-gray-400">
              En quelques clics, colle un lien et lance une conversation. Pas de compte à créer sur 10 plateformes différentes, tout est centralisé ici.
            </p>
          </div>

          <!-- Feature 4 -->
          <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
            <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
              <span class="text-2xl">🎯</span>
            </div>
            <h3 class="text-2xl font-bold mb-4">Gagne des points</h3>
            <p class="text-gray-400">
              Participe activement, crée du contenu de qualité et gagne des points. Plus tu contribues, plus tu deviens influent dans la communauté.
            </p>
          </div>
        </div>
      </div>
    </section>


    <section class="px-6 lg:px-20 py-16">

      <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">Quelques commentaires</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <avisCard v-for= "avis in store.avisList.slice(0, 8)" :key="avis.id" :avis="avis" />

      </div>

    </section>


    <!-- Temoignages-->

    <section class="px-6 lg:px-20 py-16">
      <div >

        <div class="text-center mb-16">
          <h2 class="text-3xl lg:text-4xl font-bold mb-4">Ce que disent nos utilisateurs</h2>
          <p class="text-gray-400 max-w-2xl mx-auto">
            Rejoins des milliers de personnes qui ont déjà transformé leur façon de discuter sur le web.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

          <div class="bg-gray-800 rounded-2xl p-8">
            <div class="flex gap-1 mb-4">
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              "YOWL a complètement changé ma façon d'interagir avec le contenu en ligne. Enfin une plateforme où les discussions ont du sens !"
            </p>
            <div class="flex items-center gap-3">
              <div>
                <p class="font-semibold">Marie Dubois</p>
                <p class="text-sm text-gray-400">Créatrice de contenu</p>
              </div>
            </div>
          </div>

          <div class="bg-gray-800 rounded-2xl p-8">
            <div class="flex gap-1 mb-4">
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              "Simple, efficace et universel. J'adore pouvoir discuter de n'importe quel article sans créer 50 comptes différents.YOWL c'est le gral"
            </p>
            <div class="flex items-center gap-3">
              <div>
                <p class="font-semibold">Thomas Koné</p>
                <p class="text-sm text-gray-400">Développeur web</p>
              </div>
            </div>
          </div>

          <div class="bg-gray-800 rounded-2xl p-8">
            <div class="flex gap-1 mb-4">
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              "La communauté est incroyable ! J'ai rencontré des personnes passionnantes et appris énormément grâce aux discussions."
            </p>
            <div class="flex items-center gap-3">
              <div>
                <p class="font-semibold">Sophie Martin</p>
                <p class="text-sm text-gray-400">Journaliste</p>
              </div>
            </div>
          </div>

          <div class="bg-gray-800 rounded-2xl p-8">
            <div class="flex gap-1 mb-4">
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
              <span class="text-yellow-400">★</span>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              "La communauté est incroyable ! J'ai rencontré des personnes passionnantes et appris énormément grâce aux discussions."
            </p>
            <div class="flex items-center gap-3">
              <div>
                <p class="font-semibold">Sophie Martin</p>
                <p class="text-sm text-gray-400">Journaliste</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>


    <section class="px-6 lg:px-20 py-16">
      <div class=" max-w-4xl mx-auto bg-purple-600 rounded-3xl px-8 lg:px-16 py-16 text-center">
        <p class="text-sm uppercase tracking-wider mb-4">NEWSLETTER</p>
        <h2 class="text-3xl lg:text-4xl font-bold mb-8">S' inscrire à notre Newsletter</h2>
        <div class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
          <input
              type="email"
              placeholder="Votre email"
              class="flex-1 px-6 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-800"
          >
          <button class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-3 rounded-lg font-medium whitespace-nowrap">
            S'inscrire
          </button>
        </div>
      </div>
    </section>


    <footer class="px-6 lg:px-20 py-12 border-t border-gray-800">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <div>
          <h3 class="font-bold text-lg mb-4">YOWL</h3>
          <p class="text-gray-400 text-sm mb-6">
            YOWL est la communauté où tu peux commenter n'importe quelle page web. Rejoins des millions de membres pour discuter, partager et découvrir le web autrement.
          </p>
          <div class="flex gap-3">
            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer">
              <span class="text-sm">f</span>
            </div>
            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer">
              <span class="text-sm">in</span>
            </div>
            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer">
              <span class="text-sm">ig</span>
            </div>
            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer">
              <span class="text-sm">tw</span>
            </div>
            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer">
              <span class="text-sm">yt</span>
            </div>
          </div>
        </div>

        <div>
          <h3 class="font-bold text-lg mb-4">Contact</h3>
          <ul class="space-y-3 text-sm text-gray-400">
            <li class="flex items-center gap-2">
              <span>Cotonou, Bénin</span>
            </li>
            <li class="flex items-center gap-2">
              <span>contact@yowl.com</span>
            </li>
            <li class="flex items-center gap-2">
              <span>+6753 2365 3652</span>
            </li>

          </ul>
        </div>

        <div>
          <h3 class="font-bold text-lg mb-4">Liens utiles</h3>
          <ul class="space-y-3 text-sm text-gray-400">
            <li><a href="" class="hover:text-purple-600">Accueil</a></li>
            <li><a href="register" class="hover:text-purple-600">S'inscrire</a></li>
            <li><a href="login" class="hover:text-purple-600">Se connecter</a></li>

          </ul>
        </div>

        <div>
          <h3 class="font-bold text-lg mb-4">Support</h3>
          <ul class="space-y-3 text-sm text-gray-400">
            <li><a href="#" class="hover:text-purple-600">FAQ</a></li>
            <li><a href="#" class="hover:text-purple-600">Contact</a></li>
            <li><a href="#" class="hover:text-purple-600">Politique de confidentialité</a></li>
          </ul>
        </div>
      </div>

      <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-400">
        <p>Copyright © 2025 YOWL. Tous droits réservés</p>
      </div>
    </footer>
  </div>







</template>



<style scoped lang="scss">

</style>