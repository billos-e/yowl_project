<script setup>
import {reactive} from "vue";
import {useAvisStore} from "../../stores/Avis.js";

const store = useAvisStore()

const formData = reactive({
  title: '',
  site_url: '',
  content: ' ',
})

const emit = defineEmits(['avis-created'])


const addAvis = async () => {
  if (!formData.title || formData.title.trim() === '' || !formData.site_url || formData.site_url.trim() === '' || !formData.content || formData.content.trim() === '') {
    return
  }

  await store.createAvis({
    title: formData.title,
    content: formData.content,
    site_url: formData.site_url,

  })



}

</script>

<template>


  <form @submit.prevent="addAvis" >

    <label for="url">Url</label>
    <input type="url" id="url"  v-model="formData.site_url" required><br><br>

    <label for="titre">Titre</label>
    <input type="text" id="email" name="email" v-model="formData.title" required><br><br>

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