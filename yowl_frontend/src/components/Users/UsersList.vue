<script setup>
import { onMounted, ref, watch } from 'vue';
import { useUsersStore } from '../../stores/User';


const store = useUsersStore();
const users = ref([]);
const emit = defineEmits(['close'])

const deleteUser = (id) => {
    store.deleteUser(id)

    store.fetchAllUsers();
}

const toAdmin = (id, admin = 1) => {
    store.makeAdmin(id, admin)
}

onMounted(()=>{
    store.fetchAllUsers();
    users.value = store.users
})

watch(
  () => store.users,
  (newData) => {
    users.data = newData
  },
  { immediate: true },
)
</script>

<template>
    <div>
        <button @click="$emit('close')"> Close</button>
        <ul>
          <li v-for="user in users" :key="user.id">
            <span>{{ user.username }}</span>
            <span v-if="user.is_admin===1">admin</span>
            <button @click="deleteUser(user.id)">Supprimer</button>
            <button v-if="user.is_admin===0" @click="toAdmin(user.id)">Definir comme Admin</button>
            <button v-if="user.is_admin===1" @click="toAdmin(user.id, 0)">Retirer des admin</button>
          </li>
        </ul>
    </div>
</template>