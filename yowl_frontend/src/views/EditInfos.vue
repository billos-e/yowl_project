<script setup>
import { reactive, ref, watch } from 'vue';
import { useUsersStore } from '../stores/User';
import AppHeader from "../components/Layout/AppHeader.vue";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';


const router = useRouter();
const toast=useToast();
const store = useUsersStore()
const show = ref('infos');
const infos = reactive({
  username: '',
  email: '',
  birthday: ''
})
const passwords = reactive({
  old: '',
  new: '',
  confirm: '',
})

const getAge = (birthday) => {
  const birthYear = new Date(birthday).getFullYear()
  const currentYear = new Date().getFullYear()
  return currentYear - birthYear
}

const editPass = () => {
  show.value = 'pass'
}
const editInfo = () => {
  show.value = 'infos'
}

const update = () => {
  if (infos.username.trim() === '' || infos.email.trim() === '') return console.log('Les infos ne sont pas valide');

  const age = getAge(infos.birthday);
  if (age < 13 || age > 35) return console.log("L'age entrée n'est pas authorisé (13-35)");

  const data = {
    username: infos.username.trim(),
    birthday: infos.birthday
  }

  if (infos.email.trim() !== store.currentUser.email) data.email = infos.email.trim();

  store.changeInfos(store.currentUser.id, data)
  toast.success("Vos coordonnées ont été changés")
}

const updatePass = () => {
  if(passwords.old.trim() === '' || passwords.new.trim() === '' || passwords.confirm.trim() === '') return toast.error('Les infos ne sont pas valide');

  if (passwords.new !== passwords.confirm) return toast.error('Vos nouveaux mot de passe doivent être identique');
  if (passwords.old === passwords.new) return toast.error('Votre mot de passe doit être différent du dernier');

  store.updatePassword(store.currentUser.id, {
    password: passwords.old,
    newpassword: passwords.new
  })
  toast.success("Votre mot de passe a été changé avec succès")
  router.push({ name: 'home' })

}

watch(
    () => store.currentUser,
    (newData) => {
      const birthday = new Date(newData.birthday);

      infos.username = newData.username,
          infos.email = newData.email,
          infos.birthday = birthday.toISOString().slice(0, 10)
    },
    { immediate: true },
)

</script>

<template>
  <AppHeader activeRoute="EditUser" />
  <div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 pt-16 pb-32">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6">
          <div class="w-24 h-24 rounded-full bg-white shadow-lg flex items-center justify-center text-3xl font-bold text-purple-600">
            {{ store.currentUser?.username?.charAt(0).toUpperCase() }}
          </div>
          <div class="text-white">
            <h1 class="text-3xl font-bold mb-1">{{ store.currentUser?.username }}</h1>
            <p class="text-purple-100">{{ store.currentUser?.email }}</p>
          </div>
        </div>
      </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 pb-12">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
        <div class="flex">
          <button
              @click="editInfo"
              :class="[
                'flex-1 px-6 py-4 text-sm font-medium transition-all',
                show === 'infos'
                  ? 'text-purple-600 bg-purple-50 border-b-2 border-purple-600'
                  : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
              ]"
          >
            <div class="flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              <span>Informations personnelles</span>
            </div>
          </button>
          <button
              @click="editPass"
              :class="[
                'flex-1 px-6 py-4 text-sm font-medium transition-all',
                show === 'pass'
                  ? 'text-purple-600 bg-purple-50 border-b-2 border-purple-600'
                  : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
              ]"
          >
            <div class="flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
              </svg>
              <span>Sécurité</span>
            </div>
          </button>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <div v-if="show === 'infos'">
          <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Informations personnelles</h2>
            <p class="text-gray-600">Mettez à jour vos informations de profil</p>
          </div>

          <form @submit.prevent="update" class="space-y-6">
            <div>
              <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                Nom d'utilisateur
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                </div>
                <input
                    type="text"
                    id="username"
                    v-model="infos.username"
                    required
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                    placeholder="Votre nom d'utilisateur"
                >
              </div>
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Adresse email
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                </div>
                <input
                    type="email"
                    id="email"
                    v-model="infos.email"
                    required
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                    placeholder="votre@email.com"
                >
              </div>
            </div>

            <div>
              <label for="birthday" class="block text-sm font-medium text-gray-700 mb-2">
                Date de naissance
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                  </svg>
                </div>
                <input
                    type="date"
                    id="birthday"
                    v-model="infos.birthday"
                    required
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                >
              </div>
              <div class="mt-2 flex items-center gap-2 text-sm">
                <div class="flex items-center gap-1 text-purple-600">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <span class="font-medium">Âge actuel : {{ getAge(infos.birthday) }} ans</span>
                </div>
                <span class="text-gray-500">(13-35 ans requis)</span>
              </div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-200">
              <button
                  type="submit"
                  class="flex-1 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition shadow-sm hover:shadow-md"
              >
                <div class="flex items-center justify-center gap-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  <span>Enregistrer les modifications</span>
                </div>
              </button>
            </div>
          </form>
        </div>

        <div v-if="show === 'pass'">
          <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Modifier le mot de passe</h2>
            <p class="text-gray-600">Assurez-vous d'utiliser un mot de passe fort et unique</p>
          </div>

          <form @submit.prevent="updatePass" class="space-y-6">
            <div>
              <label for="old" class="block text-sm font-medium text-gray-700 mb-2">
                Mot de passe actuel
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                </div>
                <input
                    v-model="passwords.old"
                    type="password"
                    id="old"
                    required
                    placeholder="••••••••"
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                >
              </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
              <div class="mb-6">
                <label for="new" class="block text-sm font-medium text-gray-700 mb-2">
                  Nouveau mot de passe
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                  </div>
                  <input
                      v-model="passwords.new"
                      type="password"
                      id="new"
                      required
                      placeholder="••••••••"
                      class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                  >
                </div>



              </div>

              <div>
                <label for="confirm" class="block text-sm font-medium text-gray-700 mb-2">
                  Confirmer le nouveau mot de passe
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <input
                      v-model="passwords.confirm"
                      type="password"
                      id="confirm"
                      required
                      placeholder="••••••••"
                      class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                  >
                </div>

              </div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-200">
              <button
                  type="button"
                  @click="editInfo"
                  class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition"
              >
                Annuler
              </button>
              <button
                  type="submit"
                  class="flex-1 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition shadow-sm hover:shadow-md"
              >
                <div class="flex items-center justify-center gap-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                  </svg>
                  <span>Modifier le mot de passe</span>
                </div>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>f