import axios from "axios";
import config from "./config";
import api from "./utils";

const { baseUrl } = config ;


export default {

    async register (data) {
        console.log(data)

        try {
           const res=  await api.post("/register", data)
            console.log(res.data)
            return res.data
        } catch (e) {
            this.error = e.response?.data?.message || e.message;
            throw e;
        }
    },

    async login (data) {
        console.log(data)
        try {
            const res=  await api.post("/login", data)
            console.log(res.data)
            localStorage.setItem("user", JSON.stringify( res.data ) );
            return res.data
        } catch (e) {
            this.error = e.response?.data?.message || e.message;
            throw e;
        }
    },

    async logout () {
        console.log()
        try {
           await api.post("/logout")

            localStorage.removeItem("user");

        } catch (e) {
            this.error = e.response?.data?.message || e.message;
            throw e;
        }
    },


};