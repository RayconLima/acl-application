<template>
    <div>
        <Navbar></Navbar>
        <div
            class="bg-gradient-to-b from-gray-50 to-gray-900 dark:from-gray-900 dark:to-black flex flex-col items-center px-6 py-8 mx-auto md:min-h-screen lg:py-0 overflow-y-auto">
            <div class="container mt-4">
                <router-view></router-view>
            </div>
        </div>
    </div>
</template>

<script lang="ts">
import Navbar from "@/ui/components/Navbar.vue"

export default {
    name: 'DefaultTemplate',
    components: {
        Navbar
    }
}
</script>