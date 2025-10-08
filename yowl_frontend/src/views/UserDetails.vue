<script setup>
import { useRoute, useRouter } from 'vue-router';
import { useUsersStore } from '../stores/User';
import { useAvisStore } from '../stores/Avis';
import { useFollowStore } from '../stores/Follow';
import { onMounted, ref, reactive } from 'vue';
import avisListforUser from '../components/Avis/avisListforUser.vue'
import followOrUnfollow from '../components/Follow/followOrUnfollow.vue'
import AppHeader from "../components/Layout/AppHeader.vue";

const store = useUsersStore();
const avisStore = useAvisStore();
const followStore = useFollowStore();
const route = useRoute();
const router = useRouter();
const id = route.params.id;

let username = ref('');
let email = ref('');

const stats = reactive({
  posts: 0,
  followers: 0,
  following: 0
});
// route  protection
if (!store.currentUser) router.push({ name: 'Login' });


const updateUserStats = async () => {
  try {
    const userPosts = await avisStore.getAvisByUser(id);
    const userFollowers = await followStore.followers(id);
    const userFollowing = await followStore.followings(id);

    stats.posts = userPosts.length;
    stats.followers = userFollowers.length;
    stats.following = userFollowing.length;

    console.log('User stats updated:', stats);
  } catch (error) {
    console.error('Error loading user stats:', error);
  }
};

onMounted(async () => {
  if (store.currentUser.id === Number(id)) router.push({ name: 'AvisUser' });

  const user = await store.getUserById(id);
  username.value = user.username;
  email.value = user.email;

  await updateUserStats();
});
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header Navigation -->
    <AppHeader activeRoute="ShowUser" />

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
                <div class="w-full h-full rounded-full bg-purple-400 flex items-center justify-center text-white text-4xl font-bold">
                  {{ username.charAt(0).toUpperCase() }}
                </div>
              </div>
            </div>

            <div class="mt-4">
              <followOrUnfollow :profileId="Number(id)"  @follow="updateUserStats" />
            </div>
          </div>

          <div class="space-y-3">
            <div>
              <h2 class="text-2xl font-bold text-gray-900">{{ username }}</h2>
              <p class="text-gray-500">{{ email }}</p>
            </div>

            <!-- Stats -->
            <div class="flex gap-6 pt-4 border-t border-gray-100">
              <div class="cursor-default hover:bg-gray-50 px-3 py-2 rounded-lg transition">
                <span class="font-bold text-gray-900">{{ stats.posts }}</span>
                <span class="text-gray-600 ml-1">{{ stats.posts > 1 ? 'Posts' : 'Post' }}</span>
              </div>
              <div class="cursor-default hover:bg-gray-50 px-3 py-2 rounded-lg transition">
                <span class="font-bold text-gray-900">{{ stats.followers }}</span>
                <span class="text-gray-600 ml-1">Abonné{{ stats.followers > 1 ? 's' : '' }}</span>
              </div>
              <div class="cursor-default hover:bg-gray-50 px-3 py-2 rounded-lg transition">
                <span class="font-bold text-gray-900">{{ stats.following }}</span>
                <span class="text-gray-600 ml-1">Suivi{{ stats.following > 1 ? 's' : '' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Posts Section -->
      <div class="space-y-4">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-xl font-bold text-gray-900">Publications</h3>
          <span class="text-sm text-gray-500">{{ stats.posts }} avis</span>
        </div>
        <avisListforUser :id="id" />
      </div>
    </main>
  </div>
</template>