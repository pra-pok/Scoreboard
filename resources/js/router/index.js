import { createRouter, createWebHistory } from "vue-router";

// Public pages
import Scoreboard from "../Pages/Scoreboard.vue";

// Admin pages
import AdminDashboard from "../Pages/Admin/Dashboard.vue";
import Leagues from "../Pages/Admin/Leagues.vue";
import Teams from "../Pages/Admin/Teams.vue";
import Players from "../Pages/Admin/Players.vue";
import Events from "../Pages/Admin/Events.vue";

const routes = [
  // Public routes
  { path: "/scoreboard", name: "scoreboard", component: Scoreboard },
  { path: "/scoreboard/:id", name: "scoreboard-id", component: Scoreboard },
  
  // Admin routes
  { path: "/admin", name: "admin-dashboard", component: AdminDashboard },
  { path: "/admin/dashboard", redirect: "/admin" },
  { path: "/admin/leagues", name: "admin-leagues", component: Leagues },
  { path: "/admin/teams", name: "admin-teams", component: Teams },
  { path: "/admin/players", name: "admin-players", component: Players },
  { path: "/admin/events", name: "admin-events", component: Events },
  
  // Default redirect
  { path: "/", redirect: "/scoreboard" },
];

export default createRouter({
  history: createWebHistory(),
  routes,
});
