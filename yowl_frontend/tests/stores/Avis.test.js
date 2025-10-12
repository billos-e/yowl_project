import { describe, it, expect, beforeEach, vi } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useAvisStore } from '../../src/stores/Avis'
import api from '../../src/api/utils'

vi.mock('../../src/api/utils', () => ({
    default: {
        get: vi.fn(),
        post: vi.fn(),
        put: vi.fn(),
        delete: vi.fn()
    }
}))

describe('Avis Store', () => {
    let store

    beforeEach(() => {
        setActivePinia(createPinia())
        store = useAvisStore()
        vi.clearAllMocks()
    })

    describe('fetchAvis', () => {
        it('devrait récupérer la liste des avis avec succès', async () => {
            const mockAvis = [
                { id: 1, title: 'Premier avis', content: 'Contenu', site_url: 'https://example.com' },
                { id: 2, title: 'Deuxième avis', content: 'Contenu', site_url: 'https://test.com' }
            ]

            api.get.mockResolvedValue({ data: mockAvis })
            await store.fetchAvis()

            expect(api.get).toHaveBeenCalledWith('/avis', { params: undefined })
            expect(store.avisList).toEqual(mockAvis)
            expect(store.loading).toBe(false)
            expect(store.error).toBeNull()
        })
    })

    describe('createAvis', () => {
        it('devrait créer un avis avec succès', async () => {
            const newAvisData = {
                title: 'Mon nouvel avis',
                content: 'Contenu de mon avis',
                site_url: 'https://example.com'
            }

            const createdAvis = {
                id: 3,
                ...newAvisData,
                user: { id: 1, username: 'testuser' },
                created_at: '2025-01-15T10:00:00Z'
            }

            api.post.mockResolvedValue({ data: createdAvis })
            api.get.mockResolvedValue({ data: [createdAvis] })

            const result = await store.createAvis(newAvisData)

            expect(api.post).toHaveBeenCalledWith('/avis', newAvisData)
            expect(result).toEqual(createdAvis)
            expect(api.get).toHaveBeenCalledWith('/avis', { params: undefined })
            expect(store.loading).toBe(false)
        })
    })

    describe('updateAvis', () => {
        it('devrait mettre à jour un avis avec succès', async () => {
            const avisId = 1
            const updates = {
                content: 'Contenu modifié'
            }

            const updatedAvis = {
                id: avisId,
                title: 'Titre original',
                content: 'Contenu modifié',
                site_url: 'https://example.com',
                user: { id: 1, username: 'testuser' },
                created_at: '2025-01-15T10:00:00Z'
            }

            api.put.mockResolvedValue({ data: updatedAvis })
            api.get.mockResolvedValue({ data: [updatedAvis] })

            const result = await store.updateAvis(avisId, updates)

            expect(api.put).toHaveBeenCalledWith(`/avis/${avisId}`, updates)
            expect(result).toEqual(updatedAvis)
            expect(api.get).toHaveBeenCalledWith('/avis', { params: undefined })
            expect(store.loading).toBe(false)
        })
    })

    describe('deleteAvis', () => {
        it('devrait supprimer un avis avec succès', async () => {
            const avisId = 1

            api.delete.mockResolvedValue({
                data: { message: 'Avis supprimé avec succès' }
            })
            api.get.mockResolvedValue({ data: [] })

            await store.deleteAvis(avisId)

            expect(api.delete).toHaveBeenCalledWith(`/avis/${avisId}`)
            expect(api.get).toHaveBeenCalledWith('/avis', { params: undefined })
            expect(store.loading).toBe(false)
        })
    })

    describe('createVote', () => {
        it('devrait créer un vote like avec succès', async () => {
            const avisId = 1
            const voteData = { vote: 'like' }
            const voteResponse = { like: 6, dislike: 2 }

            api.post.mockResolvedValue({ data: voteResponse })

            const result = await store.createVote(avisId, voteData)

            expect(api.post).toHaveBeenCalledWith(`/avis/${avisId}/vote`, voteData)
            expect(result).toEqual(voteResponse)
            expect(store.loading).toBe(false)
        })

        it('devrait créer un vote dislike avec succès', async () => {
            const avisId = 1
            const voteData = { vote: 'dislike' }
            const voteResponse = { like: 5, dislike: 3 }

            api.post.mockResolvedValue({ data: voteResponse })

            const result = await store.createVote(avisId, voteData)

            expect(api.post).toHaveBeenCalledWith(`/avis/${avisId}/vote`, voteData)
            expect(result).toEqual(voteResponse)
            expect(store.loading).toBe(false)
        })
    })
})