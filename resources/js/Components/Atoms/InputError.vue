<script setup>
defineProps({
    message: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <p v-if="message" class="mt-1 text-xs font-medium text-rose-600">
        {{ message }}
    </p>
</template>
