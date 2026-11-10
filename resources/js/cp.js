import SubscribersListing from "./components/Listing/SubscribersListing.vue";
import SubscribersIndex from "./pages/subscribers/Index.vue";
import SubscribersPublish from "./pages/subscribers/Publish.vue";

Statamic.booting(() => {
    Statamic.$inertia.register('newsletter::Subscribers/Index', SubscribersIndex);
    Statamic.$inertia.register('newsletter::Subscribers/Publish', SubscribersPublish);

    Statamic.$components.register("subscribers-listing", SubscribersListing);
});