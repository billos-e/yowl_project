<script setup>
 import { ref } from 'vue'
 import {onMounted} from "vue";
 import { useAvisStore } from "../../stores/Avis.js"
 import editAvis from "./editAvis.vue"

const props = defineProps({
  avis: {
    type: Object,
    required: true,
  },
})


 const store = useAvisStore();

 const likeCount = ref(0);
 const dislikeCount = ref(0);

 onMounted(async () => {
   const liketable= await store.getVotesByAvis(props.avis.id)

   likeCount.value=liketable.like
   dislikeCount.value=liketable.dislike
 })

 const toggleDislike = async  () => {

   const reset= await store.createVote(props.avis.id,
       {
         'vote': 'dislike',
       })
   dislikeCount.value = reset.dislike
   likeCount.value = reset.like
 };
 const toggleliKe = async  () => {

   const reset= await store.createVote(props.avis.id,
       {
         'vote': 'like',
       })
   likeCount.value = reset.like
   dislikeCount.value = reset.dislike

 };

</script>

<template>

  <h3>Celui qui a posté</h3>
  <div>
    {{ props.avis.user.username }}
  </div>

  <div>
    {{props.avis.title}}
  </div>

  <div>
    {{props.avis.content}}
  </div>

  <div>
    {{props.avis.site_title}}
  </div>

  <div>
     {{ props.avis.site_url }}
  </div>

 <div>
   {{ likeCount}}
 </div>

  <div>
    {{ dislikeCount}}
  </div>

  <div>
    {{props.avis.replies.length}}
  </div>

  <button @click="toggleliKe" >
    Like
  </button>

  <button @click="toggleDislike" >
    Dislike
  </button>

  <button>
    Modifier
  </button>

  <button>
    Supprimer
  </button>

  <editAvis
      :formData="props.avis"
  />
</template>

<style scoped lang="scss">

</style>
