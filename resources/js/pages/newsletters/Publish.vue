<script setup>
import { Head, router } from '@statamic/cms/inertia';
import { Button, Header, PublishContainer, PublishTabs, PublishComponents } from '@statamic/cms/ui';
import { slug } from '@statamic/cms/api';
import { Pipeline, BeforeSaveHooks, Request, AfterSaveHooks } from '@statamic/cms/save-pipeline';
import { ref, useTemplateRef, watch } from 'vue';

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
    <Head :title="isCreating ? __('newsletter::newsletter.create') : __('newsletter::newsletter.edit', {subject: values.subject})" />
    <Header :title="isCreating ? __('newsletter::newsletter.create') : __('newsletter::newsletter.edit', {subject: values.subject})">
        <Button text="Save" variant="primary" :disabled="saving" @click="save" />
    </Header>

    <PublishContainer
        ref="container"
        v-model="values"
        :blueprint="blueprint"
        :meta="meta"
        :errors="errors"
    >
        <PublishComponents/>

        <PublishTabs/>
    </PublishContainer>
</template>
