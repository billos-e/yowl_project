import axios from "axios";
import config from "./config.js";

const  base_url  = config.apiBaseURL ;

function getToken() {
    const user = JSON.parse(localStorage.getItem("user"));
    if (user) {
        return user.token;
    }
    return "";
}

const api = axios.create({
    baseURL: base_url,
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

export const removeToken = () => {
    localStorage.removeItem("token");
    api.defaults.headers.Authorization = 'Bearer ';
}

export default api;