<template>
    <Breadcrumb :title="'Permissões do Usuário'"></Breadcrumb>
    <div v-if="loading">Carregando...</div>
  
    <!-- <form action="#" method="get" @submit.prevent="loadPermissions(1)" class="flex mt-4">
      <input type="text" name="filter" placeholder="Filtrar" v-model="filter" class="shadow appearance-none border rounded w-full py-2 px-3 mr-4 text-grey-darker">
      <select name="totalPerPage" v-model="totalPerPage" class="shadow appearance-none border rounded py-2 px-3 mr-4 text-grey-darker">
        <option value="4">4</option>
        <option value="10">10</option>
        <option value="15">15</option>
        <option value="50">50</option>
        <option value="100">100</option>
      </select>
      <button type="submit" class="flex-no-shrink p-2 border-2 rounded text-teal border-teal hover:text-white hover:bg-teal">Filtrar</button>
    </form> -->
  
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mb-4">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-800">
          <tr>
            <th class="py-3.5 px-4 text-sm font-normal text-left rtl:text-right text-gray-500 dark:text-gray-400">Name</th>
            <th class="py-3.5 px-4 text-sm font-normal text-left rtl:text-right text-gray-500 dark:text-gray-400">Descricão</th>
            <th class="py-3.5 px-4 text-sm font-normal text-left rtl:text-right text-gray-500 dark:text-gray-400">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-900">
          <tr v-for="permission in permissionsStore.permissions" :key="permission?.id">
            <td class="px-4 py-4 text-sm font-medium text-gray-700 dark:text-gray-200 whitespace-nowrap">{{ permission?.name }}</td>
            <td class="px-4 py-4 text-sm font-medium text-gray-700 dark:text-gray-200 whitespace-nowrap">{{ permission?.description }}</td>
            <td class="px-4 py-4 text-sm font-medium text-gray-700 dark:text-gray-200 whitespace-nowrap">
              <input type="checkbox" :checked="hasPermission(permission.name)" @click="handleCheckboxChange(permission, $event)">
            </td>
          </tr>
        </tbody>
      </table>
      <div>
        <form action="#" method="post" @submit.prevent="syncPermissions">
            <button type="submit" :disabled="loading"
                class="mt-4 w-full bg-slate-500 hover:bg-slate-400 text-white font-bold py-2 px-4 border-b-4 border-slate-700 hover:border-slate-500 rounded">
                <span v-if="loading">Enviando...</span>
                <span v-else>Sincronizar Permissões</span>
            </button>
        </form>
      </div>
    </div>
    <!-- <pagination :data="permissionsStore.meta" @loadPage="loadPermissions"></pagination> -->
  </template>

  <script lang="ts">
    import Breadcrumb from '@/ui/components/Breadcrumb.vue';
    import Pagination from '@/ui/components/Pagination.vue';
    import { useUsersStore } from '@/stores/users';
    import { usePermissionsStore } from '@/stores/permissions';
    import { computed, onMounted, ref } from 'vue';
    import { useRoute, useRouter } from 'vue-router'
    export default {
      components: {
        Breadcrumb,
        Pagination
      },
      setup() {
        const route             = useRoute();
        const router            = useRouter();
        const usersStore        = useUsersStore();
        const permissionsStore  = usePermissionsStore();
        const user              = ref(null);
        const loading           = ref(false);
        const filter            = ref('')
        const totalPerPage      = ref(50)

        onMounted(function () {
          if (usersStore.user === null) {
              return router.push({ name: 'admin.users.index' })
          }
          loadPermissions(1)
        })

        const loadPermissions = (page: number = 1) => {
          loading.value = true
          permissionsStore.getPaginate(page, filter.value, totalPerPage.value).finally(() => loading.value = false)
        }

        const hasPermission = (permissionName: string): boolean => {
          let hasPermission = false
          usersStore.user?.permissions.forEach((permission: any) => {
            if (permission.name === permissionName) {
              hasPermission = true
            }
          })

          return hasPermission
        }

        const handleCheckboxChange = (permission: Permission, event: Event) => {
            const target = event.target as HTMLInputElement
            if (target.checked) {
                usersStore.addPermissionOfUser(permission)
              return
            }
            usersStore.removePermissionOfUser(permission)
        }

        const syncPermissions = () => {
          loading.value = true
          usersStore.syncPermissions().then(() => {
              router.push({ name: 'admin.users.index' })
          }).finally(() => loading.value = false)
        }
        
        return {
          user,
          permissionsStore,
          hasPermission,
          handleCheckboxChange,
          syncPermissions
        }
      }
    }
  </script>
  