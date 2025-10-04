<script setup>
import { ref } from 'vue'
import { useUsersStore } from '../stores/User.js'
import { useRouter } from 'vue-router';

const store = useUsersStore()
const router = useRouter();

const email = ref('')
const password = ref('')

const login = async () => {
  if (!email.value || !password.value) {
    alert('Veuillez remplir tous les champs')
    return
  }

  await store.doLogin({
    email: email.value,
    password: password.value
  })

  // console.log(store.currentUser);
  store.currentUser.is_admin == 1 ? router.push({ name: 'Admin' }) : router.push({ name: 'AvisUser' });
}
</script>

<template>
  <div class="max-w-sm mx-auto mt-10 p-4 border rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Connexion</h2>

    <input v-model="email" type="email" placeholder="Email" class="w-full border p-2 mb-3 rounded" />
    <input v-model="password" type="password" placeholder="Mot de passe" class="w-full border p-2 mb-4 rounded" />

    <button @click="login" class="bg-blue-600 text-white px-4 py-2 rounded w-full">
      Se connecter
    </button>
  </div>
</template>
