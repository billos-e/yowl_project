<script setup>
import { useRoute, useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';
import { onMounted, ref } from 'vue';
import avisListforUser from '../components/Avis/avisListforUser.vue'
import followOrUnfollow from '../components/Follow/followOrUnfollow.vue'
import { ArrowLeft, MapPin, Calendar, Link as LinkIcon } from 'lucide-vue-next';

const store = useUsersStore();
const route = useRoute();
const id = route.params.id;
const router = useRouter()
let username = ref('');
let email = ref('');

onMounted(async () => {
  if (store.currentUser.id === Number(id )) router.push({ name: 'AvisUser' });
  const user = await store.getUserById(id);
  username.value = user.username;
  email.value = user.email;
});
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header Navigation -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
      <div class="max-w-5xl mx-auto px-4 py-4 flex items-center gap-8">
        <router-link
            to="/"
            class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors"
        >
          <ArrowLeft :size="20" />
          <span class="text-sm font-medium">Back</span>
        </router-link>
        <div>
          <h1 class="text-xl font-bold text-gray-900">{{ username }}</h1>
          <p class="text-sm text-gray-500">Profile</p>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-8">
      <!-- Profile Card -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <!-- Cover Image -->
        <div class="h-48 bg-gradient-to-r from-purple-500 via-purple-600 to-indigo-600"></div>

        <!-- Profile Info -->
        <div class="px-6 pb-6">
          <!-- Avatar -->
          <div class="flex justify-between items-start -mt-16 mb-4">
            <div class="relative">
              <div class="w-32 h-32 rounded-full bg-white p-1 shadow-lg">
                <div class="w-full h-full rounded-full bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center text-white text-4xl font-bold">
                  {{ username.charAt(0).toUpperCase() }}
                </div>
              </div>
            </div>

            <div class="mt-4">
              <followOrUnfollow :profileId="id" />
            </div>
          </div>

          <div class="space-y-3">
            <div>
              <h2 class="text-2xl font-bold text-gray-900">{{ username }}</h2>
              <p class="text-gray-500">{{ email }}</p>
            </div>



            <!-- Stats -->
            <div class="flex gap-6 pt-4 border-t border-gray-100">
              <div>
                <span class="font-bold text-gray-900">42</span>
                <span class="text-gray-600 ml-1">Posts</span>
              </div>
              <div>
                <span class="font-bold text-gray-900">1.2K</span>
                <span class="text-gray-600 ml-1">Followers</span>
              </div>
              <div>
                <span class="font-bold text-gray-900">328</span>
                <span class="text-gray-600 ml-1">Following</span>
              </div>
            </div>
          </div>
        </div>
      </div>




      <div class="space-y-4">
        <avisListforUser :id="id" />
      </div>
    </main>
  </div>
</template>
