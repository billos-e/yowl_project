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
          <a href="#" class="text-gray-700 hover:text-purple-600">Home</a>
          <a href="#" class="text-gray-700 hover:text-purple-600">Espace partenariat</a>
          <a href="#" class="text-gray-700 hover:text-purple-600">Tous les axis</a>
          <a href="#" class="text-gray-700 hover:text-purple-600">Communauté</a>
          <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-full font-medium">
            S'inscrire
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

          <a href="#" class="inline-flex items-center bg-purple-600 justify-center px-5 py-3 text-base font-medium text-center text-gray-900 border border-gray-300 rounded-lg hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800">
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
            <li><a href="#" class="hover:text-purple-600">Accueil</a></li>
            <li><a href="#" class="hover:text-purple-600">S'inscrire</a></li>
            <li><a href="#" class="hover:text-purple-600">Se connecter</a></li>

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


  <div class="min-h-screen bg-gray-50 flex">
    <!-- Overlay mobile -->
    <div
        v-if="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"
    ></div>

    <!-- Sidebar -->
    <aside
        :class="[
        'fixed lg:static inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full'
      ]"
    >
      <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="px-6 py-5 border-b border-gray-200">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
              <span class="text-white font-bold text-xl">Y</span>
            </div>
            <span class="text-xl font-bold text-gray-900">YOWL Admin</span>
          </div>
        </div>

        <!-- Profil admin -->
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
              <span class="text-white font-semibold text-lg">
              </span>
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-gray-900 truncate"></p>
              <p class="text-xs text-purple-600 font-medium">Administrateur</p>
            </div>
          </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
          <router-link
              :to="{ name: 'Admin' }"
              class="flex items-center gap-3 px-3 py-2.5 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition group"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="font-medium">Dashboard</span>
          </router-link>

          <button
              class="w-full flex items-center gap-3 px-3 py-2.5 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
            <span class="font-medium">Tous les avis</span>
          </button>

          <button
              @click="showList"
              class="w-full flex items-center gap-3 px-3 py-2.5 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="font-medium">Tous les utilisateurs</span>
          </button>

          <router-link
              :to="{ name: 'EditUser' }"
              class="flex items-center gap-3 px-3 py-2.5 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="font-medium">Mon compte</span>
          </router-link>
        </nav>

        <!-- Déconnexion -->
        <div class="px-3 py-4 border-t border-gray-200">
          <button
              @click="store.doLogout"
              class="w-full flex items-center gap-3 px-3 py-2.5 text-red-600 hover:bg-red-50 rounded-lg transition font-medium"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span>Déconnexion</span>
          </button>
        </div>
      </div>
    </aside>

    <!-- Contenu principal -->
    <main class="flex-1 overflow-x-hidden">
      <!-- Header mobile -->
      <header class="lg:hidden bg-white border-b border-gray-200 px-4 py-3 sticky top-0 z-10">
        <div class="flex items-center justify-between">
          <button
              @click="sidebarOpen = true"
              class="p-2 hover:bg-gray-100 rounded-lg transition"
          >
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
          <span class="font-bold text-gray-900">YOWL Admin</span>
          <div class="w-10"></div>
        </div>
      </header>

      <!-- Contenu -->
      <div class="p-4 sm:p-6 lg:p-8">
        <!-- Dashboard par défaut -->
        <div v-if="!show" class="space-y-6">
          <!-- En-tête -->
          <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">
              Tableau de bord
            </h1>
            <p class="text-gray-600">Bienvenue, </p>
          </div>

          <!-- Statistiques -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Card 1 -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                  </svg>
                </div>
              </div>
              <p class="text-gray-600 text-sm mb-1">Utilisateurs</p>
              <p class="text-2xl font-bold text-gray-900">{{ store.usersList?.length || 0 }}</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                  </svg>
                </div>
              </div>
              <p class="text-gray-600 text-sm mb-1">Avis publiés</p>
              <p class="text-2xl font-bold text-gray-900">-</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <p class="text-gray-600 text-sm mb-1">Avis validés</p>
              <p class="text-2xl font-bold text-gray-900">-</p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                  <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>
              <p class="text-gray-600 text-sm mb-1">En attente</p>
              <p class="text-2xl font-bold text-gray-900">-</p>
            </div>
          </div>

          <!-- Activité récente -->
          <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Activité récente</h2>
            <p class="text-gray-500 text-center py-8">Aucune activité récente</p>
          </div>
        </div>

        <!-- Liste des utilisateurs -->
      </div>
    </main>
  </div>
















  <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
      <!-- En-tête -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Mon compte</h1>
        <p class="text-gray-600">Gérez vos informations personnelles et votre sécurité</p>
      </div>

      <!-- Onglets -->
      <div class="bg-white rounded-t-xl border border-b-0 border-gray-200">
        <div class="flex">
          <button
              @click="editInfo"
              :class="[
                            'flex-1 px-6 py-4 text-sm font-medium transition',
                            show === 'infos'
                                ? 'text-purple-600 border-b-2 border-purple-600 bg-purple-50'
                                : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
                        ]"
          >
            <div class="flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              <span>Informations</span>
            </div>
          </button>
          <button
              @click="editPass"
              :class="[
                            'flex-1 px-6 py-4 text-sm font-medium transition',
                            show === 'pass'
                                ? 'text-purple-600 border-b-2 border-purple-600 bg-purple-50'
                                : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
                        ]"
          >
            <div class="flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
              </svg>
              <span>Mot de passe</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Contenu -->
      <div class="bg-white rounded-b-xl border border-gray-200 p-6 sm:p-8">
        <!-- Messages -->
        <div v-if="errorMessage" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-start gap-3">
          <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <p class="text-sm text-red-700">{{ errorMessage }}</p>
        </div>

        <div v-if="successMessage" class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-start gap-3">
          <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <p class="text-sm text-green-700">{{ successMessage }}</p>
        </div>

        <!-- Formulaire Informations -->
        <div v-if="show === 'infos'">
          <form @submit.prevent="update" class="space-y-6">
            <div>
              <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                Nom d'utilisateur
              </label>
              <input
                  type="text"
                  id="username"
                  v-model="infos.username"
                  required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
              >
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email
              </label>
              <input
                  type="email"
                  id="email"
                  v-model="infos.email"
                  required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
              >
            </div>

            <div>
              <label for="birthday" class="block text-sm font-medium text-gray-700 mb-2">
                Date de naissance
              </label>
              <input
                  type="date"
                  id="birthday"
                  v-model="infos.birthday"
                  required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
              >
              <p class="mt-2 text-xs text-gray-500">Âge actuel : {{ getAge(infos.birthday) }} ans</p>
            </div>

            <div class="flex gap-3 pt-4">
              <button
                  type="submit"
                  :disabled="isLoading"
                  class="flex-1 px-6 py-3 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium rounded-lg transition"
              >
                {{ isLoading ? 'Enregistrement...' : 'Enregistrer les modifications' }}
              </button>
            </div>
          </form>
        </div>

        <!-- Formulaire Mot de passe -->
        <div v-else>
          <form @submit.prevent="updatePass" class="space-y-6">
            <div>
              <label for="old" class="block text-sm font-medium text-gray-700 mb-2">
                Mot de passe actuel
              </label>
              <input
                  type="password"
                  id="old"
                  required
                  placeholder="Entrez votre mot de passe actuel"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
              >
            </div>

            <div>
              <label for="new" class="block text-sm font-medium text-gray-700 mb-2">
                Nouveau mot de passe
              </label>
              <input
                  type="password"
                  id="new"
                  required
                  placeholder="Entrez votre nouveau mot de passe"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
              >
            </div>

            <div>
              <label for="confirm" class="block text-sm font-medium text-gray-700 mb-2">
                Confirmer le nouveau mot de passe
              </label>
              <input
                  type="password"
                  id="confirm"
                  required
                  placeholder="Confirmez votre nouveau mot de passe"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
              >
            </div>

            <div class="flex gap-3 pt-4">
              <button
                  type="button"
                  @click="editInfo"
                  class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition"
              >
                Annuler
              </button>
              <button
                  type="submit"
                  :disabled="isLoading"
                  class="flex-1 px-6 py-3 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium rounded-lg transition"
              >
                {{ isLoading ? 'Modification...' : 'Modifier le mot de passe' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>




















  <div class="space-y-6">
    <!-- En-tête -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Gestion des utilisateurs</h2>
        <p class="text-sm text-gray-600 mt-1">2 utilisateur(s) total</p>
      </div>
      <button
          @click="$emit('close')"
          class="p-2 hover:bg-gray-100 rounded-lg transition"
      >
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="bg-white border border-gray-200 rounded-lg p-4">
        <p class="text-sm text-gray-600 mb-1">Total</p>
        <p class="text-2xl font-bold text-gray-900">20</p>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg p-4">
        <p class="text-sm text-gray-600 mb-1">Administrateurs</p>
        <p class="text-2xl font-bold text-purple-600">1</p>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg p-4">
        <p class="text-sm text-gray-600 mb-1">Utilisateurs</p>
        <p class="text-2xl font-bold text-blue-600">2</p>
      </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white border border-gray-200 rounded-lg p-4">
      <div class="flex flex-col sm:flex-row gap-4">
        <!-- Recherche -->
        <div class="flex-1">
          <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input
                v-model="searchQuery"
                type="text"
                placeholder="Rechercher par nom ou email..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            >
          </div>
        </div>

        <!-- Filtre par rôle -->
        <select
            v-model="filterRole"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        >
          <option value="all">Tous les rôles</option>
          <option value="admin">Administrateurs</option>
          <option value="user">Utilisateurs</option>
        </select>
      </div>
    </div>

    <!-- Liste des utilisateurs -->
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
          <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-white font-semibold text-sm">
                                            {{ user.username.charAt(0).toUpperCase() }}
                                        </span>
                </div>
                <div>
                  <p class="font-medium text-gray-900">{{ user.username }}</p>
                  <p class="text-xs text-gray-500">ID: {{ user.id }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
              {{ user.email }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    v-if="user.is_admin === 1"
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800"
                                >
                                    Admin
                                </span>
              <span
                  v-else
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800"
              >
                                    Utilisateur
                                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
              <div class="flex items-center justify-end gap-2">
                <!-- Changer le rôle -->
                <button
                    v-if="user.is_admin === 0"
                    @click="toAdmin(user.id, 1)"
                    class="px-3 py-1.5 text-xs font-medium text-purple-600 hover:bg-purple-50 rounded-lg transition"
                    title="Promouvoir admin"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                  </svg>
                </button>
                <button
                    v-else
                    @click="toAdmin(user.id, 0)"
                    class="px-3 py-1.5 text-xs font-medium text-orange-600 hover:bg-orange-50 rounded-lg transition"
                    title="Rétrograder"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                  </svg>
                </button>

                <!-- Supprimer -->
                <button
                    @click="confirmDelete(user)"
                    class="px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition"
                    title="Supprimer"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                </button>
              </div>
            </td>
          </tr>
          </tbody>
        </table>

        <!-- Message si vide -->
        <div  class="text-center py-12">
          <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
          <p class="text-gray-500">Aucun utilisateur trouvé</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de confirmation de suppression -->
  <div v-if="showConfirmDelete" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
      <div class="flex items-start gap-4 mb-4">
        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
          <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
          </svg>
        </div>
        <div class="flex-1">
          <h3 class="text-lg font-bold text-gray-900 mb-2">Confirmer la suppression</h3>
          <p class="text-sm text-gray-600">
            Êtes-vous sûr de vouloir supprimer l'utilisateur
            <strong>{{ userToDelete?.username }}</strong> ?
            Cette action est irréversible.
          </p>
        </div>
      </div>
      <div class="flex gap-3">
        <button
            @click="cancelDelete"
            class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition"
        >
          Annuler
        </button>
        <button
            @click="deleteUser(userToDelete.id)"
            class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition"
        >
          Supprimer
        </button>
      </div>
    </div>
  </div>
</template>



<style scoped lang="scss">

</style>