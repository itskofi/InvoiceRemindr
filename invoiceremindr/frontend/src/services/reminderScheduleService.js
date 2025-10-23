import api from './api'

const reminderScheduleService = {
  fetchSchedules() {
    return api.get('/reminder-schedules')
  },

  getSchedule(id) {
    return api.get(`/reminder-schedules/${id}`)
  },

  createSchedule(scheduleData) {
    return api.post('/reminder-schedules', scheduleData)
  },

  updateSchedule(id, scheduleData) {
    return api.put(`/reminder-schedules/${id}`, scheduleData)
  },

  deleteSchedule(id) {
    return api.delete(`/reminder-schedules/${id}`)
  },

  toggleSchedule(id) {
    return api.patch(`/reminder-schedules/${id}/toggle`)
  }
}

export default reminderScheduleService
