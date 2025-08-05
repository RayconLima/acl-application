<template>
    <button type="button" :class="[
        colorClasses[color],
        'text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 focus:outline-none dark:focus:ring-blue-800'
    ]" @click.prevent="handleClick">
        {{ title }}
    </button>
</template>

<script>
import { reactive } from 'vue';
export default {
    name: "ButtonComponent",
    props: {
        title: {
            type: String,
            default: 'Default',
            required: true
        },
        color: {
            type: String,
            default: 'blue',
            required: true
        },
        type: {
            type: String,
            default: 'button',
            required: false
        },
    },
    setup() {
        const colorClasses = reactive({
            blue: 'bg-blue-700 dark:bg-blue-600',
            red: 'bg-red-700 dark:bg-red-600',
            green: 'bg-green-700 dark:bg-green-600',
        })

        return {
            colorClasses
        }
    },
};
</script>