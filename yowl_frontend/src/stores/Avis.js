import api from '../api/utils.js'
import {defineStore} from "pinia";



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

                return res.data;
            } catch (err) {
                this.error = err.response?.data?.message || err.message;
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
                await api.delete(`/avis/${id}`)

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

        }
    }
})