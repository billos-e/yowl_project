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
  <form @submit.prevent="resetPassword">
    <input v-model="form.password" type="password" placeholder="Nouveau mot de passe" />
    <input v-model="form.password_confirmation" type="password" placeholder="Confirmer" />
    <button type="submit">Réinitialiser</button>
  </form>
  <p>{{ delay }}</p>
</template>