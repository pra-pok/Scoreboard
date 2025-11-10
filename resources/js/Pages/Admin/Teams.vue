<template>
  <div class="min-h-screen bg-gray-100 p-8">
    <div class="container mx-auto">
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold">Teams</h1>
        <button
          @click="showCreateModal = true"
          class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
        >
          Create Team
        </button>
      </div>

      <!-- Teams List -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="team in teams"
          :key="team.id"
          class="bg-white rounded-lg shadow p-6"
        >
          <h2 class="text-2xl font-semibold mb-2">{{ team.name }}</h2>
          <div class="space-y-2 text-sm text-gray-600 mb-4">
            <p>Field Side: 
              <span :class="{
                'text-blue-600': team.field_side === 'home',
                'text-red-600': team.field_side === 'away'
              }">
                {{ team.field_side.toUpperCase() }}
              </span>
            </p>
            <p>Final Score: {{ team.final_score }}</p>
            <p>Field Goal Score: {{ team.field_goal_score }}</p>
            <p>Wins: {{ team.wins }}</p>
            <p>Losses: {{ team.losses }}</p>
            <p>Halftime Alert: {{ team.halftime_alert_duration }} min</p>
            <p v-if="team.league">League: {{ team.league.name }}</p>
            <p>Players: {{ team.players?.length || 0 }}</p>
          </div>
          
          <div class="flex gap-2 flex-wrap">
            <button
              @click="openScoreModal(team)"
              class="bg-green-600 text-white px-4 py-1 rounded text-sm hover:bg-green-700"
            >
              Update Score
            </button>
            <button
              @click="changeFieldSide(team.id)"
              class="bg-purple-600 text-white px-4 py-1 rounded text-sm hover:bg-purple-700"
            >
              Change Side
            </button>
            <button
              @click="openAddGoalModal(team)"
              class="bg-yellow-600 text-white px-4 py-1 rounded text-sm hover:bg-yellow-700"
            >
              Add Goal
            </button>
            <button
              @click="editTeam(team)"
              class="bg-gray-600 text-white px-4 py-1 rounded text-sm hover:bg-gray-700"
            >
              Edit
            </button>
            <button
              @click="deleteTeam(team.id)"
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
            {{ showEditModal ? 'Edit Team' : 'Create Team' }}
          </h2>
          <form @submit.prevent="saveTeam">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium mb-1">Team Name</label>
                <input
                  v-model="form.name"
                  type="text"
                  required
                  class="w-full border rounded px-3 py-2"
                />
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Field Side</label>
                <select
                  v-model="form.field_side"
                  required
                  class="w-full border rounded px-3 py-2"
                >
                  <option value="home">Home</option>
                  <option value="away">Away</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Halftime Alert Duration (minutes)</label>
                <input
                  v-model.number="form.halftime_alert_duration"
                  type="number"
                  min="1"
                  class="w-full border rounded px-3 py-2"
                />
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">League (optional)</label>
                <select
                  v-model="form.league_id"
                  class="w-full border rounded px-3 py-2"
                >
                  <option value="">None</option>
                  <option
                    v-for="league in leagues"
                    :key="league.id"
                    :value="league.id"
                  >
                    {{ league.name }}
                  </option>
                </select>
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

      <!-- Score Update Modal -->
      <div
        v-if="showScoreModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        @click.self="showScoreModal = false"
      >
        <div class="bg-white rounded-lg p-8 max-w-md w-full">
          <h2 class="text-2xl font-bold mb-4">Update Score for {{ selectedTeam?.name }}</h2>
          <form @submit.prevent="updateScore">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium mb-1">Final Score</label>
                <input
                  v-model.number="scoreForm.final_score"
                  type="number"
                  min="0"
                  class="w-full border rounded px-3 py-2"
                />
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Field Goal Score</label>
                <input
                  v-model.number="scoreForm.field_goal_score"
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
                Update
              </button>
              <button
                type="button"
                @click="showScoreModal = false"
                class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400"
              >
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Add Goal Modal -->
      <div
        v-if="showGoalModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        @click.self="showGoalModal = false"
      >
        <div class="bg-white rounded-lg p-8 max-w-md w-full">
          <h2 class="text-2xl font-bold mb-4">Add Goal for {{ selectedTeam?.name }}</h2>
          <form @submit.prevent="addGoal">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium mb-1">Select Player</label>
                <select
                  v-model="goalForm.player_id"
                  required
                  class="w-full border rounded px-3 py-2"
                >
                  <option value="">Select Player</option>
                  <option
                    v-for="player in selectedTeam?.players || []"
                    :key="player.id"
                    :value="player.id"
                  >
                    {{ player.name }}
                  </option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Goal Type</label>
                <select
                  v-model="goalForm.type"
                  required
                  class="w-full border rounded px-3 py-2"
                >
                  <option value="goal">Regular Goal</option>
                  <option value="field_goal">Field Goal</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Value</label>
                <input
                  v-model.number="goalForm.value"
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
                Add Goal
              </button>
              <button
                type="button"
                @click="showGoalModal = false"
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
  name: 'Teams',
  data() {
    return {
      teams: [],
      leagues: [],
      showCreateModal: false,
      showEditModal: false,
      showScoreModal: false,
      showGoalModal: false,
      selectedTeam: null,
      form: {
        name: '',
        field_side: 'home',
        halftime_alert_duration: 15,
        league_id: null
      },
      scoreForm: {
        final_score: 0,
        field_goal_score: 0
      },
      goalForm: {
        player_id: '',
        type: 'goal',
        value: 1
      }
    };
  },
  mounted() {
    this.fetchTeams();
    this.fetchLeagues();
  },
  methods: {
    async fetchTeams() {
      try {
        const response = await api.get('/teams');
        this.teams = response.data;
      } catch (error) {
        console.error('Error fetching teams:', error);
        alert('Error fetching teams');
      }
    },
    async fetchLeagues() {
      try {
        const response = await api.get('/leagues');
        this.leagues = response.data;
      } catch (error) {
        console.error('Error fetching leagues:', error);
      }
    },
    async saveTeam() {
      try {
        if (this.showEditModal) {
          await api.put(`/teams/${this.form.id}`, this.form);
        } else {
          await api.post('/teams', this.form);
        }
        this.closeModal();
        this.fetchTeams();
      } catch (error) {
        console.error('Error saving team:', error);
        alert('Error saving team');
      }
    },
    async changeFieldSide(id) {
      try {
        await api.post(`/teams/${id}/change-field-side`);
        this.fetchTeams();
      } catch (error) {
        console.error('Error changing field side:', error);
        alert('Error changing field side');
      }
    },
    async updateScore() {
      try {
        await api.put(`/teams/${this.selectedTeam.id}/score`, this.scoreForm);
        this.showScoreModal = false;
        this.fetchTeams();
      } catch (error) {
        console.error('Error updating score:', error);
        alert('Error updating score');
      }
    },
    async addGoal() {
      try {
        await api.post('/events', {
          team_id: this.selectedTeam.id,
          player_id: this.goalForm.player_id,
          type: this.goalForm.type,
          value: this.goalForm.value
        });
        this.showGoalModal = false;
        this.goalForm = { player_id: '', type: 'goal', value: 1 };
        this.fetchTeams();
      } catch (error) {
        console.error('Error adding goal:', error);
        alert('Error adding goal');
      }
    },
    openScoreModal(team) {
      this.selectedTeam = team;
      this.scoreForm = {
        final_score: team.final_score,
        field_goal_score: team.field_goal_score
      };
      this.showScoreModal = true;
    },
    openAddGoalModal(team) {
      this.selectedTeam = team;
      this.goalForm = { player_id: '', type: 'goal', value: 1 };
      this.showGoalModal = true;
    },
    editTeam(team) {
      this.form = {
        id: team.id,
        name: team.name,
        field_side: team.field_side,
        halftime_alert_duration: team.halftime_alert_duration,
        league_id: team.league_id
      };
      this.showEditModal = true;
    },
    async deleteTeam(id) {
      if (!confirm('Are you sure you want to delete this team?')) return;
      
      try {
        await api.delete(`/teams/${id}`);
        this.fetchTeams();
      } catch (error) {
        console.error('Error deleting team:', error);
        alert('Error deleting team');
      }
    },
    closeModal() {
      this.showCreateModal = false;
      this.showEditModal = false;
      this.form = {
        name: '',
        field_side: 'home',
        halftime_alert_duration: 15,
        league_id: null
      };
    }
  }
};
</script>

