<script setup>
import { RouterView } from 'vue-router';
import HelloWorld from './components/HelloWorld.vue'
import authstor from './api/auth.js'
import {onMounted} from "vue";
import {useAvisStore} from "./stores/Avis.js";

const store = useAvisStore()


    // const login = {
   // username: 'login',
   //email:'josuetest@gmail.com',
   // birthday: '1970-01-01',
  // password:'12345678',

 // }

const data = {

  // title:'je teste',
  // site_url:'https://www.figma.com/design/FGfQ9tYZtho6hK3RPThs9p/Page-personnel-et-page-unique-d-avis?node-id=298-746&t=I0QMUXJpJsG3Uhdy-0',
  content:'et puis quoi je teste hein',

}

 onMounted( async () => {
          // await store.createAvis(data)
            // await store.fetchAvis()
          // await store.updateAvis(1, data)
            // await store.deleteAvis(1)
           //  await store.fetchSingleAvis(2)


 }

 )



</script>

<template>
  <RouterView />
</template>
