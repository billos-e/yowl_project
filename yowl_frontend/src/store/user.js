import { defineStore } from 'pinia'
import api from "@/api/utils";
import { register, login, logout } from "@/api/auth"

export const useBoardStore = defineStore('board', {
    state: () => ({
    users: [], 
    currentUser: null,
  }),
  actions: {
    
  }
})
  