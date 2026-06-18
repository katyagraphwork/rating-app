<template>
  <div class="signin-container">
    <h2>Войти в систему</h2>
    <form @submit.prevent="login">
      <div class="form-group">
        <label>Логин (Email):</label>
        <input type="text" v-model="form.login" required placeholder="example@mail.ru" />
      </div>
      <div class="form-group">
        <label>Пароль:</label>
        <input type="password" v-model="form.password" required placeholder="••••••••" />
      </div>
      <p v-if="errorPassword" class="error">Неверный логин или пароль</p>
      <button type="submit" :disabled="preLoading">
        {{ preLoading ? 'Вход...' : 'Войти' }}
      </button>
    </form>
  </div>
</template>

<script>
import { mapState } from 'vuex';

export default {
  name: 'SigninPage',
  data() {
    return {
      form: {
        login: '',
        password: ''
      }
    };
  },
  computed: {
    ...mapState(['preLoading', 'errorPassword'])
  },
  methods: {
    login() {

      this.$store.dispatch('auth', this.form);
    }
  },
  watch: {
    '$store.state.token'(newToken) {
      if (newToken) {
        this.$router.push({ name: 'homepage' });
      }
    }
  }
}
</script>

<style scoped>
.signin-container { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
.form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
.form-group label { margin-bottom: 5px; font-weight: bold; }
.form-group input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
button { padding: 10px; background-color: #42b983; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
button:disabled { background-color: #aaa; }
.error { color: red; font-size: 14px; }
</style>