import { defineStore } from 'pinia'
import api, { removeToken, setToken } from '../api/utils';
import auth from '../api/auth';
// import { register, login, logout } from "@/api/auth"
const route = '/user';

export const useUsersStore = defineStore('board', {
    state: () => ({
        users: [], 
        currentUser: null,
    }),
    actions: {
        async fetchAllUsers() {
            const users = await api.get(route)
            
            this.users = users.data;
            console.log('All users fetched');
        },

        // auth methods

        async doRegister(data) {
            const response = await auth.register(data);

            if (response) {
                console.log(response.message);
                
                return true;
            }
            return false;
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

            removeToken();
            this.currentUser = null;            
        },

        // method user 

        async changeInfos(id, data) {
            try {

                const resp = await api.put(`${route}/${id}`, data);
    
                console.log(resp.data.message);
                
                this.currentUser = resp.data.user;
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message;

                console.log(errorMessage);
            }
        },

        async updatePassword(id, passwords) {
            try {

                const resp = await api.put(`${route}/${id}/password`, passwords);
    
                console.log(resp.data.message);
                
                this.currentUser = resp.data.user;
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message;

                console.log(errorMessage);
            }
        },

        async deleteUser(id) {
            try {

                const resp = await api.delete(`${route}/${id}`);
                console.log(resp.data.message);
                
                removeToken();
                localStorage.removeItem("user");
                this.currentUser = null;
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message;

                console.log(errorMessage);
            }
        }

    },
})
  