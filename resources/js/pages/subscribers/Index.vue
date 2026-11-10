<script setup>
import { Head } from '@statamic/cms/inertia';
import SubscribersListing from "../../components/Listing/SubscribersListing.vue";

defineProps({
    endpoint: String,
    columns: Array,
    filters: Array,
    actionUrl: String,
    createUrl: String,
});
</script>

<template>
    <Head :title="[__('newsletter::subscriber.model_name_plural')]" />

    <SubscribersListing
        :endpoint="endpoint"
        :columns="columns"
        :filters="filters"
        :action-url="actionUrl"
        :create-url="createUrl"
    />
</template>