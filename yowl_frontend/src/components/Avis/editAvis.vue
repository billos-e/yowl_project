<template>

  <form @submit.prevent="saveEdit" >

    <label for="nom">Description</label>
    <input type="text" id="nom" name="nom" v-model="content"  required><br><br>

    <button
        type="submit"
        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
    >
      Mettre a jour
    </button>

  </form>

</template>

<style scoped lang="scss">

</style>

<script setup >
import {onMounted} from "vue";
import { useAvisStore } from "../../stores/Avis.js"
import { ref } from 'vue';

const props = defineProps({
  formData: {
    type: Object,
    required: true,
  },
})

const content = ref(props.formData.content);

const store = useAvisStore();

const emit = defineEmits(["comment_updated", "canceled"])


const saveEdit = async () => {
  const updated = await store.updateAvis(props.formData.id, {
    content: content.value,
  });
  content.value = updated.content; // on met à jour l'affichage local
  emit("comment_updated");
};



</script>