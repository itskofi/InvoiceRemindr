import api from './api'

const reminderScheduleService = {
  fetchReminderSchedules() {
    return api.get('/reminder-schedules')
  },

  getReminderSchedule(id) {
    return api.get(`/reminder-schedules/${id}`)
  },

  createReminderSchedule(scheduleData) {
    return api.post('/reminder-schedules', scheduleData)
  },

  updateReminderSchedule(id, scheduleData) {
    return api.put(`/reminder-schedules/${id}`, scheduleData)
  },

  deleteReminderSchedule(id) {
    return api.delete(`/reminder-schedules/${id}`)
  },

  toggleReminderSchedule(id) {
    return api.patch(`/reminder-schedules/${id}/toggle`)
  }
}

export default reminderScheduleService
