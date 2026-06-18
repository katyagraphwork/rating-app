<template>
  <div>
    <h1 class="text-center">Рейтинги</h1>
    
    <div v-if="$store.state.dataPreLoading" style="text-align: center">
      <ProgressSpinner strokeWidth="4" style="width:50px;height:50px" />
    </div>
    
    <div v-else>
      <ConfirmDialog></ConfirmDialog>
      
      <DataView :layout="layout" :value="ratings">
        <template #grid="slotProps">
          <div class="grid grid-nogutter w-full">
            <div v-for="(item, index) in slotProps.items" :key="index" class="col-12 md:col-3" style="padding: .5em">
              <div class="product-grid-item card p-2 border-1 surface-border">
                <Card v-if="item">
                  <template #title>
                    {{ item.name }}
                  </template>
                  
                  <template #content>
                    <div v-if="item.gender == 1">
                      <img :alt="item.name" src="../assets/boy.png" style="width: 100px; display: block; margin: 0 auto;" />
                    </div>
                    <div v-else>
                      <img :alt="item.name" src="../assets/girl.png" style="width: 100px; display: block; margin: 0 auto;" />
                    </div>
                    <div class="mt-4" style="text-align: center">
                      Возраст: {{ getAge(item) }}
                    </div>
                    <div class="text-center text-sm text-500 mt-2">
                      {{ item.description }}
                    </div>
                  </template>
                  
                  <template #footer>
                    <div class="flex justify-content-center gap-2">
                      <Button class="p-button-danger p-button-rounded" icon="pi pi-trash" @click="delRating(item.id)" />
                      <Button class="p-button-primary p-button-rounded" icon="pi pi-cog" />
                    </div>
                  </template>
                </Card>
              </div>
            </div>
          </div>
        </template>
      </DataView>
    </div>

    <Paginator v-model:rows="rows" :rowsPerPageOptions="[2,5,10,50]" :totalRecords="total" @page="onPage($event)"></Paginator>
  </div>
</template>

<script>
import Paginator from 'primevue/paginator';
import DataView from 'primevue/dataview';
import ProgressSpinner from 'primevue/progressspinner';
import ConfirmDialog from 'primevue/confirmdialog';
import Button from "primevue/button";
import Card from 'primevue/card';

export default {
  name: "Rating",
  components: { Paginator, DataView, ProgressSpinner, ConfirmDialog, Button, Card },
  data() {
    return {
      rows: 5,
      layout: 'grid'
    }
  },
  methods: {
    onPage(event) {
      this.$store.state.pager.perPage = event.rows;
      this.$store.commit("setPage", event.page + 1);
      this.$store.dispatch('getRating');
    },
    getAge(item) {
      if (!item.birthday) return '';
      const now = new Date();
      const birthday = new Date(item.birthday);
      let year = now.getFullYear() - birthday.getFullYear();
      let month = now.getMonth() - birthday.getMonth();
      
      let year_text = year + ' лет';
      if ((year % 100 == 1) && year > 14) year_text = year + ' год';
      if ((year % 100 >= 2 && year % 100 <= 4)) year_text = year + ' года';
      if (year == 0) year_text = '';
      
      return year_text + ' ' + (month < 0 ? 0 : month) + ' мес.';
    },
    delRating(id) {
      this.$confirm.require({
        message: 'Вы действительно хотите удалить рейтинг (данное действие необратимо)?',
        header: 'Удаление рейтинга',
        icon: 'pi pi-exclamation-triangle',
        accept: () => {
          this.$store.dispatch('deleteRating', { id });
        }
      });
    }
  },
  computed: {
    ratings() { return this.$store.state.rating; },
    total() { return this.$store.state.pager.total || 0; }
  },
  mounted() {
    if (this.$store.state.loggedIn) {
      this.$store.dispatch('getRating');
    }
  }
}
</script>

<style scoped>
</style>