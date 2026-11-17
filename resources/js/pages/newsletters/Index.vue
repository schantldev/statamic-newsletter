<script setup>
import { Head } from '@statamic/cms/inertia';
import NewslettersListing from "../../components/Listing/NewslettersListing.vue";

defineProps({
    endpoint: String,
    columns: Array,
    filters: Array,
    actionUrl: String,
    createUrl: String,
    sortColumn: String,
    sortDirection: String,
});
</script>

<template>
    <Head :title="[__('newsletter::newsletter.model_name_plural')]" />

    <NewslettersListing
        :endpoint="endpoint"
        :columns="columns"
        :sortColumn="sortColumn"
        :sortDirection="sortDirection"
        :filters="filters"
        :action-url="actionUrl"
        :create-url="createUrl"
    />
</template>