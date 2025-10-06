import { defineStore } from 'pinia'
import api, { removeToken, setToken } from '../api/utils';
import auth from '../api/auth';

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

        async getUserById(userId) {
            
            try {
                const response = await api.get(`${route}/${userId}/info`);
    
                console.log(`User ${userId} infos fetched succesfully`);
                
                return response.data;
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message;

                console.log(errorMessage);
            }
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
            alert("je suis dans le store")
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
                
                if(this.currentUser.id == id) {

                    removeToken();
                    localStorage.removeItem("user");
                    this.currentUser = null;
                }
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message;

                console.log(errorMessage);
            }
        },

        // admin only

        async makeAdmin(id, isAdmin ) {

            if (this.currentUser.id == id) {
                console.log('User is not allowed to change itself role');
                return false;
            }
            try {

                const resp = await api.put(`${route}/${id}/toggle_role`, { "is_admin" : isAdmin });
                console.log(resp.data.message);
                
                return true;
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message;

                console.log(errorMessage);
                return false;
            }
        }

    },
    persist: true,
})
  