<script setup>
import {Link} from '@statamic/cms/inertia';
import {
    DropdownItem,
    Listing,
    ListingSearch,
    ListingTable,
    PanelFooter,
    ListingPagination,
    Panel,
    Header
} from '@statamic/cms/ui';
import {
    DateFormatter
} from '@statamic/cms';
import {ref} from 'vue';

const props = defineProps({
    endpoint: String,
    columns: Array,
    filters: Array,
    sortColumn: String,
    sortDirection: String,
    actionUrl: String,
    createUrl: String,
});

const preferencesPrefix = ref('newsletter.newsletters');
</script>

<template>
    <div>
        <Header :title="__('newsletter::newsletter.model_name_plural')" icon="mail-inbox-content">
            <ui-button
                v-if="can('create/edit newsletter')"
                :href="createUrl"
                :text="__('Create')"
                variant="primary"
            />
        </Header>
        <Listing
            :url="endpoint"
            :columns="columns"
            :sortColumn="sortColumn"
            :sortDirection="sortDirection"
            :filters="filters"
            :action-url="actionUrl"
            :preferences-prefix="preferencesPrefix"
            v-slot="{ items, isColumnVisible, loading }"
        >
            <div class="relative flex flex-1 items-center gap-3 mb-3">
                <ListingSearch/>
            </div>
            <span v-if="!items.length" v-text="__('No results')"/>
            <Panel v-else>
                <ListingTable>
                    <template #cell-subject="{ row: newsletter }">
                        <Link v-if="can('create/edit newsletter')"
                              class="title-index-field"
                              :href="newsletter.edit_url"
                              @click.stop>
                            <span class="title-index-field" v-text="newsletter.subject"/>
                        </Link>
                        <span v-else v-text="newsletter.subject"/>
                    </template>
                    <template #cell-sent_at="{ row: newsletter }">
                        {{ newsletter.sent_at ? DateFormatter.format(newsletter.sent_at) : '' }}
                    </template>
                    <template #prepended-row-actions="{ row: newsletter }">
                        <DropdownItem
                            v-if="can('create/edit newsletter')"
                            :text="__('Edit')"
                            :href="newsletter.edit_url"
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