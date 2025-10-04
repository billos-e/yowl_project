<script setup>
import { ref } from 'vue'
import { useUsersStore } from '../stores/User.js'

const store = useUsersStore()

const name = ref('')
const email = ref('')
const password = ref('')
const confirmPassword = ref('')
const birthday = ref('')

const register = async () => {
  // Validation basique
  if (!name.value || !email.value || !password.value || !confirmPassword.value || !birthday.value) {
    alert('Veuillez remplir tous les champs')
    return
  }

  if (password.value !== confirmPassword.value) {
    alert('Les mots de passe ne correspondent pas')
    return
  }

  // Vérifier l’âge (entre 13 et 35 ans)
  const birthYear = new Date(birthday.value).getFullYear()
  const currentYear = new Date().getFullYear()
  const age = currentYear - birthYear

  if (age < 13 || age > 35) {
    alert('L’âge doit être compris entre 13 et 35 ans')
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
  }
}
</script>

<template>
  <div class="max-w-sm mx-auto mt-10 p-4 border rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Inscription</h2>

    <input v-model="name" type="text" placeholder="Nom d'utilisateur" class="w-full border p-2 mb-3 rounded" />
    <input v-model="email" type="email" placeholder="Email" class="w-full border p-2 mb-3 rounded" />
    <input v-model="birthday" type="date" placeholder="Date de naissance" class="w-full border p-2 mb-3 rounded" />
    <input v-model="password" type="password" placeholder="Mot de passe" class="w-full border p-2 mb-3 rounded" />
    <input v-model="confirmPassword" type="password" placeholder="Confirmer le mot de passe" class="w-full border p-2 mb-4 rounded" />

    <button @click="register" class="bg-green-600 text-white px-4 py-2 rounded w-full">
      S'inscrire
    </button>
  </div>
</template>
