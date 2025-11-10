<template>
  <div class="min-h-screen bg-gray-100 p-8">
    <div class="container mx-auto">
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold">Players</h1>
        <div class="flex gap-4">
          <button
            @click="showAvailableOnly = !showAvailableOnly"
            :class="[
              'px-4 py-2 rounded-lg',
              showAvailableOnly ? 'bg-green-600 text-white' : 'bg-gray-300 text-gray-700'
            ]"
          >
            {{ showAvailableOnly ? 'Show All' : 'Show Available Only' }}
          </button>
          <button
            @click="showCreateModal = true"
            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
          >
            Create Player
          </button>
        </div>
      </div>

      <!-- Players List -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="player in filteredPlayers"
          :key="player.id"
          class="bg-white rounded-lg shadow p-6"
        >
          <h2 class="text-2xl font-semibold mb-2">{{ player.name }}</h2>
          <div class="space-y-2 text-sm text-gray-600 mb-4">
            <p>Goals: <span class="font-semibold text-green-600">{{ player.goals }}</span></p>
            <p>Fouls: <span class="font-semibold text-red-600">{{ player.fouls }}</span></p>
            <p v-if="player.team">
              Team: <span class="font-semibold">{{ player.team.name }}</span>
            </p>
            <p v-else class="text-blue-600 font-semibold">Available</p>
          </div>
          
          <div class="flex gap-2 flex-wrap">
            <button
              @click="addGoal(player.id)"
              class="bg-green-600 text-white px-4 py-1 rounded text-sm hover:bg-green-700"
            >
              Add Goal
            </button>
            <button
              @click="addFoul(player.id)"
              class="bg-red-600 text-white px-4 py-1 rounded text-sm hover:bg-red-700"
            >
              Add Foul
            </button>
            <button
              @click="editPlayer(player)"
              class="bg-gray-600 text-white px-4 py-1 rounded text-sm hover:bg-gray-700"
            >
              Edit
            </button>
            <button
              @click="deletePlayer(player.id)"
              class="bg-red-600 text-white px-4 py-1 rounded text-sm hover:bg-red-700"
            >
              Delete
            </button>
          </div>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <div
        v-if="showCreateModal || showEditModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        @click.self="closeModal"
      >
        <div class="bg-white rounded-lg p-8 max-w-md w-full">
          <h2 class="text-2xl font-bold mb-4">
            {{ showEditModal ? 'Edit Player' : 'Create Player' }}
          </h2>
          <form @submit.prevent="savePlayer">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium mb-1">Player Name</label>
                <input
                  v-model="form.name"
                  type="text"
                  required
                  class="w-full border rounded px-3 py-2"
                />
              </div>
              <div v-if="showEditModal">
                <label class="block text-sm font-medium mb-1">Goals</label>
                <input
                  v-model.number="form.goals"
                  type="number"
                  min="0"
                  class="w-full border rounded px-3 py-2"
                />
              </div>
              <div v-if="showEditModal">
                <label class="block text-sm font-medium mb-1">Fouls</label>
                <input
                  v-model.number="form.fouls"
                  type="number"
                  min="0"
                  class="w-full border rounded px-3 py-2"
                />
              </div>
            </div>
            <div class="flex gap-4 mt-6">
              <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700"
              >
                Save
              </button>
              <button
                type="button"
                @click="closeModal"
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
  name: 'Players',
  data() {
    return {
      players: [],
      showCreateModal: false,
      showEditModal: false,
      showAvailableOnly: false,
      form: {
        name: '',
        goals: 0,
        fouls: 0
      }
    };
  },
  computed: {
    filteredPlayers() {
      if (this.showAvailableOnly) {
        return this.players.filter(p => !p.team_id);
      }
      return this.players;
    }
  },
  mounted() {
    this.fetchPlayers();
  },
  methods: {
    async fetchPlayers() {
      try {
        const response = await api.get('/players');
        this.players = response.data;
      } catch (error) {
        console.error('Error fetching players:', error);
        alert('Error fetching players');
      }
    },
    async savePlayer() {
      try {
        if (this.showEditModal) {
          await api.put(`/players/${this.form.id}`, this.form);
        } else {
          await api.post('/players', this.form);
        }
        this.closeModal();
        this.fetchPlayers();
      } catch (error) {
        console.error('Error saving player:', error);
        alert('Error saving player');
      }
    },
    async addGoal(id) {
      try {
        await api.post(`/players/${id}/goal`);
        this.fetchPlayers();
      } catch (error) {
        console.error('Error adding goal:', error);
        alert('Error adding goal');
      }
    },
    async addFoul(id) {
      try {
        await api.post(`/players/${id}/foul`);
        this.fetchPlayers();
      } catch (error) {
        console.error('Error adding foul:', error);
        alert('Error adding foul');
      }
    },
    editPlayer(player) {
      this.form = {
        id: player.id,
        name: player.name,
        goals: player.goals,
        fouls: player.fouls
      };
      this.showEditModal = true;
    },
    async deletePlayer(id) {
      if (!confirm('Are you sure you want to delete this player?')) return;
      
      try {
        await api.delete(`/players/${id}`);
        this.fetchPlayers();
      } catch (error) {
        console.error('Error deleting player:', error);
        alert('Error deleting player');
      }
    },
    closeModal() {
      this.showCreateModal = false;
      this.showEditModal = false;
      this.form = { name: '', goals: 0, fouls: 0 };
    }
  }
};
</script>

