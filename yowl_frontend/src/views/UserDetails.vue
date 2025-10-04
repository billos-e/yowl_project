<script setup>
import { useRoute } from 'vue-router';
import { useUsersStore } from '../stores/User';
import { onMounted, reactive, ref } from 'vue';


const store = useUsersStore();
const route = useRoute()
const id = route.params.id

let username = ref('');
let email = ref('')

onMounted(async () => {
  
  const user = await store.getUserById(id);
  
  username.value = user.username;
  email.value = user.email;
  
  // console.log((user));
})

</script>

<template>
  <div>

      <div>
        <router-link to="/"><-- Retour</router-link>
      </div>
      <!-- Informations -->
      <div>
        <h3>{{ username }}</h3>
        <p>{{ email }}</p>
      </div>
      <button> Follow </button> <!-- A editer -->

      <!-- Section Post de l'User -->
      <section>
        <h2>Posts</h2>

        <!-- Le composant de liste des posts sera inséré ici -->
        <div>
          <!-- Grille liste de posts -->
        </div>
      </section>
  </div>    
</template>