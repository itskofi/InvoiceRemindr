import api from './api'

export const importService = {
  async validateCsv(file) {
    const formData = new FormData()
    formData.append('csv_file', file)
    
    const response = await api.post('/import/validate', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    return response.data
  },

  async executeImport(file) {
    const formData = new FormData()
    formData.append('csv_file', file)
    
    const response = await api.post('/import/execute', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    return response.data
  }
}
