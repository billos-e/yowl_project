<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-600 to-purple-900 p-5">
    <div class="bg-white rounded-2xl shadow-2xl p-12 w-full max-w-md">
      <router-link
        :to="{name : 'Login'}"
        class="inline-flex items-center text-purple-700 hover:text-purple-900 font-medium text-sm mb-8 transition-colors"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Retour à la connexion
      </router-link>

      <div v-if="show=='forgot'">
        <div class="text-center mb-10">
          <h1 class="text-3xl font-bold text-gray-900 mb-3">
            Mot de passe oublié
          </h1>
          <p class="text-gray-600 mb-2">
            Renseignez votre adresse mail vérifiée
          </p>
          <p class="text-sm text-gray-500">
            Votre mail n'était pas vérifié ?
            <button
              @click="show='email'"
              type="button"
              class="text-purple-700 hover:text-purple-900 font-semibold underline"
            >
              Cliquez ici
            </button>
          </p>
        </div>

        <form @submit.prevent="forgotPassword" class="space-y-6">
          <div class="space-y-2">
            <label for="email_pass" class="block text-sm font-semibold text-gray-800">
              Email
            </label>
            <input
              v-model="email"
              type="email"
              id="email_pass"
              placeholder="ex: john.doe@email.com"
              required
              class="w-full px-4 py-3.5 text-base border-2 border-gray-300 rounded-xl focus:border-purple-600 focus:ring-4 focus:ring-purple-100 outline-none transition-all placeholder-gray-400"
            />
          </div>

          <button
            type="submit"
            class="w-full py-4 text-base font-semibold text-white bg-gradient-to-r from-purple-600 to-purple-800 rounded-xl hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all mt-8"
          >
            Réinitialiser
          </button>
        </form>
      </div>

      <div v-if="show=='email'">
        <div class="text-center mb-10">
          <h1 class="text-3xl font-bold text-gray-900 mb-3">
            Vérification d'email
          </h1>
          <p class="text-gray-600 mb-4">
            Vérifiez votre adresse mail
          </p>
          <button
            @click="show='forgot'"
            type="button"
            class="text-purple-700 hover:text-purple-900 font-semibold text-sm underline"
          >
            Mot de passe oublié
          </button>
        </div>

        <form @submit.prevent="verifEmail" class="space-y-6">
          <div class="space-y-2">
            <label for="email_verify" class="block text-sm font-semibold text-gray-800">
              Email
            </label>
            <input
              v-model="email"
              type="email"
              id="email_verify"
              placeholder="ex: john.doe@email.com"
              required
              class="w-full px-4 py-3.5 text-base border-2 border-gray-300 rounded-xl focus:border-purple-600 focus:ring-4 focus:ring-purple-100 outline-none transition-all placeholder-gray-400"
            />
          </div>

          <button
            type="submit"
            class="w-full py-4 text-base font-semibold text-white bg-gradient-to-r from-purple-600 to-purple-800 rounded-xl hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all mt-8"
          >
            Vérifier
          </button>
        </form>
      </div>

      <p
        v-if="delay"
        class="text-center mt-6 px-3 py-3 rounded-lg text-sm font-medium bg-purple-50 text-purple-700 border border-purple-200"
      >
        {{ delay }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUsersStore } from '../stores/User';

const email = ref('');
const delay = ref('');
const show = ref('forgot');
const store = useUsersStore();

const forgotPassword = async () => {
    delay.value = 'Envoi en cours ...'
    delay.value = await store.passwordForget(email.value);
}

const verifEmail = async () => {
    delay.value = 'Envoi en cours ...'
    delay.value = await store.sendVerificationMail(email.value);
    
}
</script>