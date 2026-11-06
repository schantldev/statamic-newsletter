import SubscriberListing from "./components/Listing/SubscriberListing.vue";
import SubscriberIndex from "./pages/subscribers/Index.vue";

Statamic.booting(() => {
    Statamic.$inertia.register('newsletter::Subscribers/Index', SubscriberIndex);

    Statamic.$components.register("subscriber-listing", SubscriberListing);
});