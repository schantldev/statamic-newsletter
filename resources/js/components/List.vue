<template>
    <data-list :columns="columns" :sort="false" :rows="rows">
        <div class="card p-0" slot-scope="{ filteredRows: rows }">
            <data-list-table :rows="rows">
                <template slot="cell-id" slot-scope="{ row: collection }">
                    <a :href="collection.show_route">{{ collection.id }}</a>
                </template>
                <template
                    slot="actions"
                    slot-scope="{ row: collection, index }"
                >
                    <dropdown-list>
                        <dropdown-item
                            v-if="collection.show_route"
                            :text="__('Show')"
                            :redirect="collection.show_route"
                        />
                        <dropdown-item
                            v-if="collection.edit_route"
                            :text="__('Edit')"
                            :redirect="collection.edit_route"
                        />
                        <dropdown-item
                            v-if="collection.delete_route"
                            :text="__('Delete')"
                            class="warning"
                            v-on:click="confirmDeleteRow(collection.id, index)"
                        />
                    </dropdown-list>
                    <confirmation-modal
                        v-if="deletingRow.index === index"
                        :title="__('Delete')"
                        :bodyText="__('Are you sure?')"
                        :buttonText="__('Delete')"
                        :danger="true"
                        @confirm="deleteRow(collection.delete_route)"
                        @cancel="cancelDeleteRow"
                    >
                    </confirmation-modal>
                </template>
            </data-list-table>
        </div>
    </data-list>
</template>

<script>
import DeleteModal from "../DeleteModal.js";

export default {
    mixins: [DeleteModal],
    props: ["initial-rows", "columns"],
    data() {
        return {
            rows: this.initialRows,
        };
    },
};
</script>