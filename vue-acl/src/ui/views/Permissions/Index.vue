<template>
  <Breadcrumb title="Permissões"></Breadcrumb>
  <div
    class="w-full p-4 text-center bg-white border border-gray-200 rounded-lg shadow sm:p-8 dark:bg-gray-800 dark:border-gray-700 mb-4"
  >
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
      <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead
          class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
        >
          <tr>
            <th scope="col" class="px-6 py-3">Nome</th>
            <th scope="col" class="px-6 py-3">
              <div class="flex items-center">
                Descrição
                <a href="#"
                  ><svg
                    class="w-3 h-3 ms-1.5"
                    aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      d="M8.574 11.024h6.852a2.075 2.075 0 0 0 1.847-1.086 1.9 1.9 0 0 0-.11-1.986L13.736 2.9a2.122 2.122 0 0 0-3.472 0L6.837 7.952a1.9 1.9 0 0 0-.11 1.986 2.074 2.074 0 0 0 1.847 1.086Zm6.852 1.952H8.574a2.072 2.072 0 0 0-1.847 1.087 1.9 1.9 0 0 0 .11 1.985l3.426 5.05a2.123 2.123 0 0 0 3.472 0l3.427-5.05a1.9 1.9 0 0 0 .11-1.985 2.074 2.074 0 0 0-1.846-1.087Z"
                    /></svg
                ></a>
              </div>
            </th>
            <th scope="col" class="px-6 py-3 float-end">
              <div class="flex items-center">Ações</div>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="permission in permissions"
            :key="permission.id"
            class="bg-white border-b dark:bg-gray-900 dark:border-gray-700"
          >
            <th
              scope="row"
              class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white"
            >
              {{ permission?.name }}
            </th>
            <td class="px-6 py-4">
              {{ permission?.description }}
            </td>
            <td class="px-6 py-4 text-right">
              <a href="#" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                <router-link
                  class="bg-blue-700 dark:bg-blue-600 text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 focus:outline-none dark:focus:ring-blue-800"
                  :to="{ name: 'admin.permissions.single', params: { id: permission.id } }"
                >
                  Visualizar
                </router-link>
                <Button title="Apagar" color="red" @click.prevent="destroy(permission?.id)" />
              </a>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
<script lang="ts">
import { computed, onMounted, ref } from 'vue'
import { usePermissionsStore } from '@/stores/permissions'
import Button from '@/ui/components/Button.vue'
import Breadcrumb from '@/ui/components/Breadcrumb.vue'
import Pagination from '@/ui/components/Pagination.vue'
export default {
  name: 'Permission.Index',
  components: {
    Button,
    Breadcrumb,
    Pagination
  },
  setup() {
    const permissionsStore = usePermissionsStore()
    const permissions = computed(() => permissionsStore.permissions)
    const loading = ref(false)
    const filter = ref('')
    const totalPerPage = ref(4)
    onMounted(() => {
      permissionsStore.getPaginate()
      loadPermissions(1)
    })

    const destroy = (id: string) => {
      permissionsStore.destroy(id)
    }

    const loadPermissions = (page: number = 1) => {
      loading.value = true
      permissionsStore
        .getPaginate(page, filter.value, totalPerPage.value)
        .finally(() => (loading.value = false))
    }

    return {
      permissions,
      destroy,
      permissionsStore,
      loadPermissions
    }
  }
}
</script>
