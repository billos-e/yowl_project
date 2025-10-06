<script setup>
import { onMounted, ref, watch } from 'vue';
import { useUsersStore } from '../stores/User';
import followOrUnfollow from '../components/Follow/followOrUnfollow.vue'



const store = useUsersStore();
const users = ref([]);
const emit = defineEmits(['close'])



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

    <ul>
      <li v-for="user in users" :key="user.id">
        <span>{{ user.username }}</span>
        <followOrUnfollow v-if="store.currentUser.id !== user.id"
            :profileId="user.id"
        />
      </li>
    </ul>
  </div>
</template>