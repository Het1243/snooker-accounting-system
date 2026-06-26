import { createApp } from "vue";
import App from "./App.vue"; // Hamare naye Master Container ko import kiya
import router from "./router";

createApp(App).use(router).mount("#app");
