import { createRouter, createWebHistory } from "vue-router"

import HomeView from "../views/HomeView.vue"
import CarsView from "../views/CarsView.vue"
import SellView from "../views/SellView.vue"

const routes = [
  { path: "/", component: HomeView },
  { path: "/cars", component: CarsView },
  { path: "/sell", component: SellView }
]

export default createRouter({
  history: createWebHistory(),
  routes
})
