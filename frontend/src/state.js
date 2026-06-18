import { createStore } from "vuex";
import router from "./router";

const store = createStore({
  state: {
    user: { id: 1, username: "Администратор" }, 
    token: "fake_token_for_screenshots",      
    preLoading: false,
    dataPreLoading: false,                   
    loginError: false,
    loggedIn: true,                            
    rating: [
      { id: 1, name: "Алексей Иванов", description: "Высокие показатели в учебе", birthday: "2018-03-12", gender: "1" },
      { id: 2, name: "Мария Петрова", description: "Призер творческих конкурсов", birthday: "2019-07-25", gender: "0" },
      { id: 3, name: "Дмитрий Сидоров", description: "Успехи в спортивных секциях", birthday: "2017-11-05", gender: "1" }
    ],
    pager: {
      currentPage: 1,
      perPage: 5,
      pageCount: 1,
      total: 3             
    },
    validation: {},
    createRatingDialogVisible: false,
  },
  mutations: {
    setToken(state, token) { state.token = token; },
    setUser(state, user) { state.user = user; },
    setPreloading(state, is_load) { state.preLoading = is_load; },
    setDataPreloading(state, is_load) { state.dataPreLoading = is_load; },
    setLoginError(state, isError) { state.loginError = isError; },
    setLoggedIn(state, isLoggedIn) { state.loggedIn = isLoggedIn; },
    setRating(state, rating) { state.rating = rating; },
    setPage(state, page) { state.pager.currentPage = page; },
    setPager(state, pager) { state.pager = pager; },
    setPerPage(state, rows) { state.pager.perPage = rows; },
    setValidation(state, validation) { state.validation = validation; },
    setCreateRatingDialogVisible(state, visible) { state.createRatingDialogVisible = visible; },
    logout(state) {
      state.user = null;
      state.token = null;
      state.loggedIn = false;
      state.rating = [];
      localStorage.removeItem('token');
      router.push('/');
    },
  },
  actions: {

    auth(context, { login }) {
      context.commit('setPreloading', true);
      setTimeout(() => {
        context.commit('setToken', "fake_token");
        context.commit('setLoggedIn', true);
        context.commit('setUser', { id: 1, username: login || "Администратор" });
        context.commit('setPreloading', false);
        router.push('/rating');
      }, 300);
    },

    getUser(context) {
      context.commit('setLoggedIn', true);
      context.commit('setUser', { id: 1, username: "Администратор" });
      return Promise.resolve();
    },

    getRating(context) {
      context.commit('setDataPreloading', false);
      return Promise.resolve();
    },

    createRating(context, { name, description, birthday, gender }) {
      if (!name || name.length < 3) {
        context.commit('setValidation', { name: "Имя должно содержать не менее 3 символов" });
        return;
      }

      const newRating = {
        id: Date.now(),
        name,
        description,
        birthday: birthday || "2020-01-01",
        gender
      };
      
      context.state.rating.push(newRating);
      context.state.pager.total = context.state.rating.length;
      
      context.commit("setValidation", {});
      context.commit('setCreateRatingDialogVisible', false);
      router.push('/rating');
    },
    deleteRating(context, { id }) {
      context.state.rating = context.state.rating.filter(r => r.id !== id);
      context.state.pager.total = context.state.rating.length;
      return Promise.resolve();
    }
  }
});

export default store;