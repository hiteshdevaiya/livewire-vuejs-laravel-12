import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import App from './App.vue';


// import Home from './pages/Home.vue';
// import About from './pages/About.vue';

// const routes = [
//     { path: '/', component: Home },
//     { path: '/about', component: About },
// ];

const pages = import.meta.glob('./pages/**/*.vue');

const routes = Object.keys(pages).map(path => {
    let name = path.replace('./pages/', '').replace('.vue', '');
    let routePath = name.toLowerCase() === 'home' ? '/' : `/${name.toLowerCase()}`;
    return { path: routePath, component: pages[path] };
});

const router = createRouter({
    history: createWebHistory(),
    routes,
});

createApp(App).use(router).mount('#app');
