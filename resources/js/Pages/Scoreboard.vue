<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white">
    <div class="container mx-auto px-4 py-8">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-5xl font-bold mb-2">{{ league?.name || 'Scoreboard' }}</h1>
        <div class="flex items-center justify-center gap-4 text-xl">
          <span v-if="league?.status === 'ongoing'" class="flex items-center gap-2">
            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
            LIVE
          </span>
          <span v-else-if="league?.status === 'ended'" class="text-gray-400">ENDED</span>
          <span v-else class="text-gray-400">NOT STARTED</span>
          <span v-if="league?.duration" class="text-gray-300">
            Duration: {{ league.duration }} minutes
          </span>
        </div>
      </div>

      <!-- Teams Score Display -->
      <div v-if="teams.length === 2" class="grid grid-cols-2 gap-6 mb-8">
        <div
          v-for="team in teams"
          :key="team.id"
          :class="[
            'bg-white/10 backdrop-blur-lg rounded-2xl p-8 border-2 transition-all',
            team.field_side === 'home' ? 'border-blue-400' : 'border-red-400'
          ]"
        >
          <div class="text-center">
            <div class="text-2xl font-semibold mb-2">{{ team.name }}</div>
            <div class="text-6xl font-bold mb-4">{{ team.final_score }}</div>
            <div class="text-sm text-gray-300">
              Field Goals: {{ team.field_goal_score }}
            </div>
            <div class="text-sm text-gray-300 mt-2">
              {{ team.field_side === 'home' ? 'HOME' : 'AWAY' }}
            </div>
          </div>
        </div>
      </div>

      <!-- Single Team Display (if only one team) -->
      <div v-else-if="teams.length === 1" class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 mb-8">
        <div class="text-center">
          <div class="text-3xl font-semibold mb-4">{{ teams[0].name }}</div>
          <div class="text-7xl font-bold mb-4">{{ teams[0].final_score }}</div>
          <div class="text-lg text-gray-300">
            Field Goals: {{ teams[0].field_goal_score }}
          </div>
        </div>
      </div>

      <!-- Players Stats -->
      <div v-if="teams.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div
          v-for="team in teams"
          :key="team.id"
          class="bg-white/10 backdrop-blur-lg rounded-2xl p-6"
        >
          <h3 class="text-2xl font-bold mb-4">{{ team.name }} Players</h3>
          <div class="space-y-3">
            <div
              v-for="player in team.players"
              :key="player.id"
              class="flex justify-between items-center bg-white/5 rounded-lg p-3"
            >
              <span class="font-medium">{{ player.name }}</span>
              <div class="flex gap-4 text-sm">
                <span class="text-green-400">Goals: {{ player.goals }}</span>
                <span class="text-red-400">Fouls: {{ player.fouls }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Events -->
      <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6">
        <h3 class="text-2xl font-bold mb-4">Recent Events</h3>
        <div class="space-y-2 max-h-64 overflow-y-auto">
          <div
            v-for="event in recentEvents"
            :key="event.id"
            class="flex items-center justify-between bg-white/5 rounded-lg p-3 text-sm"
          >
            <div class="flex items-center gap-3">
              <span
                :class="[
                  'px-2 py-1 rounded text-xs font-semibold',
                  event.type === 'goal' ? 'bg-green-500' :
                  event.type === 'foul' ? 'bg-red-500' :
                  event.type === 'field_goal' ? 'bg-yellow-500' :
                  'bg-blue-500'
                ]"
              >
                {{ event.type.toUpperCase() }}
              </span>
              <span>{{ event.team?.name }}</span>
              <span v-if="event.player" class="text-gray-400">
                - {{ event.player.name }}
              </span>
            </div>
            <span class="text-gray-400">
              {{ formatTime(event.created_at) }}
            </span>
          </div>
          <div v-if="recentEvents.length === 0" class="text-center text-gray-400 py-4">
            No events yet
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../axios';

export default {
  name: 'Scoreboard',
  data() {
    return {
      league: null,
      teams: [],
      recentEvents: [],
      interval: null
    };
  },
  mounted() {
    this.fetchScoreboard();
    // Refresh every 2 seconds for real-time updates
    this.interval = setInterval(() => {
      this.fetchScoreboard();
    }, 2000);
  },
  beforeUnmount() {
    if (this.interval) {
      clearInterval(this.interval);
    }
  },
  watch: {
    '$route.params.id'() {
      this.fetchScoreboard();
    }
  },
  methods: {
    async fetchScoreboard() {
      try {
        const leagueId = this.$route.params.id;
        const endpoint = leagueId ? `/scoreboard/${leagueId}` : '/scoreboard';
        const response = await api.get(endpoint);
        this.league = response.data;
        this.teams = response.data.teams || [];
        
        // Collect all events from all teams
        this.recentEvents = [];
        this.teams.forEach(team => {
          if (team.events) {
            this.recentEvents.push(...team.events);
          }
        });
        
        // Sort by created_at descending and limit to 20
        this.recentEvents.sort((a, b) => 
          new Date(b.created_at) - new Date(a.created_at)
        );
        this.recentEvents = this.recentEvents.slice(0, 20);
      } catch (error) {
        console.error('Error fetching scoreboard:', error);
      }
    },
    formatTime(dateString) {
      const date = new Date(dateString);
      return date.toLocaleTimeString();
    }
  }
};
</script>

