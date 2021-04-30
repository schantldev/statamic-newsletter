<template>
    <div class="card p-0">
        <div class="flex space-x-2 p-3">
            <text-fieldtype v-model="email" class="w-full"></text-fieldtype>
            <button
                v-on:click="sendTestMail()"
                v-text="actionTest"
                class="w-32 btn-primary"
            ></button>
            <div>
                <div class="h-full w-px bg-grey-40"></div>
            </div>
            <button
                v-on:click="sendTestMails()"
                v-text="actionTests"
                class="w-64 btn-primary"
            ></button>
        </div>
        <div
            v-if="!sendingStatus && !sent"
            class="flex justify-center bg-grey-20 space-x-2 p-3"
        >
            <date-fieldtype v-model="sending_date" :config="date_config" class="w-80" />
            <button
                v-on:click="sendModal = true"
                v-text="actionSend"
                class="w-64 btn-primary"
            ></button>
        </div>

        <confirmation-modal
            v-if="sendModal"
            :title="actionSend"
            @confirm="send(); sendModal = false;"
            @cancel="sendModal = false"
        />
    </div>
</template>

<script>
import DateFieldtype from "../../../vendor/statamic/cms/resources/js/components/fieldtypes/DateFieldtype.vue";
export default {
    components: { DateFieldtype },
    name: "send-utility",
    props: {
        currentUserEmail: String,
        newsletter: String,
        actionTest: String,
        actionTests: String,
        actionSend: String,
        testRoute: String,
        testAllRoute: String,
        sendRoute: String,
        successTestSent: String,
        successTestAllSent: String,
        successSent: String,

        sendingStatus: {
            required: true,
        },
    },
    data() {
        return {
            email: this.currentUserEmail,
            sent: false,
            sending_date: null,
            sendModal: false,

            date_config: {
                type: "date",
                required: true,
                validate: ["required"],
                mode: "single",
                time_enabled: true,
                time_required: true,
                earliest_date: "2021-01-01",
                format: null,
                full_width: false,
                columns: 1,
                rows: 1,
                component: "date",
                handle: "date",
                prefix: null,
                display: "date",
                instructions: null,
            },
        };
    },
    methods: {
        sendTestMail() {
            this.$axios
                .post(this.testRoute, {
                    email: this.email,
                    newsletter: this.newsletter,
                })
                .then((response) => {
                    this.$toast.info(this.successTestSent);
                })
                .catch((error) => {
                    this.$toast.error("Error!");
                });
        },
        sendTestMails() {
            this.$axios
                .post(this.testAllRoute, {
                    newsletter: this.newsletter,
                })
                .then((response) => {
                    this.$toast.info(this.successTestAllSent);
                })
                .catch((error) => {
                    this.$toast.error("Error!");
                });
        },
        send() {
            this.$axios
                .post(this.sendRoute, {
                    newsletter: this.newsletter,
                    date: this.sending_date,
                })
                .then((response) => {
                    this.sent = true;
                    this.$toast.success(this.successSent);
                })
                .catch((error) => {
                    this.$toast.error("Error!");
                });
        },
    },
};
</script>