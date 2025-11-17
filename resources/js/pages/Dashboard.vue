<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const props = defineProps<{
    paginatedUsers: any;    
}>();

type UserType = {
    id: number;
    name: string;
    email: string;
    created_at?: string;
}

const users = ref<UserType[]>([])
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="grid gap-4 md:grid-cols-3">
                <div
                    class="relative aspect-video overflow-hidden text-4xl text-gray-800 font-semibold flex p-4 "
                >
                    Dashboard
                </div>
            </div>
        </div>
    </AppLayout>
</template>
