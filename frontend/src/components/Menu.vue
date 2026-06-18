<template>
  <div style="margin-bottom: 20px;">
    <Menubar :model="items" />
  </div>
</template>

<script>
import Menubar from 'primevue/menubar';
import router from "../router";

export default {
  name: "Menu",
  components: { Menubar },
  data() {
    return {
      items: [
        {
          label: 'Рейтинг',
          icon: 'pi pi-fw pi-chart-line',
          visible: false,
          items: [
            {
              label: 'Все рейтинги',
              icon: 'pi pi-fw pi-list',
              command: () => { router.push('/rating') }
            },
            {
              label: 'Создать рейтинг',
              icon: 'pi pi-fw pi-plus',
              command: () => {
                // Безопасный вызов мутации для открытия диалога
                this.$store.commit('setCreateRatingDialogVisible', true);
              }
            },
          ]
        },
        {
          label: '',
          icon: 'pi pi-fw pi-user',
          visible: false,
          items: [
            {
              label: 'Выход',
              icon: 'pi pi-fw pi-sign-out',
              command: () => { this.$store.commit('logout') }
            },
          ]
        },
        {
          label: 'Вход',
          visible: true,
          icon: 'pi pi-fw pi-sign-in',
          command: () => { router.push('/login') }
        },
      ]
    };
  },
  computed: {
    username() {
      return this.$store.state.user ? this.$store.state.user.username : '';
    },
    isLoggedIn() {
      return this.$store.state.loggedIn;
    }
  },
  watch: {
    username(newVal) {
      if (this.items[1]) this.items[1].label = newVal;
    },
    isLoggedIn(newVal) {
      this.items[0].visible = newVal;
      this.items[1].visible = newVal;
      this.items[2].visible = !newVal;
    }
  }
}
</script>