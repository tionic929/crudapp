<script setup lang="ts">
import { ref, computed } from 'vue';

const props = defineProps<{
    message: string;
    type: 'success' | 'error' | 'info';
    duration?: number;
}>();

const show = ref(true);

setTimeout(() => {
    show.value = false;
}, props.duration ?? 3000);

const bgColor = computed(() =>{
    props.type === 'success' ? 'bg-green-500' : 'bg-red-500'
});
</script>

<template>
    <Transition name="toast-fade">
        <div v-if="show"
        :class="[
        'px-4 py-2 p-2 rounded shadow-lg text-white text-lg font-medium',
        props.type === 'success' ? 'bg-green-500' : 'bg-red-500'
      ]"
      style="z-index: 9999;">
        {{ message }}
    </div>
    </Transition>
</template>
<style scoped>
.toast-fade-enter-active, .toast-fade-leave-active {
  transition: all 0.7s ease;
}
.toast-fade-enter-from, .toast-fade-leave-to {
  opacity: 0;
  transform: translateY(-50px);
}
.toast-fade-enter-to, .toast-fade-leave-from {
  opacity: 1;
  transform: translateY(0);
}
</style>