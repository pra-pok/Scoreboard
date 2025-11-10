<template>
  <div class="min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-4xl font-bold mb-8">Admin Dashboard</h1>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <router-link
          to="/admin/leagues"
          class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
          <h2 class="text-xl font-semibold mb-2">Leagues</h2>
          <p class="text-gray-600">Manage leagues and games</p>
        </router-link>
        
        <router-link
          to="/admin/teams"
          class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
          <h2 class="text-xl font-semibold mb-2">Teams</h2>
          <p class="text-gray-600">Manage teams</p>
        </router-link>
        
        <router-link
          to="/admin/players"
          class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
          <h2 class="text-xl font-semibold mb-2">Players</h2>
          <p class="text-gray-600">Manage players</p>
        </router-link>
        
        <router-link
          to="/admin/events"
          class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
          <h2 class="text-xl font-semibold mb-2">Events</h2>
          <p class="text-gray-600">Manage game events</p>
        </router-link>
        
        <router-link
          to="/scoreboard"
          class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
          <h2 class="text-xl font-semibold mb-2">Scoreboard</h2>
          <p class="text-gray-600">View public scoreboard</p>
        </router-link>
      </div>

      <!-- Active League Quick View -->
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-semibold mb-4">Active League</h2>
        <div v-if="activeLeague" class="space-y-4">
          <div>
            <h3 class="text-xl font-medium">{{ activeLeague.name }}</h3>
            <p class="text-gray-600">Status: {{ activeLeague.status }}</p>
            <p class="text-gray-600">Duration: {{ activeLeague.duration }} minutes</p>
          </div>
          <div v-if="activeLeague.teams && activeLeague.teams.length > 0" class="grid grid-cols-2 gap-4">
            <div
              v-for="team in activeLeague.teams"
              :key="team.id"
              class="bg-gray-50 rounded p-4"
            >
              <h4 class="font-semibold">{{ team.name }}</h4>
              <p>Score: {{ team.final_score }}</p>
              <p>Field Side: {{ team.field_side }}</p>
            </div>
          </div>
        </div>
        <div v-else class="text-gray-500">
          No active league
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../../axios';

export default {
  name: 'AdminDashboard',
  data() {
    return {
      activeLeague: null
    };
  },
  mounted() {
    this.fetchActiveLeague();
  },
  methods: {
    async fetchActiveLeague() {
      try {
        const response = await api.get('/leagues');
        const leagues = response.data;
        this.activeLeague = leagues.find(l => l.status === 'ongoing') || leagues[0] || null;
      } catch (error) {
        console.error('Error fetching active league:', error);
      }
    }
  }
};
</script>

