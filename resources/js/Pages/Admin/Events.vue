<template>
  <div class="min-h-screen bg-gray-100 p-8">
    <div class="container mx-auto">
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold">Events</h1>
        <button
          @click="showCreateModal = true"
          class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
        >
          Create Event
        </button>
      </div>

      <!-- Events List -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Type
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Team
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Player
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Value
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Time
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="event in events" :key="event.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  :class="[
                    'px-2 py-1 rounded text-xs font-semibold',
                    event.type === 'goal' ? 'bg-green-500 text-white' :
                    event.type === 'foul' ? 'bg-red-500 text-white' :
                    event.type === 'field_goal' ? 'bg-yellow-500 text-white' :
                    'bg-blue-500 text-white'
                  ]"
                >
                  {{ event.type.toUpperCase() }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ event.team?.name }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ event.player?.name || 'N/A' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ event.value }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatTime(event.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button
                  @click="deleteEvent(event.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  Delete
                </button>
              </td>
            </tr>
            <tr v-if="events.length === 0">
              <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                No events found
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Create Event Modal -->
      <div
        v-if="showCreateModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        @click.self="showCreateModal = false"
      >
        <div class="bg-white rounded-lg p-8 max-w-md w-full">
          <h2 class="text-2xl font-bold mb-4">Create Event</h2>
          <form @submit.prevent="createEvent">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium mb-1">Event Type</label>
                <select
                  v-model="form.type"
                  required
                  class="w-full border rounded px-3 py-2"
                  @change="onTypeChange"
                >
                  <option value="goal">Goal</option>
                  <option value="field_goal">Field Goal</option>
                  <option value="foul">Foul</option>
                  <option value="half_time">Half Time</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Team</label>
                <select
                  v-model="form.team_id"
                  required
                  class="w-full border rounded px-3 py-2"
                  @change="loadTeamPlayers"
                >
                  <option value="">Select Team</option>
                  <option
                    v-for="team in teams"
                    :key="team.id"
                    :value="team.id"
                  >
                    {{ team.name }}
                  </option>
                </select>
              </div>
              <div v-if="form.type !== 'half_time' && form.team_id">
                <label class="block text-sm font-medium mb-1">Player</label>
                <select
                  v-model="form.player_id"
                  :required="form.type !== 'half_time'"
                  class="w-full border rounded px-3 py-2"
                >
                  <option value="">Select Player</option>
                  <option
                    v-for="player in availablePlayers"
                    :key="player.id"
                    :value="player.id"
                  >
                    {{ player.name }}
                  </option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Value</label>
                <input
                  v-model.number="form.value"
                  type="number"
                  min="1"
                  value="1"
                  class="w-full border rounded px-3 py-2"
                />
              </div>
            </div>
            <div class="flex gap-4 mt-6">
              <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700"
              >
                Create
              </button>
              <button
                type="button"
                @click="showCreateModal = false"
                class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400"
              >
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../../axios';

export default {
  name: 'Events',
  data() {
    return {
      events: [],
      teams: [],
      availablePlayers: [],
      showCreateModal: false,
      form: {
        type: 'goal',
        team_id: '',
        player_id: '',
        value: 1
      }
    };
  },
  mounted() {
    this.fetchEvents();
    this.fetchTeams();
  },
  methods: {
    async fetchEvents() {
      try {
        const response = await api.get('/events');
        this.events = response.data;
      } catch (error) {
        console.error('Error fetching events:', error);
        alert('Error fetching events');
      }
    },
    async fetchTeams() {
      try {
        const response = await api.get('/teams');
        this.teams = response.data;
      } catch (error) {
        console.error('Error fetching teams:', error);
      }
    },
    async loadTeamPlayers() {
      if (!this.form.team_id) {
        this.availablePlayers = [];
        return;
      }
      
      try {
        const response = await api.get(`/teams/${this.form.team_id}`);
        this.availablePlayers = response.data.players || [];
      } catch (error) {
        console.error('Error fetching team players:', error);
      }
    },
    onTypeChange() {
      if (this.form.type === 'half_time') {
        this.form.player_id = '';
      }
    },
    async createEvent() {
      try {
        const payload = {
          type: this.form.type,
          team_id: this.form.team_id,
          value: this.form.value
        };
        
        if (this.form.type !== 'half_time' && this.form.player_id) {
          payload.player_id = this.form.player_id;
        }
        
        await api.post('/events', payload);
        this.showCreateModal = false;
        this.form = { type: 'goal', team_id: '', player_id: '', value: 1 };
        this.fetchEvents();
        alert('Event created successfully');
      } catch (error) {
        console.error('Error creating event:', error);
        alert(error.response?.data?.errors || 'Error creating event');
      }
    },
    async deleteEvent(id) {
      if (!confirm('Are you sure you want to delete this event?')) return;
      
      try {
        await api.delete(`/events/${id}`);
        this.fetchEvents();
      } catch (error) {
        console.error('Error deleting event:', error);
        alert('Error deleting event');
      }
    },
    formatTime(dateString) {
      if (!dateString) return '';
      return new Date(dateString).toLocaleString();
    }
  }
};
</script>

