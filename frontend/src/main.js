import { createApp } from "vue"
import App from "./App.vue"
import router from "./router"

import "./assets/css/bootstrap.min.css"
import "./assets/css/style.css"
import "./assets/css/animate.css"
import "./assets/css/owl.carousel.min.css"

createApp(App).use(router).mount("#app")
