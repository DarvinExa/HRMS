import api from './api'

export const authService = {
  register(payload) {
    // payload: { name, email, password, password_confirmation }
    return api.post('/auth/register', payload).then((r) => r.data)
  },
  login(payload) {
    // payload: { email, password }
    return api.post('/auth/login', payload).then((r) => r.data)
  },
  logout() {
    return api.post('/auth/logout').then((r) => r.data)
  },
  me() {
    return api.get('/auth/me').then((r) => r.data.data)
  },
}
