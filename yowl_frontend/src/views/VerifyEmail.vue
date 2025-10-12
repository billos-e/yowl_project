<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';

const route = useRoute();
const router = useRouter();
const message = ref('Vérification en cours...');
const isLoading = ref(true);
const store = useUsersStore();

onMounted(async () => {
  message.value = await store.verifyMail(route.query);
  isLoading.value = false;

  setTimeout(() => {
    router.push({ name: 'Login' });
  }, 3000);
});
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-600 to-purple-900 p-5">
    <div class="bg-white rounded-2xl shadow-2xl p-12 w-full max-w-md text-center">
      <div v-if="isLoading" class="flex flex-col items-center space-y-6">
        <div class="relative w-20 h-20">
          <div class="absolute inset-0 border-4 border-purple-200 rounded-full"></div>
          <div class="absolute inset-0 border-4 border-purple-600 rounded-full border-t-transparent animate-spin"></div>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">
          {{ message }}
        </h1>
      </div>

      <div v-else class="flex flex-col items-center space-y-6">
        <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center">
          <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            {{ message }}
          </h1>
          <p class="text-gray-600 text-sm">
            Redirection vers la connexion...
          </p>
        </div>
      </div>
    </div>
  </div>
</template>