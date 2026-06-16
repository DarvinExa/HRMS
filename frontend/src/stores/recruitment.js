import { defineStore } from 'pinia'
import { jobPostingsApi, candidatesApi, applicationsApi } from '@/services/resource.service'

// Store rekrutmen: lowongan, kandidat, lamaran, dan perpindahan stage.
export const useRecruitmentStore = defineStore('recruitment', () => {
  async function createJob(payload) {
    const res = await jobPostingsApi.create(payload)
    return res.data || res
  }

  async function createCandidate(payload) {
    const res = await candidatesApi.create(payload)
    return res.data || res
  }

  async function createApplication(payload) {
    const res = await applicationsApi.create(payload)
    return res.data || res
  }

  async function moveStage(id, stage) {
    const res = await applicationsApi.update(id, { stage })
    return res.data || res
  }

  return { createJob, createCandidate, createApplication, moveStage }
})
