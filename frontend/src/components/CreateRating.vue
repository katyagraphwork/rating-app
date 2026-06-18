<template>
  <Dialog :key="$route.fullPath" v-model:visible="visible" :modal="true" :closable="true" :dismissableMask="true">
    <template #header>
      <div class="font-bold text-lg">Создание рейтинга</div>
    </template>

    <h5 class="mt-2 mb-1">Имя ребенка</h5>
    <span class="p-input-icon-left w-full">
      <i class="pi pi-user" style="position: relative; left: 10px; z-index: 1;"></i>
      <InputText v-model="name" placeholder="Имя" class="w-full pl-5" />
    </span>
    <small v-if="$store.state.validation.name" class="p-error block mt-1">
      {{ $store.state.validation.name }}
    </small>

    <h5 class="mt-3 mb-1">Описание</h5>
    <span class="p-input-icon-left w-full">
      <i class="pi pi-info-circle" style="position: relative; left: 10px; z-index: 1;"></i>
      <InputText v-model="description" placeholder="Комментарий" class="w-full pl-5" />
    </span>
    <small v-if="$store.state.validation.description" class="p-error block mt-1">
      {{ $store.state.validation.description }}
    </small>

    <h5 class="mt-3 mb-1">Дата рождения</h5>
    <Calendar v-model="birthday" dateFormat="dd.mm.yy" class="w-full" :showIcon="true" />
    <small v-if="$store.state.validation.birthday" class="p-error block mt-1">
      {{ $store.state.validation.birthday }}
    </small>

    <h5 class="mt-3 mb-1">Пол</h5>
    <div class="flex gap-4">
      <div class="field-radiobutton flex align-items-center gap-2">
        <RadioButton id="man" v-model="gender" value="1" />
        <label for="man">Мужской</label>
      </div>
      <div class="field-radiobutton flex align-items-center gap-2">
        <RadioButton id="woman" v-model="gender" value="0" />
        <label for="woman">Женский</label>
      </div>
    </div>
    <small v-if="$store.state.validation.gender" class="p-error block mt-1">
      {{ $store.state.validation.gender }}
    </small>

    <template #footer>
      <Button autofocus icon="pi pi-check" label="Создать" @click="create" class="p-button-success" />
    </template>
  </Dialog>
</template>

<script>
import Dialog from 'primevue/dialog';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Calendar from 'primevue/calendar';
import RadioButton from 'primevue/radiobutton';

export default {
  name: "CreateRating",
  components: { Dialog, InputText, Button, Calendar, RadioButton },
  data() {
    return {
      name: '',
      description: '',
      birthday: null,
      gender: ''
    }
  },
  computed: {
    visible: {
      get() {
        return this.$store.state.createRatingDialogVisible;
      },
      set(val) {
        this.$store.commit('setCreateRatingDialogVisible', val);
      }
    }
  },
  methods: {
    create() {
      let formattedDate = '';
      if (this.birthday) {
        const d = new Date(this.birthday);
        formattedDate = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
      }
      
      this.$store.dispatch('createRating', {
        name: this.name,
        description: this.description,
        birthday: formattedDate,
        gender: this.gender
      });
    },
  }
}
</script>