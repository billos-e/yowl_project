import { describe, it, expect, beforeEach, vi } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useFollowStore } from '../../src/stores/Follow'
import api from '../../src/api/utils'

vi.mock('../../src/api/utils', () => ({
    default: {
        get: vi.fn(),
        post: vi.fn(),
        delete: vi.fn()
    }
}))

describe('Follow Store', () => {
    let store

    beforeEach(() => {
        setActivePinia(createPinia())
        store = useFollowStore()
        vi.clearAllMocks()
    })

    describe('checkIfFollowing', () => {
        it('devrait vérifier si on suit un utilisateur', async () => {
            const profileId = 5
            const mockResponse = { is_following: true }

            api.get.mockResolvedValue({ data: mockResponse })

            const result = await store.checkIfFollowing(profileId)

            expect(api.get).toHaveBeenCalledWith(`/is-following/${profileId}`)
            expect(result).toBe(true)
        })
    })

    describe('followUser', () => {
        it('devrait suivre un utilisateur avec succès', async () => {
            const profileId = 5
            const mockResponse = { message: 'Vous suivez maintenant cet utilisateur' }

            api.post.mockResolvedValue({ data: mockResponse })

            await store.followUser(profileId)

            expect(api.post).toHaveBeenCalledWith(`/users/${profileId}/follow`)
        })
    })

    describe('unfollowUser', () => {
        it('devrait se désabonner d\'un utilisateur avec succès', async () => {
            const profileId = 5
            const mockResponse = { message: 'Vous ne suivez plus cet utilisateur' }

            api.delete.mockResolvedValue({ data: mockResponse })

            await store.unfollowUser(profileId)

            expect(api.delete).toHaveBeenCalledWith(`/users/${profileId}/unfollow`)
        })
    })

    describe('followers', () => {
        it('devrait récupérer la liste des abonnés', async () => {
            const profileId = 5
            const mockFollowers = [
                { id: 1, username: 'follower1' },
                { id: 2, username: 'follower2' },
                { id: 3, username: 'follower3' }
            ]

            api.get.mockResolvedValue({ data: mockFollowers })

            const result = await store.followers(profileId)

            expect(api.get).toHaveBeenCalledWith(`/users/${profileId}/followers`)
            expect(result).toEqual(mockFollowers)
        })
    })

    describe('followings', () => {
        it('devrait récupérer la liste des abonnements', async () => {
            const profileId = 5
            const mockFollowings = [
                { id: 10, username: 'following1' },
                { id: 11, username: 'following2' }
            ]

            api.get.mockResolvedValue({ data: mockFollowings })

            const result = await store.followings(profileId)

            expect(api.get).toHaveBeenCalledWith(`/users/${profileId}/followings`)
            expect(result).toEqual(mockFollowings)
        })
    })
})