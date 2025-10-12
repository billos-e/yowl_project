import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import AddAvisView from '../views/AddAvisView.vue';
import AllAvisView from '../views/AllAvisView.vue';
import AvisUniqueView from '../views/AvisUniqueView.vue';
import RegisterView from '../views/RegisterView.vue';
import LoginView from '../views/LoginView.vue';
import AdminDashboard from '../views/AdminDashboard.vue';
import UserAvis from '../views/UserAvis.vue';
import EditInfos from '../views/EditInfos.vue';
import UserDetails from '../views/UserDetails.vue';
import AlluserView from '../views/AlluserView.vue';
import NotFoundView from '../views/NotFoundView.vue';
import VerifyEmail from '../views/VerifyEmail.vue';
import ResetPassword from '../views/ResetPassword.vue';
import ForgotPassword from '../views/ForgotPassword.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView,
    },

    {
        path: '/verify-email',
        name: 'verify',
        component: VerifyEmail,
    },

    {
        path: '/reset-password',
        name: 'resetPass',
        component: ResetPassword,
    },

    {
        path: '/forgot-password',
        name: 'forgotPass',
        component: ForgotPassword,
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

    {
        path: '/register',
        name: 'Register',
        component: RegisterView,
    },

    {
        path: '/login',
        name: 'Login',
        component: LoginView,
    },

    {
        path: '/user',
        name: 'AvisUser',
        component: UserAvis,
    },

    {
        path: '/user/edit',
        name: 'EditUser',
        component: EditInfos,
    },

    {
        path: '/user/:id',
        name: 'ShowUser',
        component: UserDetails,
    },

    {
        path: '/admin',
        name: 'Admin',
        component: AdminDashboard,
    },

    {
        path: '/allUser',
        name: 'AllUser',
        component: AlluserView,
    },

    {
        path: '/404',
        name: 'NotFound',
        component: NotFoundView,
    },
    {
        path: "/:catchAll(.*)",
        redirect: '/404',
    }
];

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
});

export default router;

