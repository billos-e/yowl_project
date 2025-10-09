<template>

  <div >

    <main class="grid max-h-full place-items-center  px-6 py-24 sm:py-32 lg:px-4">

      <div class="text-center">

        <p class="text-base font-semibold text-purple-500">404</p>

        <h1 class="mt-4 text-5xl font-semibold tracking-10 text-balance text-purple-500 sm:text-7xl">Page non trouvée</h1>
        <p class="mt-6 text-lg font-medium text-pretty text-gray-400 sm:text-xl/8">Désolé nouus ne parvenons pas à accéder à cette page</p>
        <div class="mt-10 flex items-center justify-center gap-x-6">
          <router-link to="/" class="rounded-md bg-purple-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Revenir à la page d'accueil</router-link>
        </div>
      </div>

    </main>

  </div>
</template>

<script setup>
</script>

<style lang="scss" scoped>

</style>