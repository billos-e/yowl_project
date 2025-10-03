<script setup>

import HelloWorld from '../components/HelloWorld.vue'
import authstor from '../api/auth.js'
import {onMounted} from "vue";


const login = {
  // username: 'login',
  email:'josuetest@gmail.com',
  //   birthday: '1970-01-01',
  password:'12345678',
}


onMounted( async () => {
      // await store.createAvis(data)
      // await store.fetchAvis()
      // await store.updateAvis(1, data)
      // await store.deleteAvis(1)
      //  await store.fetchSingleAvis(2)
      // await authstor.login(login)


    }



)

</script>

<template>

  <HelloWorld msg="Vite + Vhomeue" />

</template>

<style scoped lang="scss">

</style>