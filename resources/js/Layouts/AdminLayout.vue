<template>
  <div class="admin-container">
    <aside class="sidebar">
      <h2>⚽ Admin Panel</h2>
      <ul>
        <li><router-link to="/admin/leagues">Leagues</router-link></li>
        <li><router-link to="/admin/teams">Teams</router-link></li>
        <li><router-link to="/admin/players">Players</router-link></li>
        <li><router-link to="/admin/events">Events</router-link></li>
      </ul>
    </aside>

    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

<style scoped>
.admin-container { display: flex; height: 100vh; }
.sidebar { width: 240px; background: #222; color: #fff; padding: 20px; }
.sidebar a { color: #ddd; display: block; padding: 8px 0; }
.sidebar a.router-link-active { color: yellow; font-weight: bold; }
.main-content { flex: 1; padding: 20px; }
</style>