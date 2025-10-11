import { defineStore } from "pinia";
import api from '../api/utils.js'

export const useReportStore = defineStore("report", {
    actions: {

        async reportAvis(avisId) {
            const res = await api.post(`/avis/${avisId}/report`);
            return res.data;
        },


        async hasReported(avisId) {
            const res = await api.get(`/avis/${avisId}/has-reported`);
            return res.data.has_reported;
        },


        async fetchReports() {
            const res = await api.get(`/reports`);
            return res.data;
        },
    },
});
