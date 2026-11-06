<script setup>
import { Head } from '@statamic/cms/inertia';
import SubscriberListing from "../../components/Listing/SubscriberListing.vue";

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

    <SubscriberListing
        :endpoint="endpoint"
        :columns="columns"
        :filters="filters"
        :action-url="actionUrl"
        :create-url="createUrl"
    />
</template>