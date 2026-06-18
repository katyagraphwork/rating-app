import { createStore } from 'vuex'
import router from '../router'

const backendUrl = process.env.VUE_APP_BACKEND_URL
const client_id = process.env.VUE_APP_CLIENT_ID
const client_secret = process.env.VUE_APP_CLIENT_SECRET

export default createStore({
  state: {
    user: null,
    token: null,
    preLoading: false,
    dataPreLoading: true,
    loginError: false,
    loggedIn: false,
    rating: [],
    pager: {
      currentPage: 1,
      perPage: 5,
      total: 0
    }
  },
  mutations: {
    setToken(state, token) {
      state.token = token
    },
    setUser(state, user) {
      state.user = user
    },
    setPreloading(state, isLoad) {
      state.preLoading = isLoad
    },
    setDataPreloading(state, isLoad) {
      state.dataPreLoading = isLoad
    },
    setLoginError(state, isError) {
      state.loginError = isError
    },
    setLoggedIn(state, isLoggedIn) {
      state.loggedIn = isLoggedIn
    },
    setRating(state, rating) {
      state.rating = rating
    },
    setPage(state, page) {
      state.pager.currentPage = page
    },
    setPager(state, pager) {
      state.pager = { ...state.pager, ...pager }
    },
    setPerPage(state, rows) {
      state.pager.perPage = rows
    },
    logout(state) {
      state.user = null
      state.token = null
      state.loggedIn = false
      state.rating = []
      localStorage.removeItem('token')
      router.push('/')
    }
  },
  actions: {
    auth({ commit, dispatch }, { login, password }) {
      commit('setPreloading', true)
      window.axios
        .post(
          backendUrl + '/OAuthController/Authorize',
          {
            username: login,
            password: password,
            grant_type: 'password'
          },
          {
            headers: {
              Authorization: 'Basic ' + window.btoa(client_id + ':' + client_secret)
            }
          }
        )
        .then((response) => {
          if (response.data.access_token) {
            commit('setToken', response.data.access_token)
            localStorage.setItem('token', response.data.access_token)
            commit('setLoggedIn', true)
            commit('setLoginError', false)
            dispatch('getUser')
          } else {
            commit('setLoginError', true)
            commit('setPreloading', false)
          }
        })
        .catch(() => {
          commit('setLoginError', true)
          commit('setPreloading', false)
        })
    },
    getUser({ commit, state }) {
      return window.axios
        .get(backendUrl + '/OAuthController/user', {
          headers: { Authorization: 'Bearer ' + state.token }
        })
        .then((response) => {
          commit('setUser', response.data)
          commit('setPreloading', false)
          router.push('/')
        })
        .catch(() => {
          commit('setLoggedIn', false)
        })
    },
    getRating({ commit, state }) {
      commit('setDataPreloading', true)
      const params = new URLSearchParams()
      params.append('per_page', state.pager.perPage)
      return window.axios
        .post(
          backendUrl + '/RatingApi/rating?page_group1=' + state.pager.currentPage,
          params,
          {
            headers: { Authorization: 'Bearer ' + state.token }
          }
        )
        .then((response) => {
          commit('setRating', response.data.ratings)
          commit('setPager', response.data.pager)
          commit('setDataPreloading', false)
        })
        .catch(() => {
          commit('setDataPreloading', false)
        })
    }
  }
})