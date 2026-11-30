<script setup>
import { Head } from '@statamic/cms/inertia';
import NewsletterListsListing from "../../components/Listing/NewsletterListsListing.vue";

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
    <Head :title="[__('newsletter::list.model_name_plural')]" />

    <NewsletterListsListing
        :endpoint="endpoint"
        :columns="columns"
        :sortColumn="sortColumn"
        :sortDirection="sortDirection"
        :filters="filters"
        :action-url="actionUrl"
        :create-url="createUrl"
    />
</template>
