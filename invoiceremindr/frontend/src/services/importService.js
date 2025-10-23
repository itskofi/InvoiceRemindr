import api from './api'

const importService = {
  async validateCsv(file) {
    const formData = new FormData()
    formData.append('csv_file', file)
    
    const response = await api.post('/import/validate', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    return response
  },

  async executeCsvImport(file) {
    const formData = new FormData()
    formData.append('csv_file', file)
    
    const response = await api.post('/import/execute', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    return response
  }
}

export default importService
