<template>
  <div id="app">
    <Menu />
    <CreateRating /> 
    <router-view :key="$route.fullPath" />
  </div>
</template>

<script>
import Menu from "./components/Menu.vue";
import CreateRating from "./components/CreateRating.vue";

export default {
  name: 'App',
  components: {
    Menu,
    CreateRating
  },
  mounted() {
    const token = localStorage.getItem('token');
    if (token) {
      this.$store.commit('setToken', token);
      this.$store.dispatch('getUser');
    }
  }
};
</script>