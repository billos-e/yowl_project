import api from '../api/utils.js'
import {defineStore} from "pinia";


export const useFollowStore = defineStore('follow', {

    actions: {

        async checkIfFollowing(profileId) {
            try {
                const res = await api.get(`/is-following/${profileId}`)
                return res.data.is_following
            } catch (error) {
                console.error(error.response?.data?.message || error.message)
                return false
            }
        },


        async followUser(profileId) {
            try {
                const res = await api.post(`/users/${profileId}/follow`)
                console.log(res.data.message)
            } catch (error) {
                console.error(error.response?.data?.message || error.message)
            }
        },


        async unfollowUser(profileId) {
            try {
                const res = await api.delete(`/users/${profileId}/unfollow`)
                console.log(res.data.message)
            } catch (error) {
                console.error(error.response?.data?.message || error.message)
            }
        },

        async followers(profileId) {
            try {
                const res = await api.get(`/users/${profileId}/followers`)
                return res.data
            } catch (error) {
                console.error(error.response?.data?.message || error.message)
            }
        },

        async followings(profileId) {
            try {
                const res = await api.get(`/users/${profileId}/followings`)
                return res.data
            } catch (error) {
                console.error(error.response?.data?.message || error.message)
            }
        }
    }
})
