<template>
    <router-link :to="{name : 'Login'}">Retour à la connexion</router-link>
    <div v-if="show=='forgot'">
        <p>Renseignez votre addresse mail verifié</p>
        <p>Votre mail n'étais pas vérifié ? Cliquez <button @click="show='email'">"ici"</button></p>
        
        <form @submit.prevent="forgotPassword">
            <label for="email_pass">Email</label>
            <input v-model="email" type="email" name="email_pass" placeholder="ex: john.doe@email.com" />
            <button type="submit">Réinitialiser</button>
        </form>
    </div>
    <div v-if="show=='email'">
        <p>Verifiez votre addresse mail</p>
        <button @click="show='forgot'">Mot de passe oublié</button>
        
        <form @submit.prevent="verifEmail">
            <label for="email_verify">Email</label>
            <input v-model="email" type="email" name="email_verify" placeholder="ex: john.doe@email.com" />
            <button type="submit">Vérifier</button>
        </form>
    </div>
    <p>{{ delay }}</p>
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