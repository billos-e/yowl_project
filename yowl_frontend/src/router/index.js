import { createRouter, createWebHistory } from 'vue-router'
import HelloWorld from '../components/HelloWorld.vue'
import TestItem from '../components/TestItem.vue'


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
		{
			path: "/home",
			name: "home",
			component: HelloWorld,
		},		
		{
			path: "/",
			name: "test",
			component: TestItem,
		},		
	],

	
})

export default router
