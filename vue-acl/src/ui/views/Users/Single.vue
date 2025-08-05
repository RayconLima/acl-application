<template>
    <Breadcrumb title="Usuário">
        <Button title="Voltar" color="blue" @click.prevent="backToPage" />
    </Breadcrumb>
    <div
        class="w-full p-4 text-center bg-white border border-gray-200 rounded-lg shadow sm:p-8 dark:bg-gray-800 dark:border-gray-700">
        <div v-if="loading"><span class="text-white">Carregando...</span></div>
        <div class="mt-6 border-t border-gray-100" v-if="user">
            <dl class="divide-y divide-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm font-medium leading-6 text-gray-900 dark:text-white">Full name</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 dark:text-white sm:col-span-2 sm:mt-0">{{ user?.name }}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm font-medium leading-6 text-gray-900 dark:text-white">Email address</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 dark:text-white sm:col-span-2 sm:mt-0">{{ user?.email }}</dd>
                </div>
            </dl>
        </div>
        <div class="mt-6 border-t border-gray-100" v-else>
            <span class="text-white">Usuário não encontrado.</span>
        </div>
    </div>
</template>
<script>
import { computed, onMounted, ref } from 'vue';
import { useUsersStore } from '@/stores/users';
import { useRoute, useRouter } from 'vue-router';
import Breadcrumb from '@/ui/components/Breadcrumb.vue';
import Button from '@/ui/components/Button.vue';
export default {
    name: 'Single User',
    components: {
        Button,
        Breadcrumb,
    },
    setup() {
    const route       = useRoute();
    const router      = useRouter();
    // const userId      = computed(() => route.params.id.toString());
    const usersStore  = useUsersStore();
    const user        = computed(() => usersStore.user);
    const loading     = ref(false);

    onMounted(async () => {
      loading.value     = true;
      try {
        const userData  = await usersStore.getById(route.params.id.toString());
        user.value      = userData;
      } catch (error) {
        console.error('Erro ao obter usuário:', error);
        router.push({ name: 'admin.users.index' });
      } finally {
        loading.value   = false;
      }
    });

    const backToPage    = () => router.back();

    return {
      loading,
      user,
      backToPage
    };
  }
}
</script>