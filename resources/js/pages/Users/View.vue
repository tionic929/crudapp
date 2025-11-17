<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

interface Props {
  user: { id: number; name: string; email: string, password: string};
}

const props = defineProps<Props>();
const showPassword = ref(false);

const form = ref({
  name: props.user.name,
  email: props.user.email,
  password: props.user.password

});
</script>

<template>
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">View</h1>
    <div>
        <label class="block text-sm font-medium text-gray-800 dark:text-gray-100 mb-1">
            Name
        </label>
        <input
            v-model="form.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            disabled
        />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Email
        </label>
        <input
            v-model="form.email"
            type="email"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            disabled
        />
    </div>
</template>
