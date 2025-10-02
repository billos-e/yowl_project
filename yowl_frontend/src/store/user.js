import { defineStore } from 'pinia'
import api from '../api/utils';
// import { register, login, logout } from "@/api/auth"

export const usersStore = defineStore('board', {
    state: () => ({
        users: [], 
        currentUser: null,
    }),
    actions: {
        async fetchAllUsers() {
            const users = await api.get('/user')
            
            this.users = users.data;
        },
    },
})
  