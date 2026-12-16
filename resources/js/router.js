import { createRouter, createWebHistory } from 'vue-router';
import ContactSection from './components/ContactSection.vue';
import ScrollTo from './components/ScrollTo.vue';

export default createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', component: ScrollTo, props: { target: '.app-container' } },
        { path: '/projects', component: ScrollTo, props: { target: '#projects-section' } },
        { path: '/contact', component: ContactSection },
    ],
});
