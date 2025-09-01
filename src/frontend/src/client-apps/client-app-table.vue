<template>
  <div class="container">
    <loading-cover :loading="loading">
      <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2>{{ $t('Clients Access') }}</h2>
        <button class="btn btn-primary" @click="refreshApps">
          <fa icon="sync" :spin="loading" fixed-width/>
          {{ $t('Refresh') }}
        </button>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="thead-light">
            <tr>
              <th width="25%">{{ $t('Clients') }}</th>
              <th width="20%">{{ $t('Last access') }}</th>
              <th width="20%">{{ $t('IP Adresss') }}</th>
              
            </tr>
          </thead>
          <tbody>
            <tr v-for="app in apps" :key="app.id" class="pointer">
              <td>
                <h5 class="mb-1">{{ app.caption }}</h5>
                <small class="text-muted">
                  {{ app.name !== app.caption ? app.name + ' / ' : '' }}
                </small>
              </td>
              <td>
                <div>{{ app.lastAccessDate | formatDateTime }}</div>
              </td>
              <td>{{ $t('IP') }}: {{ app.lastAccessIpv4 }}</td>
             
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="!loading && apps.length === 0" class="text-center py-5">
        <fa icon="box-open" size="3x" class="text-muted mb-3"/>
        <h4>{{ $t('No client found') }}</h4>
        <p class="text-muted">{{ $t('You have no registered client yet') }}</p>
      </div>

      

     
    </loading-cover>
  </div>
</template>

<script>
import ButtonLoadingDots from "../common/gui/loaders/button-loading-dots.vue";
import Switches from "vue-switches";
// import Vue from "vue";
// import {successNotification, warningNotification} from "../common/notifier";
import AccessIdChooser from "../access-ids/access-id-chooser";

export default {
  components: {
    AccessIdChooser,
    Switches,
    ButtonLoadingDots
  },
  data() {
    return {
      loading: false,
      saving: false,
      apps: [],
      editingApp: null,
      deleteConfirm: false,
      assignAccessIds: false
    };
  },
  mounted() {
    this.loadApps();
  },
  methods: {
    async loadApps() {
      this.loading = true;
      try {
        const response = await this.$http.get('client-apps');
        this.apps = response.body;
      } catch (error) {
        this.$error(this.$t('Failed to load client applications'));
      } finally {
        this.loading = false;
      }
    },
    refreshApps() {
      this.loadApps();
    },
   
  }
};
</script>

<style scoped>
.table-responsive {
  min-height: 300px;
}

.pointer {
  cursor: pointer;
}

.badge {
  font-size: 0.8em;
  font-weight: normal;
}
</style>