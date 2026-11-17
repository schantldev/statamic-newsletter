<script setup>
import { Fieldtype } from '@statamic/cms';
import { Input, injectPublishContext } from '@statamic/cms/ui';
import { defineEmits, defineExpose, defineProps, ref, watch } from 'vue';

const emit = defineEmits(Fieldtype.emits);
const props = defineProps(Fieldtype.props);
const { expose, update } = Fieldtype.use(emit, props);
defineExpose(expose);
const { values } = injectPublishContext();

const subject = ref('');
const initialValue = props.value ? props.value : null;
const updateAutomatically = ref(true);

watch(
    () => values.value.subject,
    (value) => {
        subject.value = value;
    },
    { immediate: true }
);

function updateSlugified(updatedValue) {
    if (! initialValue && updateAutomatically.value) {
        update(updatedValue);
    }
}

function updateValue(updatedValue) {
    update(updatedValue);
    updateAutomatically.value = updatedValue === '';
}
</script>

<template>
    <slugify
        :from="subject"
        :v-model="value"
        @slugified="updateSlugified($event)"
    >
        <Input :model-value="value" @update:model-value="updateValue" />
    </slugify>
</template>
