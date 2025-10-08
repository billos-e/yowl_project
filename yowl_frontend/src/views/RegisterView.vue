<script setup>
import { ref } from 'vue'
import { useUsersStore } from '../stores/User.js'
import { useRouter } from 'vue-router'
import { useToast } from "vue-toastification";

const toast = useToast()

const store = useUsersStore()

const name = ref('')

const email = ref('')

const password = ref('')

const confirmPassword = ref('')

const birthday = ref('')

const router = useRouter()

if(store.currentUser) {
    router.push({ name: 'AllAvis' });
  }

const register = async () => {

  // Validation basique

  if (!name.value || !email.value || !password.value || !confirmPassword.value || !birthday.value) {

    toast.error('Vous devez remplir tous les champs')

    return
  }

  if (password.value !== confirmPassword.value) {

    toast.error('Les mots de passe ne correspondent pas')


    return
  }

  // Vérifier l’âge (entre 13 et 35 ans)
  const birthYear = new Date(birthday.value).getFullYear()

  const currentYear = new Date().getFullYear()

  const age = currentYear - birthYear

  if (age < 13 || age > 35) {

    toast.error("Désolé, la plateforme n'est pas faite pour vous" )


    return
  }

  const success = await store.doRegister({

    username: name.value,

    email: email.value,

    password: password.value,

    password_confirmation: confirmPassword.value,

    birthday: birthday.value,

  })

  if (success) {

    alert('Inscription réussie ! Vous pouvez vous connecter.')
    router.push({ name: 'Login' });
  }
}
</script>

<template>

  <div class="min-h-screen flex flex-col lg:flex-row">

    <div class="w-full lg:w-1/2 bg-gradient-to-br from-purple-500 to-purple-700 flex flex-col justify-center items-start px-6 sm:px-10 md:px-16 lg:px-20 py-12 lg:py-0 text-white relative overflow-hidden">

      <div class="absolute top-10 left-10 lg:top-20 lg:left-20 w-20 h-20 lg:w-32 lg:h-32 bg-white opacity-10 rounded-full"></div>

      <div class="absolute bottom-20 left-20 lg:bottom-40 lg:left-40 w-32 h-32 lg:w-48 lg:h-48 bg-white opacity-10 rounded-full"></div>

      <div class="absolute bottom-10 right-10 lg:bottom-20 lg:right-20 w-24 h-24 lg:w-40 lg:h-40 bg-white opacity-10 rounded-full"></div>

      <div class="relative z-10">

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight mb-8 lg:mb-16">

          Il y a plus d'idées <br>
          dans deux têtes<br>
          que dans une.<br>
        </h1>

        <div class="flex items-center gap-3 lg:gap-4">

          <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white rounded-full"> <img src="data:image/jpeg;base64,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"></div>

          <div>

            <p class="font-semibold text-base lg:text-lg">Jacques Chirac</p>

            <p class="text-xs lg:text-sm opacity-90">Ancien Président Français</p>

          </div>

        </div>

      </div>

    </div>

    <div class="w-full lg:w-1/2 bg-gray-50 flex items-center justify-center px-6 sm:px-10 md:px-16 lg:px-20 py-12 lg:py-0">

      <div class="w-full max-w-md">

        <h2 class="text-3xl sm:text-4xl font-bold text-purple-600 mb-8 lg:mb-12 text-center">Bienvenue sur YOWL !</h2>

        <form @submit.prevent="register" class="space-y-4 lg:space-y-6">

          <div>

            <label class="block text-sm font-medium text-gray-700 mb-2">

              Nom d'utilisateur

            </label>

            <input
                v-model="name"
                type="text"
                placeholder="Ex: John51"
                class="w-full px-4 py-3 bg-[#E8F0FE] text-black rounded-lg placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-purple-500"
            >
          </div>

          <div>

            <label class="block text-sm font-medium text-gray-700 mb-2">

              Email

            </label>

            <input
                v-model="email"
                type="email"
                placeholder="Ex: johdoe@gmail.com"
                class="w-full px-4 py-3 bg-[#E8F0FE] text-black rounded-lg placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-purple-500"
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Date de naissance
            </label>
            <input
                v-model="birthday"
                type="date"
                placeholder="Ex: John DOE"
                class="w-full px-4 py-2.5 lg:py-3 bg-[#E8F0FE] text-black rounded-lg placeholder-black focus:outline-none focus:ring-1 focus:ring-purple-500 text-sm lg:text-base"
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Votre mot passe
            </label>
            <input
                v-model="password"
                type="password"
                placeholder="*****"
                class="w-full px-4 py-3 bg-[#E8F0FE] text-black rounded-lg placeholder-black  focus:outline-none focus:ring-1 focus:ring-purple-500"
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Confirmation de votre mot de passe
            </label>
            <input
                v-model="confirmPassword"
                type="password"
                placeholder="*****"
                class="w-full px-4 py-3 bg-[#E8F0FE] text-black rounded-lg placeholder-black focus:outline-none focus:ring-1 focus:ring-purple-500"
            >
          </div>

          <button
              type="submit"
              class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2.5 lg:py-3 rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 text-sm lg:text-base"
          >
            Inscription
          </button>

          <p class="text-center text-sm text-gray-700">
            Vous avez déjà un compte alors connectez vous c'est par
            <router-link to="/login">
            <a  class="text-purple-600 hover:underline font-medium">ici</a>
            </router-link>
          </p>
        </form>
      </div>
    </div>
  </div>
</template>
