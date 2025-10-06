<script setup>
import { useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';
import UsersList from "../components/Users/UsersList.vue"
import { reactive, ref, watch } from 'vue';


const store = useUsersStore();
const router = useRouter();
const show = ref(null);

if (!store.currentUser) router.push({ name: 'Login' }); 
if (store.currentUser.is_admin !== 1) router.push({ name: 'AvisUser' }); 

let admin = reactive({});

const showList = () => {
    
    show.value = 'userList';

}

const hideList= () => {
    show.value = null;

}

watch(
  () => store.currentUser,
  (newData) => {
    admin = {...newData}
  },
  { immediate: true },
)

store.fetchAllUsers();
</script>

<template>
    <div>
    <!-- Sidebar gauche -->
    <aside>
      <div>
        <div>
          <span>Logo</span>
        </div>
      </div>

      <div>
        <div>
          <p>{{ admin.username }}</p>
        </div>
      </div>

      <!-- Menu de navigation -->
      <nav>
        <ul>
          <li>
            <router-link :to="{ name: 'Admin' }">
              <span>Dashboard</span>
            </router-link>
          </li>
          <li>
            <span>Tout les avis</span>
          </li>
          <li @click="showList">
            <a>Tout les Utilisateurs</a>
          </li>
          <li>
            <router-link :to="{name : 'EditUser'}">
                <h3>Mon compte</h3>
            </router-link>
          </li>
        </ul>
      </nav>

      <div>
        <p>Déconnectez-vous ici</p>
        <button @click="store.doLogout">
          Deconnexion
        </button>
      </div>
    </aside>

    <!-- Contenu principal -->
    <main>
        <!-- Liste des Avis -->
        <UsersList v-if="show==='userList'" @close="hideList"/>
    </main>
  </div>
</template>