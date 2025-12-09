import api from "./utils";

export default {

    async register (data) {
        // console.log(data)

        try {
           const res =  await api.post("/register", data)
            console.log(res.data)
            return res.data
        } catch (e) {
            this.error = e.response?.data?.message || e.message;
            console.log(this.error);
            
            return null;
            // throw e;
        }
    },

    async login (data) {
        // console.log(data)
        try {
            const res =  await api.post("/login", data)
            // console.log(res.data)
            localStorage.setItem("user", JSON.stringify( res.data ) );

            console.log(res.data)
            return res.data
        } catch (e) {
            this.error = e.response?.data?.message || e.message;
            console.log(this.error);
            if(e.status == 403) alert(this.error)
            
            return null;
            // throw e;
        }
    },

    async logout () {
        console.log()
        try {
            const res = await api.post("/logout")

            console.log(res.data?.message);
            
            localStorage.removeItem("user");

        } catch (e) {
            this.error = e.response?.data?.message || e.message;
            // throw e;
            console.log(this.error);
        }
    },


};