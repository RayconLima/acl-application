<template>
<div class="max-w-sm p-6 mt-4 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
    <span>
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ title }}</h5>
    </span>
    <p class="text-3xl text-white">{{ dataCount }}</p>
</div>
</template>
<script>
export default {
    name: 'CardComponent',
    props: {
        title: {
            type: String,
            default: 'Title of card'
        },
        dataCount: {
            type: Number,
            default: 0,
        },
    }
}
</script>