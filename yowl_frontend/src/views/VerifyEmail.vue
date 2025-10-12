<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';

const route = useRoute();
const router = useRouter();
const message = ref('Vérification en cours...');
const store = useUsersStore();

onMounted(async () => {

  message.value = await store.verifyMail(route.query)
  
  // Rediriger après 3 secondes
  setTimeout(() => {
    router.push({ name: 'Login' });
  }, 3000);

});
</script>

<template>
  <div>
    <h1>{{ message }}</h1>
  </div>
</template>
