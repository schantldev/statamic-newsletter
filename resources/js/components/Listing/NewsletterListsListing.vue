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

const preferencesPrefix = ref('newsletter.lists');
</script>

<template>
    <div>
        <Header :title="__('newsletter::list.model_name_plural')" icon="fieldtype-list">
            <ui-button
                v-if="can('create/edit list')"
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
            <span v-if="!items.length" v-text="__('newsletter::list.no_lists')"/>
            <Panel v-else>
                <ListingTable>
                    <template #cell-name="{ row: list }">
                        <Link v-if="can('create/edit list')"
                              class="title-index-field"
                              :href="list.edit_url"
                              @click.stop>
                            <span class="title-index-field" v-text="list.name"/>
                        </Link>
                        <span v-else v-text="list.name"/>
                    </template>
                    <template #cell-subscribers_count="{ row: list }">
                        {{ list.subscribers_count }}
                    </template>
                    <template #cell-created_at="{ row: list }">
                        {{ list.created_at ? DateFormatter.format(list.created_at) : '' }}
                    </template>
                    <template #prepended-row-actions="{ row: list }">
                        <DropdownItem
                            v-if="can('create/edit list')"
                            :text="__('Edit')"
                            :href="list.edit_url"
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
