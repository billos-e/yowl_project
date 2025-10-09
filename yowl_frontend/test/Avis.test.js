import {describe, it, expect, beforeEach} from 'vitest'
import {mount} from '@vue/test-utils'
import AvisCard from "../src/components/Avis/avisCard.vue"

import {createPinia, setActivePinia} from "pinia";

describe('AvisCard Component', () => {
    let wrapper
    let fakeAvisCard

    beforeEach(() => {
        setActivePinia(createPinia())
    })

    fakeAvisCard = {
        id: 1,
        title: 'Campus France Bourses d\'études',
        content: 'Hello la team je viens de tomber sur cette opportunités qui est vraiment la meilleure de toute cette dernière décennie.',
        site_url: 'https://campusbourses.campusfrance.org/#/program/1292',
        site_title: 'CampusBourses - v1.4.9',
        site_image: null,
        user_id: 1,
        parent_id: null,
        created_at: '2025-10-09T13:22:52.000000Z',
        updated_at: '2025-10-09T13:22:52.000000Z',
        user: {
            id: 1,
            username: 'cadnel',
            email: 'ahodlendac@gmail.com',
            birthday: '2003-02-11T00:00:00.000000Z',
            is_admin: 1
        },
        replies: []
    }

    it('Devrait rendre le composant correctement', () => {
        wrapper = mount(AvisCard, {
            props: { avis: fakeAvisCard }
        })

        expect(wrapper.exists()).toBe(true)
    })
})