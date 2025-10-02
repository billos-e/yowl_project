<script setup>
import HelloWorld from './components/HelloWorld.vue'
import authstor from './api/auth.js'
import {onMounted} from "vue";
import api from "./api/utils.js"


 const login = {


   email:'josueddsaltyfffuuffffomoedddnragbo@gmail.com',
   password:'12345678',


 }

const data = {

  title:'josueddsaltyfffuuffffomoedddnragbo@gmail.com',
  site_url:'https://www.figma.com/design/FGfQ9tYZtho6hK3RPThs9p/Page-personnel-et-page-unique-d-avis?node-id=298-746&t=I0QMUXJpJsG3Uhdy-0',
  content:'josueddsaltyfffuuffffomoedddnragbo@gmail.com',

}

 onMounted( async () => {

         const res=  await api.post("/avis", data)
   console.log(res.data)



 }

 )



</script>

<template>
  <div>
    <a href="https://vite.dev" target="_blank">
      <img src="/vite.svg" class="logo" alt="Vite logo" />
    </a>
    <a href="https://vuejs.org/" target="_blank">
      <img src="./assets/vue.svg" class="logo vue" alt="Vue logo" />
    </a>
  </div>
  <HelloWorld msg="Vite + Vue" />
</template>

<style scoped>
.logo {
  height: 6em;
  padding: 1.5em;
  will-change: filter;
  transition: filter 300ms;
}
.logo:hover {
  filter: drop-shadow(0 0 2em #646cffaa);
}
.logo.vue:hover {
  filter: drop-shadow(0 0 2em #42b883aa);
}
</style>
