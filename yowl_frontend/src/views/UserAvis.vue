<script setup>
import { useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';
import { onMounted, reactive, watch } from 'vue';


const store = useUsersStore();
const router = useRouter();
const show = null;

// onMounted(() => {

//     console.log(store.currentUser);
// })

if (!store.currentUser) router.push({ name: 'Login' }); // user isn't auth

let user = reactive({});

const addAvis = () => {
    router.push({ name: 'AddAvis' });
}

// update user reactive when store changes
watch(
  () => store.currentUser,
  (newData) => {
    user = {...newData}
  },
  { immediate: true },
)
</script>

<template>
    <div>
        <!-- Side bar -->
    <aside>
      <div>
        <div>
          <span>Logo</span>
        </div>
      </div>

      <div>
        <input 
          type="search" 
          placeholder="Search"
         
        />
      </div>

      <div>
        <div>
          <p>{{ user.username }}</p>
        </div>
      </div>

      <!-- Lien espace personnel -->
      <div>
        <router-link :to="{name : 'AvisUser'}">
          <span>Mon espace personnel</span>
        </router-link>
      </div>

      <!-- Mon profil -->
      <div>
        <router-link :to="{name : 'EditUser'}">
          <h3>Mon profil</h3>
        </router-link>
      </div>

      <div>
        <p>Nombres de Posts</p>
        <p> </p> <!-- Nombre d'avis postés -->
      </div>

      <div>
        <p>Deconnectez-vous ici</p>
        <button @click="store.doLogout">
          Deconnexion
        </button>
      </div>
    </aside>

    <!-- Contenu principal -->
    <main>
      <!-- Navigation top -->
      <nav>
        <ul>
          <li>
            <router-link to="/">Home</router-link>
          </li>
          <li>
            <router-link :to="{ name: 'AllAvis' }">Tout les avis</router-link>
          </li>
          <li>
            <router-link :to="{name : 'AvisUser'}" class="nav-link active">Espace personnel</router-link>
          </li>
        </ul>
        <button @click="addAvis">
          + Laisser un avis
        </button>
      </nav>



      <!-- Section Mes posts -->
      <section>
        <h2>Mes posts</h2>

        <!-- Le composant de liste des posts sera inséré ici -->
        <div>
          <!-- Grille liste de posts -->
        </div>
      </section>
    </main>
  </div>    
</template>