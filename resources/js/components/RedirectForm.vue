<template>
    <publish-form
        :title="title"
        :action="action"
        :blueprint='blueprint'
        :meta='meta'
        :values='values'
        @saved="saved()"
    ></publish-form>
</template>

<script>
    export default {
        props: {
            title: String,
            action: String,
            blueprint: Array,
            meta: Array,
            redirect: String,
            values: Array,
        },
        methods: {
            saved(event) {
                setTimeout(() => {
                    console.log(event);
                    window.location.href = this.redirect;
                }, 300)
            }
        },
    }
</script>