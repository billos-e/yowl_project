<script setup>
import {reactive} from "vue";
import {useAvisStore} from "../../stores/Avis.js";

const store = useAvisStore()

const formData = reactive({
  content: ' ',
})

const props = defineProps({
  id: {
    type: String,
    required: true,
  },
})
const emit = defineEmits(['comment_created'])


const addComments = async () => {
  if (!formData.content || formData.content.trim() === '') {
    return
  }

  await store.createAvis({
    parent_id: props.id,
    content: formData.content,

  })

  emit("comment_created")


}

</script>

<template>


  <form @submit.prevent="addComments" >



    <label for="nom">Description</label>
    <input type="text" id="nom" name="nom" v-model="formData.content"  required><br><br>

    <button
        type="submit"
        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
    >
      Créer
    </button>
  </form>

</template>

<style scoped lang="scss">

</style>