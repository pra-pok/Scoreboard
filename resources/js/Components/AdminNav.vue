<template>
  <nav class="bg-gray-800 text-white">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center space-x-8">
          <router-link to="/admin" class="text-xl font-bold">
            Admin Panel
          </router-link>
          <div class="flex space-x-4">
            <router-link
              to="/admin"
              class="px-3 py-2 rounded hover:bg-gray-700"
              active-class="bg-gray-700"
            >
              Dashboard
            </router-link>
            <router-link
              to="/admin/leagues"
              class="px-3 py-2 rounded hover:bg-gray-700"
              active-class="bg-gray-700"
            >
              Leagues
            </router-link>
            <router-link
              to="/admin/teams"
              class="px-3 py-2 rounded hover:bg-gray-700"
              active-class="bg-gray-700"
            >
              Teams
            </router-link>
            <router-link
              to="/admin/players"
              class="px-3 py-2 rounded hover:bg-gray-700"
              active-class="bg-gray-700"
            >
              Players
            </router-link>
            <router-link
              to="/admin/events"
              class="px-3 py-2 rounded hover:bg-gray-700"
              active-class="bg-gray-700"
            >
              Events
            </router-link>
          </div>
        </div>
        <div>
          <router-link
            to="/scoreboard"
            class="px-4 py-2 bg-blue-600 rounded hover:bg-blue-700"
          >
            View Scoreboard
          </router-link>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
export default {
  name: 'AdminNav'
};
</script>

