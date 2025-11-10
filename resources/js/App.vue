<template>
  <div>
    <AdminNav v-if="isAdminRoute" />
    <router-view></router-view>
  </div>
</template>

<script>
import AdminNav from './Components/AdminNav.vue';

export default {
  name: 'App',
  components: {
    AdminNav
  },
  computed: {
    isAdminRoute() {
      return this.$route.path.startsWith('/admin');
    }
  }
};
</script>