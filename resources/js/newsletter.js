import List from './components/List.vue';
import RedirectForm from './components/RedirectForm.vue';
import SendUtility from './components/SendUtility.vue';

Statamic.booting(() => {
    Statamic.$components.register('newsletter-listing', List);
    Statamic.$components.register('redirect-form', RedirectForm);
    Statamic.$components.register('send-utility', SendUtility);
});