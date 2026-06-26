import { createRouter, createWebHistory } from "vue-router";
import Login from "./components/login.vue";
import AdminDashboard from "./components/admin.vue";
import PlayerDashboard from "./components/player.vue";

const routes = [
    {
        path: "/",
        name: "login",
        component: Login,
    },
    {
        path: "/admin",
        name: "admin-dashboard",
        component: AdminDashboard,
    },
    {
        path: "/player",
        name: "player-dashboard",
        component: PlayerDashboard,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
