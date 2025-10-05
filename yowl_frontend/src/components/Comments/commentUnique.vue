<script setup>
import { ref } from 'vue'
import {onMounted} from "vue";
import { useAvisStore } from "../../stores/Avis.js"
import commentUnique from "./commentUnique.vue"
import addComment from "./addComments.vue"

const props = defineProps({
  comment: {
    type: Object,
    required: true,
  },
})

console.log(props)
const store = useAvisStore()
const emit = defineEmits(["comment_updated", "comment_deleted", "comment_created"])
const openform= ref(false);
const editMode = ref(false);
const editedContent = ref(props.comment.content);
const likeCount = ref(0);
const dislikeCount = ref(0);

onMounted(async () => {
  const liketable= await store.getVotesByAvis(props.comment.id)
  likeCount.value=liketable.like
  dislikeCount.value=liketable.dislike
})

const toggleDislike = async  () => {

  const reset= await store.createVote(props.comment.id,
      {
        'vote': 'dislike',
      })
  dislikeCount.value = reset.dislike
  likeCount.value = reset.like
};
const toggleliKe = async  () => {

  const reset= await store.createVote(props.comment.id,
      {
        'vote': 'like',
      })
  likeCount.value = reset.like
  dislikeCount.value = reset.dislike

};

const enableEdit = () => {
  editMode.value = true;
  editedContent.value = props.comment.content;
}

// annuler modification
const cancelEdit = () => {
  editMode.value = false;
}

const handleCreateComment = () => {
  openform.value = false;
  emit("comment_created")
}

const saveEdit = async () => {
  const updated = await store.updateAvis(props.comment.id, {
    content: editedContent.value
  });
  if (updated) {
    props.comment.content = editedContent.value
    emit("comment_updated", updated)
    props.comment.content =editedContent.value
    emit("comment_updated")
    editMode.value = false;
  }
}

// supprimer commentaire
const deleteComment = async () => {
  showMenu.value = false;
  if (confirm("Êtes-vous sûr de vouloir supprimer ce commentaire ?")) {
    const deleted = await store.deleteAvis(props.comment.id);
    if (deleted) {
      emit("comment_deleted", props.comment.id)
    }
  }
   await store.deleteAvis(props.comment.id);
    emit("comment_deleted")
    alert("Deleted");

}

</script>

<template>

<div>
  {{ props.comment.user.username}}
</div>
  <div v-if="!editMode">
    {{ props.comment.content }}
  </div>
  <div v-else>
    <input v-model="editedContent" />
    <button @click="saveEdit">Enregistrer</button>
    <button @click="cancelEdit">Annuler</button>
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

  <div>
    {{ props.comment.replies.length}}
  </div>


  <button @click="toggleliKe" >
    Like
  </button>

  <button @click="toggleDislike" >
    Dislike
  </button>

  <div class="actions">
    <button @click="enableEdit">Modifier</button>
    <button @click="deleteComment">Supprimer</button>
    <button @click="openform = true">Répondre</button>
  </div>

 <addComment v-if="openform"
     :id="props.comment.id"
     @comment_created="handleCreateComment"
 />
  })
  <div v-if="props.comment.replies && props.comment.replies.length" >
    <commentUnique
        v-for="reply in props.comment.replies"
        :key="reply.id"
        :comment="reply"
    />
  </div>

</template>

<style scoped lang="scss">

</style>