import { defineStore } from 'pinia'
import api, { setToken } from '../api/utils';
import auth from '../api/auth';
// import { register, login, logout } from "@/api/auth"

export const useUsersStore = defineStore('board', {
    state: () => ({
        users: [], 
        currentUser: null,
    }),
    actions: {
        async fetchAllUsers() {
            const users = await api.get('/user')
            
            this.users = users.data;
            console.log('All users fetched');
        },

        async doLogin(data) {
            const response = await auth.login(data);

            if (response) {
                this.currentUser = response.user;
                setToken(response.token);

                console.log(response.message);
            }
        },
        
        async doLogout() {
            await auth.logout();

            this.currentUser = null;            
        },

    },
})
  