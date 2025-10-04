<script setup>
import { ref } from 'vue'
import {onMounted} from "vue";
import { useAvisStore } from "../../stores/Avis.js"
import commentUnique from "../Comments/commentUnique.vue"
import addComment from "../Comments/addComments.vue"
import {reactive} from "vue";

const props = defineProps({
  id: {
    type: String,
    required: true,
  },
})
const store = useAvisStore();

const avisUnique= ref({})

const likeCount = ref(0);

const dislikeCount = ref(0);

const afficheLogin= ref(false);

const afficheCountComment= ref(false)

const openform= ref(false);

const editing = ref(false);

const editedContent = ref("");


onMounted(async () => {
  avisUnique.value = await store.fetchSingleAvis(props.id)
  afficheLogin.value = true
  afficheCountComment.value = true
  console.log(avisUnique.value)
  const liketable= await store.getVotesByAvis(props.id)
  likeCount.value=liketable.like
  dislikeCount.value=liketable.dislike
})

const handleCreateComment = async () => {
  openform.value = false;
  avisUnique.value = await store.fetchSingleAvis(props.id)

}

const handleDeleteComment = async () => {
  avisUnique.value = await store.fetchSingleAvis(props.id)

}

const toggleDislike = async  () => {

  const reset= await store.createVote(props.id,
      {
        'vote': 'dislike',
      })
  dislikeCount.value = reset.dislike
  likeCount.value = reset.like
};
const toggleliKe = async  () => {

  const reset= await store.createVote(props.id,
      {
        'vote': 'like',
      })
  likeCount.value = reset.like
  dislikeCount.value = reset.dislike

};

const startEdit = () => {
  editing.value = true;
  editedContent.value = avisUnique.value.content;  // on met le contenu actuel
};

const saveEdit = async () => {
  const updated = await store.updateAvis(avisUnique.value.id, {
    content: editedContent.value,
  });
  avisUnique.value.content = updated.content; // on met à jour l'affichage local
  editing.value = false;
};

const deleteAvis = async () => {
  const res = await store.deleteAvis(avisUnique.value.id);
  if (res) {
    alert("Commentaire supprimé !");
  }
};

</script>

<template>

  <h3>Nom de celui qui a posté</h3>

   <div v-if="afficheLogin">
     {{avisUnique.user.username}}
   </div>
  <div>
    {{avisUnique.title}}
  </div>
  <img :src="avisUnique.site_image" alt="">

  <div v-if="!editing">
    {{ avisUnique.content }}
  </div>
  <div v-else>
    <input v-model="editedContent" />
    <button @click="saveEdit">Enregistrer</button>
    <button @click="editing = false">Annuler</button>
  </div>

  <button v-if="!editing" @click="startEdit">
    Modifier
  </button>

  <button @click="deleteAvis">
    Supprimer
  </button>

  <div>
    {{avisUnique.site_title}}
  </div>

  <div>
    {{ avisUnique.site_url }}
  </div>

  <h3>Nombre de like</h3>
  <div>
    {{ likeCount}}
  </div>

  <h3>Nombre de dislike</h3>

  <div>
    {{ dislikeCount}}
  </div>
  <h3>Nombre de commentaire</h3>

  <div v-if="afficheCountComment">
    {{avisUnique.replies.length}}
  </div>

  <button @click="toggleliKe" >
    Like
  </button>

  <button @click="toggleDislike" >
    Dislike
  </button>


  <button @click="openform = true">Ajouter un commentaire </button>

  <addComment v-if="openform"
              :id="avisUnique.id"
              @comment_created="handleCreateComment"
  />

  <div v-if="avisUnique.replies && avisUnique.replies.length" >
    <commentUnique
        v-for="reply in avisUnique.replies"
        :key="reply.id"
        :comment="reply"
        @comment_created="handleCreateComment"
        @comment_deleted="handleDeleteComment"
    />
  </div>


</template>

<style scoped lang="scss">

</style>
