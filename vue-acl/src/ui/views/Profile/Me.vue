<template>
    <Breadcrumb title="Usuário">
        <Button title="Voltar" color="blue" @click.prevent="backToPage" />
    </Breadcrumb>
    <div
        class="w-full p-4 text-center bg-white dark:bg-gray-800 border border-gray-200 rounded-lg shadow sm:p-8 dark:border-gray-700">
        <div class="mt-6 border-t border-gray-100" v-if="user">
            <dl class="divide-y divide-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm font-medium leading-6 text-gray-900 dark:text-white">Full name</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 dark:text-white sm:col-span-2 sm:mt-0">
                        {{ user?.name }}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm font-medium leading-6 text-gray-900 dark:text-white">Email address</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 dark:text-white sm:col-span-2 sm:mt-0">
                        {{ user?.email }}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm font-medium leading-6 text-gray-900 dark:text-white">Permissões</dt>
                    <dd class="mt-2 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                      <ul role="list" class="divide-y divide-gray-100 rounded-md border border-gray-200">
                        <li v-for="permission in user?.permissions" class="flex items-center justify-between py-4 pl-4 pr-5 text-sm leading-6">
                          <div class="flex w-0 flex-1 items-center">
                            <svg class="h-5 w-5 flex-shrink-0 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                              <path fill-rule="evenodd" d="M15.621 4.379a3 3 0 00-4.242 0l-7 7a3 3 0 004.241 4.243h.001l.497-.5a.75.75 0 011.064 1.057l-.498.501-.002.002a4.5 4.5 0 01-6.364-6.364l7-7a4.5 4.5 0 016.368 6.36l-3.455 3.553A2.625 2.625 0 119.52 9.52l3.45-3.451a.75.75 0 111.061 1.06l-3.45 3.451a1.125 1.125 0 001.587 1.595l3.454-3.553a3 3 0 000-4.242z" clip-rule="evenodd" />
                            </svg>
                            <div class="ml-4 flex min-w-0 flex-1 gap-2">
                              <span class="truncate font-medium text-gray-900 dark:text-white">{{ permission.name }}</span>
                            </div>
                          </div>
                        </li>
                      </ul>
                    </dd>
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
import { useMeStore } from '@/stores/me';
import { useRoute, useRouter } from 'vue-router';
import Breadcrumb from '@/ui/components/Breadcrumb.vue';
import Button from '@/ui/components/Button.vue';
import User from '@/shared/entities/User';
export default {
    name: 'Single User',
    components: {
        Button,
        Breadcrumb,
    },
    setup() {
        const meStore = useMeStore();
        const user = computed(() => meStore.me);

        onMounted(() => {
            meStore.getMe()
        });

        const backToPage = () => router.back();

        return {
            user,
            backToPage
        };
    }
}
</script>