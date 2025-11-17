<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

interface Props {
  user: { id: number; name: string; email: string, password: string};
}

const props = defineProps<Props>();
const errors = ref<{[key: string]: string[]}>({});

// **Declare the emitted events**
const emit = defineEmits<{
  (e: 'saved'): void
}>();

const form = ref({
  name: props.user.name,
  email: props.user.email,
  password: props.user.password
});

const handleSubmit = async () => {
  try {
    await router.put(`/users/update/${props.user.id}`, form.value, {
      onSuccess: () => {
        emit('saved'); // trigger the event after success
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
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Edit User</h1>

    <form @submit.prevent="handleSubmit" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-800 dark:text-gray-100 mb-1">
                Name
            </label>
            <input
                v-model="form.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
            />
            <p v-if="errors.name" class="text-red-600 text-sm">{{ errors.name[0] }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Email
            </label>
            <input
                v-model="form.email"
                type="email"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
            />
            <p v-if="errors.name" class="text-red-600 text-sm">{{ errors.email[0] }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Password
            </label>
            <input
                v-model="form.password"
                type="password"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
            />
            <p v-if="errors.name" class="text-red-600 text-sm">{{ errors.password[0] }}</p>
        </div>

        <div class="flex align-end justify-end gap-3">
            <button
                type="submit"
                class="flex p-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition"
            >
                Update
            </button>
        </div>
    </form>
</template>
