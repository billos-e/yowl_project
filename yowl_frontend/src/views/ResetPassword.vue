<script setup>
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';

const route = useRoute();
const router = useRouter();
const store = useUsersStore();

if(store.currentUser) {
    router.push({ name: 'AllAvis' });
}

const delay = ref('')
const form = reactive({
  token: route.query.token,
  email: route.query.email,
  password: '',
  password_confirmation: ''
});

const resetPassword = async () => {
    delay.value = 'Modification en cours...'
    const updated = await store.resetPass(form);
    console.log(updated);
    
    if(updated) {
        setTimeout(() => {
            router.push({ name: 'Login' });
        }, 3000);

        delay.value = ''
    } else {
        delay.value = 'Modification échoué...'
    }
    
};
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-purple-600 p-5">
    <div class="bg-white rounded-2xl shadow-2xl p-12 w-full max-w-md">
      <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-gray-900 mb-3">
          Réinitialisation
        </h1>
        <p class="text-gray-600">
          Veuillez entrer votre nouveau mot de passe
        </p>
      </div>

      <form @submit.prevent="resetPassword" class="space-y-6">
        <div class="space-y-2">
          <label for="password" class="block text-sm font-semibold text-gray-800">
            Nouveau mot de passe
          </label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            placeholder="Entrez votre nouveau mot de passe"
            required
            class="w-full px-4 py-3.5 text-base border-2 border-gray-300 rounded-xl focus:border-purple-600 focus:ring-4 focus:ring-purple-100 outline-none transition-all placeholder-gray-400"
          />
        </div>

        <div class="space-y-2">
          <label for="password_confirmation" class="block text-sm font-semibold text-gray-800">
            Confirmer le mot de passe
          </label>
          <input
            id="password_confirmation"
            v-model="form.password_confirmation"
            type="password"
            placeholder="Confirmez votre mot de passe"
            required
            class="w-full px-4 py-3.5 text-base border-2 border-gray-300 rounded-xl focus:border-purple-600 focus:ring-4 focus:ring-purple-100 outline-none transition-all placeholder-gray-400"
          />
        </div>

        <button
          type="submit"
          :disabled="delay"
          class="w-full py-4 text-base font-semibold text-white bg-gradient-to-r from-purple-600 to-purple-800 rounded-xl hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all disabled:opacity-70 disabled:cursor-not-allowed disabled:hover:translate-y-0 mt-8"
        >
          <span v-if="!delay">Réinitialiser le mot de passe</span>
          <span v-else>{{ delay }}</span>
        </button>
      </form>
    </div>
  </div>
</template>