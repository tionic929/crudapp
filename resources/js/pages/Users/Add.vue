<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Add Users',
        href: '/users/add',
    },
];

const errors = ref<{[key: string]: string[]}>({});

const emit = defineEmits<{
  (e: 'saved'): void
}>();

const form = useForm({
    name: '',
    email: '',
    password: ''
});

const submit = async () => {
  try {
    form.post(`/users/store`, {
        onSuccess: () => {
            emit('saved');
        },
    });
  } catch (err: any) {
    if (err.response && err.response.data){
        errors.value = err.response.data.errors; // Laravel validation errors
    }
  }
};

</script>
<template>
    <h1 class="text-2xl font-semibold mb-4">Add New User</h1>
    <form @submit.prevent="submit" class="space-y-4">
        <div class="p-2">
            <label class="block text-sm font-medium text-gray-800 dark:text-gray-100 px-1">
                Name
            </label>
            <input v-model="form.name" type="text" placeholder="heee heee" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
            <p v-if="form.errors.name" class="text-red-600 text-sm">{{ form.errors.name }}</p>

            <label class="block text-sm font-medium text-gray-800 dark:text-gray-100 mt-3 px-1">
                Email
            </label>
            <input v-model="form.email" type="email" placeholder="zuckerberg@yahoo.com" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
            <p v-if="form.errors.email" class="text-red-600 text-sm">{{ form.errors.email }}</p>

            <label class="block text-sm font-medium text-gray-800 dark:text-gray-100 mt-3 px-1">
                Password
            </label>
            <input v-model="form.password" type="password" placeholder="4ASh734&@!nani" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
            <p v-if="form.errors.password" class="text-red-600 text-sm">{{ form.errors.password }}</p>
        </div>
        <div class="flex justify-end align-end gap-4">
            <button type="submit" class="flex bg-blue-600 text-white p-4 rounded-md hover:bg-blue-700 transition">
                Save User
            </button>
        </div>
    </form>
</template>