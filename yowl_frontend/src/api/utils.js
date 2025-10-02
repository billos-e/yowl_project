import axios from "axios";
import config from "./config.js";

const  baseUrl  = config ;

function getToken() {
    const user = JSON.parse(localStorage.getItem("user"));
    if (user) {
        return user.token;
    }
    return "";
}

const api = axios.create({
    baseURL: "http://127.0.0.1:8000/api",
    headers: {
        "Content-Type": "application/json",
        Authorization: getToken()
            ? `Bearer ${getToken()}`
            : ""
    }
});


export const setToken = (token) => {
    localStorage.setItem("token", token);
    api.defaults.headers.Authorization = `Bearer ${token}`;
};

export default api;