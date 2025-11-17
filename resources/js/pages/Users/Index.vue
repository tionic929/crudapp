<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { onMounted, ref, computed } from 'vue';
import { Edit, Eye, Trash, UserPlus } from 'lucide-vue-next';
import AddUserForm from './Add.vue';
import EditUserForm from './Edit.vue';
import ViewUserForm from './View.vue';
import Toast from '@/components/Toast.vue';

let searchTimeout: any = null;
const searchQuery = ref("");

const loading = ref(false);
const paginatedUsers = ref<any>(null);
const currentPage = ref(1);
const users = computed(() => paginatedUsers.value?.data ?? []);
const totalPages = computed(() => paginatedUsers.value?.last_page ?? 1);

const showModal = ref(false);
const modalType = ref<'add' | 'edit' | 'view' | null>(null);
const selectedUser = ref<any>(null);

const toastMessage = ref('');
const toastType = ref<'success' | 'error'>('success');
const showToastMessage = (message: string, type: 'success' | 'error') => {
    toastMessage.value = message;
    toastType.value = type;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Users', href: '/users' }
];

const openModal = (type: 'add' | 'view' | 'edit', user: any = null) => {
    modalType.value = type;
    selectedUser.value = user;
    showModal.value = true;
};
const closeModal = () => {
    showModal.value = false;
};

const handleUserSaved = () => {
    closeModal();
    fetchPaginatedUsers();
    showToastMessage('User saved successfully!', 'success');
};

const fetchPaginatedUsers = async (page = 1) => {
    loading.value = true;
    try {
        const response = await fetch(`/api/users/paginated?page=${page}&search=${searchQuery.value}`);
        if (!response.ok) throw new Error('Failed to fetch users');

        paginatedUsers.value = await response.json();
        currentPage.value = paginatedUsers.value.current_page;
    } catch (error) {
        console.error(error);
        showToastMessage('Failed to load users', 'error');
    } finally {
        loading.value = false;
    }
};


const goToPage = (page: number) => {
    if (page < 1 || page > totalPages.value) return;
    fetchPaginatedUsers(page);
};

const handleSearch = () => {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        fetchPaginatedUsers(1);
    }, 400);
};

const deleteUser = (userId: number) => {
    if (!confirm('Are you sure you want to delete this user?')) return;
    router.delete(`/users/delete/${userId}`, {
        onSuccess: () => {
            fetchPaginatedUsers();
            showToastMessage('User deleted successfully!', 'success');
        },
        onError: (err) => {
            console.error(err);
            showToastMessage('Failed to delete user', 'error');
        }
    });
};

onMounted(() => {
    fetchPaginatedUsers();
});
</script>

<template>
<AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Users" />

    <div class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[9999]">
    <Toast v-if="toastMessage" :message="toastMessage" :type="toastType" />
    </div>

    <div class="users-container">
        <div class="header">
            <h1 class="text-2xl font-medium">Users</h1>
            <button @click="openModal('add')"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium shadow-sm">
            <UserPlus class="w-4 h-4" /> Add User
        </button>
    </div>
    <div class="flex justify-start mb-4">
        <input
            v-model="searchQuery"
            @input="handleSearch"
            type="text"
            placeholder="Search users..."
            class="w-72 px-3 py-2 border rounded-md shadow-sm focus:ring-blue-500"
        />
    </div>
        <div class="shadow-md border border-gray-300 rounded-lg overflow-hidden">
            <table class="table w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="p-4 text-left">ID</th>
                        <th class="p-4 text-left">Name</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users" :key="user.id" class="border-b">
                        <td class="p-3">{{ user.id }}</td>
                        <td class="p-3">{{ user.name }}</td>
                        <td class="p-3">{{ user.email }}</td>
                        <td class="p-3">
                            <div class="flex gap-2">
                                <button @click="openModal('view', user)"
                                    class="hover:text-white hover:bg-blue-700 text-black px-3 py-2 rounded">
                                    <Eye class="w-4 h-4" />
                                </button>
                                <button @click="openModal('edit', user)"
                                    class="hover:text-white hover:bg-blue-700 text-black px-3 py-2 rounded">
                                    <Edit class="w-4 h-4" />
                                </button>
                                <button @click="deleteUser(user.id)"
                                    class="hover:text-white hover:bg-red-700 text-black px-3 py-2 rounded">
                                    <Trash class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="pagination flex gap-2 justify-center items-center mt-4">
            <button :disabled="currentPage === 1" @click="goToPage(currentPage - 1)" class="btn btn-sm bg-blue-500 text-white rounded-md py-1 px-3 hover:bg-blue-800 cursor-pointer">Prev</button>
            <span>Page {{ currentPage }} of {{ totalPages }}</span>
            <button :disabled="currentPage === totalPages" @click="goToPage(currentPage + 1)" class="btn btn-sm bg-blue-500 text-white rounded-md py-1 px-3 hover:bg-blue-800 cursor-pointer">Next</button>
        </div>
    </div>

    <Transition name="slide">
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm">
            <div class="bg-white rounded-lg shadow-lg w-2/3 max-w-lg p-6 relative">
                <button @click="closeModal"
                    class="absolute top-2 right-2 hover:bg-red-500 p-2 rounded text-gray-700 hover:text-white">✕</button>

                <AddUserForm v-if="modalType === 'add'" @saved="handleUserSaved"/>
                <ViewUserForm v-if="modalType === 'view'" :user="selectedUser" @saved="handleUserSaved"/>
                <EditUserForm v-if="modalType === 'edit'" :user="selectedUser" @saved="handleUserSaved"/>
            </div>
        </div>
    </Transition>
</AppLayout>
</template>

<style scoped>
.slide-enter-active, .slide-leave-active {
    transition: all 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
    opacity: 0;
    transform: translateY(-50px);
}
.slide-enter-to, .slide-leave-from {
    opacity: 1;
    transform: translateY(0);
}

.users-container { padding: 20px; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.pagination button[disabled] { opacity: 0.5; cursor: not-allowed; }
</style>
