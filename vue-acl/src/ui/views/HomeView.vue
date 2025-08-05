<template>
  <div class="w-full bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
    <div class="container flex mx-auto px-4">
      <!-- <span class="dark:text-white">User: {{ user?.name }}</span> -->
      <Card class="mb-4 mr-4" title="Usuários" :dataCount="userCountAll"></Card>
      <Card class="mb-4" title="Permissões" :dataCount="permissionCountAll"></Card>
    </div>
  </div>
</template>
<script lang="ts">
import { computed, onMounted } from 'vue';
import { useMeStore } from '@/stores/me';
import { useUsersStore } from '@/stores/users';
import { usePermissionsStore } from '@/stores/permissions';
import Card from '@/ui/components/Card.vue';
export default {
  name: 'Home',
  components: {
    Card,
  },
  setup() {
    const meStore = useMeStore();
    const usersStore = useUsersStore();
    const permissionsStore = usePermissionsStore();
    const userCountAll = computed(() => usersStore.userCountAll);
    const permissionCountAll = computed(() => permissionsStore.permissionCountAll);
    const user = computed(() => meStore.me);

    onMounted(() => {
      meStore.getMe();
      usersStore.getPaginate();
      permissionsStore.getPaginate();
    })

    return {
      user,
      userCountAll,
      permissionCountAll
    }
  }
}
</script>