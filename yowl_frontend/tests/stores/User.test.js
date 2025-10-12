import { describe, it, expect, beforeEach, vi } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useUsersStore } from '../../src/stores/User'
import api from '../../src/api/utils'
import auth from '../../src/api/auth'

vi.mock('../../src/api/utils', () => ({
    default: {
        get: vi.fn(),
        post: vi.fn(),
        put: vi.fn(),
        delete: vi.fn()
    },
    setToken: vi.fn(),
    removeToken: vi.fn()
}))

vi.mock('../../src/api/auth', () => ({
    default: {
        register: vi.fn(),
        login: vi.fn(),
        logout: vi.fn()
    }
}))

describe('Users Store', () => {
    let store

    beforeEach(() => {
        setActivePinia(createPinia())
        store = useUsersStore()
        vi.clearAllMocks()
    })

    describe('fetchAllUsers', () => {
        it('devrait récupérer tous les utilisateurs avec succès', async () => {
            const mockUsers = [
                { id: 1, username: 'user1', email: 'user1@test.com', is_admin: 0 },
                { id: 2, username: 'user2', email: 'user2@test.com', is_admin: 1 }
            ]

            api.get.mockResolvedValue({ data: mockUsers })

            await store.fetchAllUsers()

            expect(api.get).toHaveBeenCalledWith('/user')
            expect(store.users).toEqual(mockUsers)
        })
    })

    describe('doLogin', () => {
        it('devrait connecter un utilisateur avec succès', async () => {
            const loginData = {
                email: 'test@example.com',
                password: 'password123'
            }

            const loginResponse = {
                user: { id: 1, username: 'testuser', email: 'test@example.com' },
                token: 'fake-jwt-token',
                message: 'Connexion réussie'
            }

            auth.login.mockResolvedValue(loginResponse)

            await store.doLogin(loginData)

            expect(auth.login).toHaveBeenCalledWith(loginData)
            expect(store.currentUser).toEqual(loginResponse.user)
        })
    })

    describe('doRegister', () => {
        it('devrait créer un compte utilisateur avec succès', async () => {
            const registerData = {
                username: 'newuser',
                email: 'new@example.com',
                password: 'password123',
                password_confirmation: 'password123',
                birthday: '1990-01-01'
            }

            const registerResponse = {
                user: { id: 3, username: 'newuser', email: 'new@example.com' },
                message: 'Inscription réussie'
            }

            auth.register.mockResolvedValue(registerResponse)

            const result = await store.doRegister(registerData)

            expect(auth.register).toHaveBeenCalledWith(registerData)
            expect(result).toBe(true)
        })
    })

    describe('changeInfos', () => {
        it('devrait modifier les informations utilisateur avec succès', async () => {
            const userId = 1
            const updates = {
                username: 'nouveaunom',
                birthday: '1995-05-15'
            }

            const updatedUser = {
                id: userId,
                username: 'nouveaunom',
                email: 'test@example.com',
                birthday: '1995-05-15'
            }

            api.put.mockResolvedValue({
                data: {
                    user: updatedUser,
                    message: 'Informations mises à jour'
                }
            })

            await store.changeInfos(userId, updates)

            expect(api.put).toHaveBeenCalledWith(`/user/${userId}`, updates)
            expect(store.currentUser).toEqual(updatedUser)
        })
    })

    describe('updatePassword', () => {
        it('devrait changer le mot de passe avec succès', async () => {
            const userId = 1
            const passwords = {
                password: 'oldpassword',
                newpassword: 'newpassword123'
            }

            const updatedUser = {
                id: userId,
                username: 'testuser',
                email: 'test@example.com'
            }

            api.put.mockResolvedValue({
                data: {
                    user: updatedUser,
                    message: 'Mot de passe mis à jour'
                }
            })

            await store.updatePassword(userId, passwords)

            expect(api.put).toHaveBeenCalledWith(`/user/${userId}/password`, passwords)
            expect(store.currentUser).toEqual(updatedUser)
        })
    })
})