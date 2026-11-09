import SubscriberListing from "./components/Listing/SubscriberListing.vue";
import SubscribersIndex from "./pages/subscribers/Index.vue";
import SubscribersPublish from "./pages/subscribers/Publish.vue";

Statamic.booting(() => {
    Statamic.$inertia.register('newsletter::Subscribers/Index', SubscribersIndex);
    Statamic.$inertia.register('newsletter::Subscribers/Publish', SubscribersPublish);

    Statamic.$components.register("subscriber-listing", SubscriberListing);
});