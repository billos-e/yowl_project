import { defineStore } from 'pinia'
import api, { removeToken, setToken } from '../api/utils';
import auth from '../api/auth';
import { useToast } from "vue-toastification";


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
                const toast = useToast();
                toast.success(`Bienvenue ${response.user.username} ! Votre compte a été créé.`)
                return true;
            }
            return false;
        },

        async verifyMail(query) {
            const { id, hash, expires, signature } = query;

            try {
                const response = await api.get(`/email/verify/${id}/${hash}`, {
                    params: { expires, signature }
                });
                
                const mes = response.data.message;
                const toast = useToast();
                
                if(response.status == 200) {
                    toast.success(mes);
                } else {
                    toast.error(mes)
                }
                return mes
            } catch (error) {
                console.log(
                    error.response?.data?.message || error.message || 'Erreur de vérification'
                );
            }
        },

        async doLogin(data) {
            const response = await auth.login(data);

            if (response) {
                this.currentUser = response.user;
                setToken(response.token);
                const toast = useToast();
                toast.success(`Salut ${response.user.username} ! Vous êtes connecté.`)
                console.log(response.message);
            }else{
                const toast = useToast();
                toast.error('Oups, Informations incorrectes')
            }
        },

        async resetPass(data) {
            try {
                const response = await api.post('/password/reset', data);
                
                const mes = response.data.message;
                const toast = useToast();
                console.log(mes);
                
                if(response.status == 200) {
                    toast.success(mes);
                    return true
                } else {
                    toast.error(mes)
                }
                
            } catch (error) {
                console.log(
                    error.response?.data?.message || error.message || 'Erreur lors de réinitialisation'
                );
            }
            return false
        },
        
        async doLogout() {
            await auth.logout();

            removeToken();
            this.currentUser = null;
            const toast = useToast();
            toast.error('Vous êtes déconnecté. À bientôt !')
            window.location.href = '/allavis'
        },

        // method user 

        async passwordForget (email) {
            try {
                const response = await api.post('/password/forgot', {
                    "email": email
                })

                return response.data.message;

            } catch (error) {
                const mes = error.response?.data?.message || error.message || 'Erreur lors de réinitialisation'
                
                console.log(mes);
                return mes;
            }
        },

        async sendVerificationMail (email) {
            
            try {
                const response = await api.post('/email/resend', {
                    "email": email
                })

                const mes = response.data.message;
                const toast = useToast();
                console.log(mes);
                
                if(response.status == 200) {
                    toast.success(mes);
                } else {
                    toast.error(mes)
                }
                
                return mes;

            } catch (error) {
                const mes = error.response?.data?.message || error.message || 'Erreur lors de réinitialisation'
                
                console.log(mes);
                return mes;
            }
        },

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

            if (this.currentUser.id === id) {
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
  