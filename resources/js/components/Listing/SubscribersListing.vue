<script setup>
import {Link} from '@statamic/cms/inertia';
import {
    DropdownItem,
    Listing,
    ListingSearch,
    ListingFilters,
    ListingCustomizeColumns,
    ListingTable,
    PanelFooter,
    ListingPagination,
    Panel,
    Header
} from '@statamic/cms/ui';
import { DateFormatter } from '@statamic/cms';
import {ref} from 'vue';

const props = defineProps({
    endpoint: String,
    columns: Array,
    filters: Array,
    actionUrl: String,
    createUrl: String,
    filter: Array,
});

const preferencesPrefix = ref('newsletter.subscribers');
</script>

<template>
    <div>
        <Header :title="__('newsletter::subscriber.model_name_plural')" icon="fieldtype-user_groups">
            <ui-button
                v-if="can('create subscriber')"
                :href="createUrl"
                :text="__('Create')"
                variant="primary"
            />
        </Header>
        <Listing
            :url="endpoint"
            :columns="columns"
            :filters="filters"
            :action-url="actionUrl"
            :preferences-prefix="preferencesPrefix"
            v-slot="{ items, isColumnVisible, loading }"
        >
            <div class="relative flex flex-1 items-center gap-3">
                <ListingSearch/>
                <ListingFilters/>
                <ListingCustomizeColumns/>
            </div>
            <span v-if="!items.length" v-text="__('No results')"/>
            <Panel v-else>
                <ListingTable>
                    <template #cell-email="{ row: subscriber }">
                        <Link v-if="can('edit subscribers')"
                              class="title-index-field"
                              :href="subscriber.edit_url"
                              @click.stop>
                            <span class="title-index-field" v-text="subscriber.email"/>
                        </Link>
                        <span v-else v-text="subscriber.email"/>
                    </template>
                    <template #cell-created_at="{ row: newsletter }">
                        {{ newsletter.created_at ? DateFormatter.format(newsletter.created_at) : '' }}
                    </template>
                    <template #prepended-row-actions="{ row: subscriber }">
                        <DropdownItem
                            v-if="can('edit subscribers')"
                            :text="__('Edit')"
                            :href="subscriber.edit_url"
                            icon="edit"
                        />
                    </template>
                </ListingTable>
                <PanelFooter>
                    <ListingPagination/>
                </PanelFooter>
            </Panel>
        </Listing>
    </div>
</template>