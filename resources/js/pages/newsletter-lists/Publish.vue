<script setup>
import { Head, router } from '@statamic/cms/inertia';
import { Button, Header, PublishContainer } from '@statamic/cms/ui';
import { Pipeline, BeforeSaveHooks, Request, AfterSaveHooks } from '@statamic/cms/save-pipeline';
import { ref, useTemplateRef } from 'vue';

const props = defineProps({
    blueprint: Object,
    initialValues: Object,
    initialMeta: Object,
    isCreating: Boolean,
    submitUrl: String,
});

const values = ref(props.initialValues);
const meta = ref(props.initialMeta);
const saving = ref(false);
const errors = ref({});
const container = useTemplateRef('container');

function save() {
    new Pipeline()
        .provide({ container, errors, saving })
        .through([
            new BeforeSaveHooks('entry'),
            new Request(props.submitUrl, props.isCreating ? 'post' : 'patch'),
            new AfterSaveHooks('entry'),
        ])
        .then((response) => {
            if (response.data.redirect) {
                router.get(response.data.redirect);
            }

            Statamic.$toast.success(response.data.message);
        });
}
</script>

<template>
    <Head :title="isCreating ? __('newsletter::list.create') : __('newsletter::list.edit', {name: values.name})" />
    <Header :title="isCreating ? __('newsletter::list.create') : __('newsletter::list.edit', {name: values.name})">
        <Button text="Save" variant="primary" :disabled="saving" @click="save" />
    </Header>

    <PublishContainer
        ref="container"
        v-model="values"
        :blueprint="blueprint"
        :meta="meta"
        :errors="errors"
    />
</template>
