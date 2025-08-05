<template>
    <Breadcrumb title="Usuários"></Breadcrumb>
    <div
        class="w-full p-4 text-center bg-white border border-gray-200 rounded-lg shadow sm:p-8 dark:bg-gray-800 dark:border-gray-700 mb-4">
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Nome
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <div class="flex items-center">
                                E-mail
                                <a href="#"><svg class="w-3 h-3 ms-1.5" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M8.574 11.024h6.852a2.075 2.075 0 0 0 1.847-1.086 1.9 1.9 0 0 0-.11-1.986L13.736 2.9a2.122 2.122 0 0 0-3.472 0L6.837 7.952a1.9 1.9 0 0 0-.11 1.986 2.074 2.074 0 0 0 1.847 1.086Zm6.852 1.952H8.574a2.072 2.072 0 0 0-1.847 1.087 1.9 1.9 0 0 0 .11 1.985l3.426 5.05a2.123 2.123 0 0 0 3.472 0l3.427-5.05a1.9 1.9 0 0 0 .11-1.985 2.074 2.074 0 0 0-1.846-1.087Z" />
                                    </svg></a>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 float-end">
                            <div class="flex items-center">
                                Ações
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users" :key="user.id"
                        class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ user?.name }}
                        </th>
                        <td class="px-6 py-4">
                            {{ user?.email }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="#" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                                <router-link
                                    class="bg-blue-700 dark:bg-blue-600 text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 focus:outline-none dark:focus:ring-blue-800"
                                    :to="{ name: 'admin.users.single', params: { id: user.id } }">
                                    Visualizar
                                </router-link>
                                <!-- <router-link
                                    class="bg-blue-700 dark:bg-yellow-600 text-white hover:bg-yellow-800 focus:ring-4 focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 focus:outline-none dark:focus:ring-yellow-800"
                                    :to="{ name: 'admin.user.permissions', params: { id: user.id } }">
                                    Permissões
                                </router-link> -->
                                <a href="#" @click.prevent="redirectToPageListPermissions(user)" class="bg-blue-700 dark:bg-yellow-600 text-white hover:bg-yellow-800 focus:ring-4 focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 focus:outline-none dark:focus:ring-yellow-800">
                                    Permissões
                                </a>
                                <Button title="Apagar" color="red" @click.prevent="destroy(user?.id)" />
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
<script lang="ts">
import { computed, onMounted, ref } from 'vue';
import { useUsersStore } from '@/stores/users';
import Button from "@/ui/components/Button.vue";
import Breadcrumb from "@/ui/components/Breadcrumb.vue";
import Pagination from '@/ui/components/Pagination.vue';
import { useRoute, useRouter } from 'vue-router'
import router from '@/router';
export default {
    name: "User.Index",
    components: {
        Button,
        Breadcrumb,
        Pagination
    },
    setup() {
        const usersStore = useUsersStore();
        const users = computed(() => usersStore.users);
        const route = useRoute();
        const loading = ref(false);
        const filter = ref('')
        const totalPerPage = ref(4)
        onMounted(() => {
            usersStore.getPaginate();
            loadUsers(1)
        });

        const destroy = (id: string) => {
            usersStore.destroy(id);
        }

        const loadUsers = (page: number = 1) => {
            loading.value = true
            usersStore.getPaginate(page, filter.value, totalPerPage.value).finally(() => loading.value = false)
        }

        const redirectToPageListPermissions = (user: User) => {
            usersStore.addUserInView(user)
            router.push({ name: 'admin.user.permissions' })
        }

        return {
            users,
            destroy,
            usersStore,
            loadUsers,
            redirectToPageListPermissions
        }
    }
}
</script>
