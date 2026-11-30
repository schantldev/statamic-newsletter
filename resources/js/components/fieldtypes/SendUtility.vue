<script setup>
import { Fieldtype } from '@statamic/cms';
import { Button, Checkbox, CheckboxGroup, ConfirmationModal, DatePicker, Input } from '@statamic/cms/ui';
import { usePage } from '@statamic/cms/inertia';
import { DateFormatter } from '@statamic/cms';
import { computed, getCurrentInstance, ref } from 'vue';

const emit = defineEmits(Fieldtype.emits);
const props = defineProps(Fieldtype.props);
const { expose, isReadOnly } = Fieldtype.use(emit, props);
defineExpose(expose);

const { sendPreviewUrl, sendPreviewTestersUrl, recipientCountUrl, sendoutUrl, listOptions, sent } = usePage().props;
const { $axios, $toast, __ } = getCurrentInstance().appContext.config.globalProperties;

const sending = ref(null);
const email = ref(Statamic.user?.email ?? '');

const disabled = computed(() => isReadOnly.value || !sendPreviewUrl || sending.value !== null);

function sendTest() {
    send(sendPreviewUrl, 'test', { email: email.value });
}

function sendToTestSubscribers() {
    send(sendPreviewTestersUrl, 'testers', {});
}

function send(url, action, payload) {
    sending.value = action;

    $axios
        .post(url, payload)
        .then(() => {
            $toast.success(
                __(action === 'test' ? 'newsletter::newsletter.success_send_test' : 'newsletter::newsletter.success_send_tests')
            );
        })
        .catch((error) => {
            $toast.error(error.response?.data?.message ?? __('Something went wrong'));
        })
        .finally(() => {
            sending.value = null;
        });
}

// Sendout
const ALL_SUBSCRIBERS = 'all';
const selected = ref(sent ? [] : [ALL_SUBSCRIBERS]);
const recipientCount = ref(null);
const sendoutTime = ref();
const sendModal = ref(false);
const hasBeenSent = ref(sent);

const listIds = computed(() => selected.value.filter((value) => value !== ALL_SUBSCRIBERS));

const showSendout = computed(() => !!sendoutUrl && !hasBeenSent.value && !isReadOnly.value);

function updateSelection(values) {
    // "All subscribers" and the list chips are mutually exclusive.
    const lists = values.filter((value) => value !== ALL_SUBSCRIBERS);

    // when lists are selected ('all' not included), they will be overridden if 'all' has been selected
    if (selected.value.length && !selected.value.includes(ALL_SUBSCRIBERS) && values.includes(ALL_SUBSCRIBERS)) {
        selected.value = [ALL_SUBSCRIBERS];
    } else {
        selected.value = lists.length ? lists : [ALL_SUBSCRIBERS];
    }

    fetchRecipientCount();
}

function fetchRecipientCount() {
    if (!showSendout.value) return;

    // No chips selected at all means nothing will be sent.
    if (!listIds.value.length && !selected.value.includes(ALL_SUBSCRIBERS)) {
        recipientCount.value = 0;
        return;
    }

    $axios
        .get(recipientCountUrl, { params: { lists: listIds.value.length ? listIds.value : null } })
        .then((response) => {
            recipientCount.value = response.data.count;
        })
        .catch(() => {
            recipientCount.value = null;
        });
}

fetchRecipientCount();

function confirmSend() {
    if (sending.value === 'sendout') return;

    sending.value = 'sendout';

    $axios
        .post(sendoutUrl, {
            lists: listIds.value.length ? listIds.value : null,
            sendout_time: sendoutTime.value ? sendoutTime.value.toString() : null,
        })
        .then(() => {
            sendModal.value = false;
            hasBeenSent.value = true;
            $toast.success(__('newsletter::newsletter.success_send'));
        })
        .catch((error) => {
            $toast.error(error.response?.data?.message ?? __('Something went wrong'));
        })
        .finally(() => {
            sending.value = null;
        });
}
</script>

<template>
    <div class="flex items-center gap-2">
        <Input
            :model-value="email"
            type="email"
            placeholder="email@example.com"
            class="flex-1"
            :disabled="sending !== null || isReadOnly"
            @update:model-value="email = $event"
        />
        <Button
            variant="primary"
            :text="__('newsletter::newsletter.send_test')"
            :disabled="disabled || !email"
            :loading="sending === 'test'"
            @click="sendTest"
        />
        <Button
            variant="primary"
            :text="__('newsletter::newsletter.send_tests')"
            :disabled="disabled"
            :loading="sending === 'testers'"
            @click="sendToTestSubscribers"
        />
    </div>
    <div v-if="!sendPreviewUrl" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
        {{ __('newsletter::newsletter.send_utility_save_hint') }}
    </div>

    <template v-if="showSendout">
        <div class="mt-3 border-t border-gray-200 pt-3 dark:border-gray-700">
            <CheckboxGroup
                appearance="chips"
                :model-value="selected"
                @update:model-value="updateSelection"
            >
                <Checkbox :value="ALL_SUBSCRIBERS" :label="__('newsletter::newsletter.all_subscribers')" />
                <Checkbox
                    v-for="list in listOptions"
                    :key="list.id"
                    :value="list.id"
                    :label="list.name"
                />
            </CheckboxGroup>

            <div class=" mt-1.5 mb-4">
                <span
                    class="block w-full text-sm text-gray-500 dark:text-gray-400"
                    v-text="__('newsletter::newsletter.recipient_count', { count: recipientCount ?? '...' })"
                />
            </div>

            <div class="flex md:mt-3 md:flex-row flex-col items-center gap-6">
                <div class="flex items-center flex-1 gap-2">
                    <DatePicker
                        v-model="sendoutTime"
                        granularity="minute"
                        class="w-64"
                        :disabled="sending !== null || isReadOnly"
                    />
                    <Button
                        variant="primary"
                        :text="__('newsletter::newsletter.send')"
                        :disabled="!selected.length || sending !== null"
                        :loading="sending === 'sendout'"
                        @click="sendModal = true"
                    />
                </div>
            </div>
        </div>
    </template>

    <ConfirmationModal
        :open="sendModal"
        :busy="sending === 'sendout'"
        :title="__('newsletter::newsletter.send')"
        :body-text="
            sendoutTime
                ? __('newsletter::newsletter.sendout_confirmation_time', { time: DateFormatter.format(sendoutTime), count: recipientCount ?? 0 })
                : __('newsletter::newsletter.sendout_confirmation_instantly', { count: recipientCount ?? 0 })"
        :button-text="__('newsletter::newsletter.send')"
        @confirm="confirmSend"
        @cancel="sendModal = false"
    />
</template>
