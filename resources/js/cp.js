import SubscribersListing from "./components/Listing/SubscribersListing.vue";
import NewslettersListing from "./components/Listing/NewslettersListing.vue";
import SubscribersIndex from "./pages/subscribers/Index.vue";
import SubscribersPublish from "./pages/subscribers/Publish.vue";
import NewslettersIndex from "./pages/newsletters/Index.vue";
import NewslettersPublish from "./pages/newsletters/Publish.vue";
import NewsletterListsListing from "./components/Listing/NewsletterListsListing.vue";
import NewsletterListsIndex from "./pages/newsletter-lists/Index.vue";
import NewsletterListsPublish from "./pages/newsletter-lists/Publish.vue";
import UtmCampaignSlug from "./components/fieldtypes/UtmCampaignSlug.vue";
import SendUtility from "./components/fieldtypes/SendUtility.vue";

Statamic.booting(() => {
    Statamic.$inertia.register('newsletter::Subscribers/Index', SubscribersIndex);
    Statamic.$inertia.register('newsletter::Subscribers/Publish', SubscribersPublish);

    Statamic.$inertia.register('newsletter::Newsletters/Index', NewslettersIndex);
    Statamic.$inertia.register('newsletter::Newsletters/Publish', NewslettersPublish);

    Statamic.$inertia.register('newsletter::Lists/Index', NewsletterListsIndex);
    Statamic.$inertia.register('newsletter::Lists/Publish', NewsletterListsPublish);

    Statamic.$components.register("subscribers-listing", SubscribersListing);
    Statamic.$components.register("newsletters-listing", NewslettersListing);
    Statamic.$components.register("newsletter-lists-listing", NewsletterListsListing);
    Statamic.$components.register("utm_campaign_slug-fieldtype", UtmCampaignSlug);
    Statamic.$components.register("send_utility-fieldtype", SendUtility);
});

// Reuse the core checkboxes fieldtype UI for the dynamic newsletter_lists fieldtype.
Statamic.booted(() => {
    Statamic.$components.register(
        "newsletter_lists-fieldtype",
        Statamic.$components.app.component("checkboxes-fieldtype")
    );
});