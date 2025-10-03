import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import AddAvisView from '../views/AddAvisView.vue';
import AllAvisView from '../views/AllAvisView.vue';
import AvisUniqueView from '../views/AvisUniqueView.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView,
    },

    {
        path: '/addAvis',
        name: 'AddAvis',
        component: AddAvisView,
    },

    {
        path: '/allAvis',
        name: 'AllAvis',
        component: AllAvisView,
    },

    {
        path: '/avis/:id',
        name: 'AvisUnique',
        component: AvisUniqueView , props:true
    },
];

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
});

export default router;

