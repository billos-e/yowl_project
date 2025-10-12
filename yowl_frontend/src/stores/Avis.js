import api from '../api/utils.js'
import {defineStore} from "pinia";
import { useToast } from "vue-toastification";



export const useAvisStore = defineStore("avis", {
    state: () => ({
        avisList: [],
        loading: false,
        error: null,
        selectedAvis: null,
    }),

    actions: {

        async fetchAvis(payload) {
            this.loading = true;
            console.log(payload)
            try {
                const res = await api.get(`/avis`, {
                    params: payload
                });
                this.avisList = res.data;
                console.log(res.data) ;

            } catch (err) {
                this.error = err.response?.data?.message || err.message;
            } finally {
                this.loading = false;
            }
        },


        async createAvis(payload) {
            this.loading = true;
            try {
                const res = await api.post("/avis", payload);
                await this.fetchAvis();
                const toast=useToast();
                if (!res.data.parent_id) {
                    toast.success("Votre avis a été publié ! Merci de contribuer à la communauté")
                }

                return res.data;
            } catch (err) {
                this.error = err.response?.data?.message || err.message;
                const toast=useToast();

                toast.error("Oups… Impossible de publier. Essayez à nouveau ")

                throw err;
            } finally {
                this.loading = false;
            }
        },

        async updateAvis(id, payload) {
            this.loading = true
            this.error = null
            try {
                const res = await api.put(`/avis/${id}`, payload);
                await this.fetchAvis()
                const toast=useToast();
                if (!res.data.parent_id) {
                    toast.success("Votre avis a été mis à jour avec succès ")

                }
                return res.data
            } catch (e) {
                this.error = e.response?.data?.message || e.message;
                throw e;
            } finally {
                this.loading = false
            }
        },

        async deleteAvis(id) {
            this.loading = true
            this.error = null
            try {
              const res=  await api.delete(`/avis/${id}`)
                const toast=useToast();
                if (res.data.message) {
                    toast.success("Votre avis a été supprimé , vous pouvez toujours en poster un nouveau !")

                }
                await this.fetchAvis()

            } catch (e) {
                this.error = e.response?.data?.message || e.message;
                throw e;
            } finally {
                this.loading = false
            }
        },

        async fetchSingleAvis(id) {
            this.loading = true
            this.error = null
            try {
                const response = await api.get(`/avis/${id}`)
                this.selectedAvis = response.data
                // console.log(this.selectedAvis)
                return response.data
            } catch (e) {
                this.error = e.response?.data?.message || e.message;
                throw e;
            } finally {
                this.loading = false
            }
        },

        async createVote(id, payload) {
            this.loading = true
            this.error = null
            try {
                const response = await api.post(`/avis/${id}/vote`, payload  )
                return response.data
            } catch (e) {
                this.error = e.response?.data?.message || e.message;
                throw e;
            } finally {
                this.loading = false
            }
        },

        async getVotesByAvis(id) {
            this.loading = true
            this.error = null
            try {
                const response = await api.get(`/avis/${id}/vote`)
                return response.data
            } catch (e) {
                this.error = e.response?.data?.message || e.message;
                throw e;
            } finally {
                this.loading = false
            }

        },

        async getAvisByUser(id) {
            this.loading = true
            this.error = null
            try {
                const response = await api.get(`/user/${id}`)
                return response.data
            } catch (e) {
                this.error = e.response?.data?.message || e.message;
                throw e;
            } finally {
                this.loading = false
            }

        },
        async fetchAllVotes() {
            this.loading = true;
            try {
                const res = await api.get(`/allVotes`);
                return res.data

            } catch (err) {
                this.error = err.response?.data?.message || err.message;
            } finally {
                this.loading = false;
            }
        },
    },

    persist: true,
})