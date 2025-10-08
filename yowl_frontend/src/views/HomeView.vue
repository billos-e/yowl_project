<script setup>
import {onMounted, ref} from 'vue';
import { useAvisStore } from "../stores/Avis.js";
import { useUsersStore} from "../stores/User.js";
import avisCard from "../components/Avis/avisCard.vue";
import AppHeader from "../components/Layout/AppHeader.vue";


const store = useAvisStore();
const userStore = useUsersStore();
const totalAvis = ref(0)
const totalUsers = ref(0)

onMounted(async () => {
  await store.fetchAvis();
  await userStore.fetchAllUsers()
   totalAvis.value = store.avisList.length;
   totalUsers.value = userStore.users.length;

});
console.log(userStore.currentUser)

</script>

<template>
  <div class="bg-gray-900 text-white min-h-screen">
    <AppHeader activeRoute="home" />

    <section class="bg-white dark:bg-gray-900">
      <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
        <div class="mr-auto place-self-center lg:col-span-7">
          <h1 class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl dark:text-white">
            Le web a enfin son forum universel.
          </h1>
          <p class="max-w-2xl mb-6 font-light text-gray-500 lg:mb-8 md:text-lg lg:text-xl dark:text-gray-400">
            YOWL est la communauté où tu peux commenter n'importe quelle page web. Rejoins des millions de membres pour discuter, partager et découvrir le web autrement.
          </p>

          <div v-if="userStore.currentUser?.id">
            <router-link

                to="/allAvis"
                class="inline-flex items-center bg-purple-600 justify-center px-5 py-3 text-base font-medium text-center text-white border border-gray-300 rounded-lg hover:bg-purple-700 focus:ring-4 focus:ring-purple-300 dark:border-gray-700 transition"
            >
              Voir le fil d'actualité
            </router-link>
          </div>
          <div v-else>

            <router-link

                to="/login"
                class="inline-flex items-center bg-purple-600 justify-center px-5 py-3 text-base font-medium text-center text-white border border-gray-300 rounded-lg hover:bg-purple-700 focus:ring-4 focus:ring-purple-300 dark:border-gray-700 transition"
            >
              Se connecter
            </router-link>
          </div>



          <div class="hidden lg:flex lg:gap-12 lg:mt-12">
            <div>
              <p class="text-4xl font-bold"> {{totalUsers }}</p>
              <p class="text-gray-400 text-sm">Users actifs</p>
            </div>
            <div>
              <p class="text-4xl font-bold">{{totalAvis}}</p>
              <p class="text-gray-400 text-sm">Avis créés</p>
            </div>
          </div>
        </div>
        <div class="lg:mt-0 lg:col-span-5 lg:flex">
          <img src="/boy.png" alt="mockup">
        </div>
      </div>
    </section>

    <!-- Citation Section -->
    <section class="px-6 lg:px-20 py-12">
      <div class="max-w-4xl mx-auto bg-purple-600 rounded-3xl px-8 lg:px-16 py-12 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold mb-6">Le web est devenu silencieux.</h2>
        <p class="text-white/90 max-w-3xl mx-auto leading-relaxed">
          Les commentaires sont enfermés dans des réseaux sociaux. Tu quittes Twitter, tu perds la discussion.
          Tu quittes Reddit, le débat s'arrête. L'information est éparpillée et les communautés sont divisées.
        </p>
      </div>
    </section>

    <!-- Features Section -->
    <section class="px-6 lg:px-20 py-16">
      <div class="text-center mb-16">
        <h2 class="text-3xl lg:text-4xl font-bold mb-4">Pourquoi choisir YOWL ?</h2>
        <p class="text-gray-400 max-w-2xl mx-auto">
          Une plateforme pensée pour rassembler les discussions dispersées sur le web et créer une vraie communauté universelle.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
          <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
            <span class="text-2xl">🌐</span>
          </div>
          <h3 class="text-2xl font-bold mb-4">Discussions universelles</h3>
          <p class="text-gray-400">
            Connecte n'importe quel contenu web à YOWL. Articles, vidéos, blogs - tout devient un espace de discussion ouvert et accessible à tous.
          </p>
        </div>

        <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
          <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
            <span class="text-2xl">💬</span>
          </div>
          <h3 class="text-2xl font-bold mb-4">Communauté engagée</h3>
          <p class="text-gray-400">
            Rejoins une communauté de penseurs, créateurs et curieux qui partagent leurs idées sans frontières ni limitations de plateforme.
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
            <span class="text-2xl">🔒</span>
          </div>
          <h3 class="text-2xl font-bold mb-4">Sécurisé et privé</h3>
          <p class="text-gray-400">
            Tes données sont protégées. Pas de revente d'informations, pas de tracking abusif. Juste une plateforme respectueuse de ta vie privée.
          </p>
        </div>

        <div class="bg-gray-800 rounded-2xl p-8 hover:bg-gray-750 transition">
          <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
            <span class="text-2xl">🚀</span>
          </div>
          <h3 class="text-2xl font-bold mb-4">En constante évolution</h3>
          <p class="text-gray-400">
            Nous écoutons notre communauté et ajoutons régulièrement de nouvelles fonctionnalités pour améliorer ton expérience.
          </p>
        </div>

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
    </section>

    <!-- Avis Section -->
    <section class="px-6 lg:px-20 py-16">
      <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">Quelques commentaires</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <avisCard v-for="avis in store.avisList.slice(0, 8)" :key="avis.id" :avis="avis" />
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="px-6 lg:px-20 py-16">
      <div class="text-center mb-16">
        <h2 class="text-3xl lg:text-4xl font-bold mb-4">Ce que disent nos utilisateurs</h2>
        <p class="text-gray-400 max-w-2xl mx-auto">
          Rejoins des milliers de personnes qui ont déjà transformé leur façon de discuter sur le web.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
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
            "Simple, efficace et universel. J'adore pouvoir discuter de n'importe quel article sans créer 50 comptes différents. YOWL c'est le graal !"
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
            "Enfin une plateforme qui respecte ses utilisateurs. Pas de publicité intrusive, juste de vraies conversations enrichissantes."
          </p>
          <div class="flex items-center gap-3">
            <div>
              <p class="font-semibold">Alexandre Diop</p>
              <p class="text-sm text-gray-400">Entrepreneur</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Newsletter Section -->
    <section class="px-6 lg:px-20 py-16">
      <div class="max-w-4xl mx-auto bg-purple-600 rounded-3xl px-8 lg:px-16 py-16 text-center">
        <p class="text-sm uppercase tracking-wider mb-4">NEWSLETTER</p>
        <h2 class="text-3xl lg:text-4xl font-bold mb-8">S'inscrire à notre Newsletter</h2>
        <div class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
          <input
              type="email"
              placeholder="Votre email"
              class="flex-1 px-6 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-800"
          >
          <button class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-3 rounded-lg font-medium whitespace-nowrap transition">
            S'inscrire
          </button>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="px-6 lg:px-20 py-12 border-t border-gray-800">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <div>
          <h3 class="font-bold text-lg mb-4">YOWL</h3>
          <p class="text-gray-400 text-sm mb-6">
            YOWL est la communauté où tu peux commenter n'importe quelle page web. Rejoins des millions de membres pour discuter, partager et découvrir le web autrement.
          </p>
          <div class="flex gap-3">
            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer transition">
              <span class="text-sm">f</span>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer transition">
              <span class="text-sm">in</span>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer transition">
              <span class="text-sm">ig</span>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer transition">
              <span class="text-sm">tw</span>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 cursor-pointer transition">
              <span class="text-sm">yt</span>
            </a>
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
              <span>+229 6753 2365</span>
            </li>
          </ul>
        </div>

        <div>
          <h3 class="font-bold text-lg mb-4">Liens utiles</h3>
          <ul class="space-y-3 text-sm text-gray-400">
            <li>
              <router-link to="/" class="hover:text-purple-600 transition">Accueil</router-link>
            </li>
            <li>
              <router-link to="/register" class="hover:text-purple-600 transition">S'inscrire</router-link>
            </li>
            <li>
              <router-link to="/login" class="hover:text-purple-600 transition">Se connecter</router-link>
            </li>
          </ul>
        </div>

        <div>
          <h3 class="font-bold text-lg mb-4">Support</h3>
          <ul class="space-y-3 text-sm text-gray-400">
            <li>
              <a href="#" class="hover:text-purple-600 transition">FAQ</a>
            </li>
            <li>
              <a href="#" class="hover:text-purple-600 transition">Contact</a>
            </li>
            <li>
              <a href="#" class="hover:text-purple-600 transition">Politique de confidentialité</a>
            </li>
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