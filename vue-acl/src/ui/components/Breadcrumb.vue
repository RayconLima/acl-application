<template>
    <header>
        <div class="flex items-center justify-between dark:bg-gray-800 rounded-lg mb-4 p-4">
            <ol class="flex text-gray-600 list-reset">
                <li>
                    <router-link :to="{ name: 'admin.home' }" class="text-gray-600 dark:text-white">Home</router-link>
                </li>
                <li class="mx-2">/</li>
                <li>
                    <router-link :to="{ name: routeName }" class="text-gray-600 dark:text-white">{{ title
                        }}</router-link>
                </li>
                <li class="mx-2" v-if="data">/</li>
                <li v-if="data">
                    <router-link :to="{ name: routeSingleName, params: { id: data?.id } }"
                        class="text-gray-600 dark:text-white">
                        {{ data?.name ? data?.name : data?.label }}
                    </router-link>
                </li>
            </ol>
            <div>
                <slot />
            </div>
        </div>
    </header>
</template>
<script>
export default {
    name: "Breadcrumb",
    props: {
        title: {
            type: String,
            default: "Dashboard",
        },
        routeName: {
            type: String,
            default: ""
        },
        routeSingleName: {
            type: String,
            default: ""
        },
        data: {
            type: Object,
            default: null
        }
    },
};
</script>


<style scoped></style>