<template>
  <div class="min-h-screen bg-gray-100 p-8">
    <div class="container mx-auto">
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold">Leagues</h1>
        <button
          @click="showCreateModal = true"
          class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
        >
          Create League
        </button>
      </div>

      <!-- Leagues List -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="league in leagues"
          :key="league.id"
          class="bg-white rounded-lg shadow p-6"
        >
          <h2 class="text-2xl font-semibold mb-2">{{ league.name }}</h2>
          <div class="space-y-2 text-sm text-gray-600 mb-4">
            <p>Duration: {{ league.duration || 'N/A' }} minutes</p>
            <p>Status: 
              <span :class="{
                'text-green-600': league.status === 'ongoing',
                'text-red-600': league.status === 'ended',
                'text-gray-600': league.status === 'not_started'
              }">
                {{ league.status.toUpperCase() }}
              </span>
            </p>
            <p v-if="league.start_date">
              Started: {{ formatDate(league.start_date) }}
            </p>
            <p v-if="league.end_date">
              Ended: {{ formatDate(league.end_date) }}
            </p>
            <p>Teams: {{ league.teams?.length || 0 }}</p>
          </div>
          
          <div class="flex gap-2 flex-wrap">
            <button
              v-if="league.status === 'not_started'"
              @click="startLeague(league.id)"
              class="bg-green-600 text-white px-4 py-1 rounded text-sm hover:bg-green-700"
            >
              Start
            </button>
            <button
              v-if="league.status === 'ongoing'"
              @click="endLeague(league.id)"
              class="bg-red-600 text-white px-4 py-1 rounded text-sm hover:bg-red-700"
            >
              End
            </button>
            <button
              v-if="league.status === 'not_started'"
              @click="openRegisterModal(league)"
              class="bg-blue-600 text-white px-4 py-1 rounded text-sm hover:bg-blue-700"
            >
              Register Teams
            </button>
            <button
              v-if="league.status === 'ended'"
              @click="resetLeague(league.id)"
              class="bg-purple-600 text-white px-4 py-1 rounded text-sm hover:bg-purple-700"
            >
              Reset League
            </button>
            <button
              @click="editLeague(league)"
              class="bg-gray-600 text-white px-4 py-1 rounded text-sm hover:bg-gray-700"
            >
              Edit
            </button>
            <button
              @click="deleteLeague(league.id)"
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
            {{ showEditModal ? 'Edit League' : 'Create League' }}
          </h2>
          <form @submit.prevent="saveLeague">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium mb-1">League Name</label>
                <input
                  v-model="form.name"
                  type="text"
                  required
                  class="w-full border rounded px-3 py-2"
                />
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Duration (minutes)</label>
                <input
                  v-model.number="form.duration"
                  type="number"
                  min="1"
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

      <!-- Register Teams Modal -->
      <div
        v-if="showRegisterModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        @click.self="showRegisterModal = false"
      >
        <div class="bg-white rounded-lg p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <h2 class="text-2xl font-bold mb-4">Register Teams for {{ selectedLeague?.name }}</h2>
          
          <div class="space-y-6">
            <div v-for="(team, index) in registrationForm.teams" :key="index" class="border rounded p-4">
              <h3 class="font-semibold mb-2">Team {{ index + 1 }}</h3>
              <select
                v-model="registrationForm.teams[index].teamId"
                class="w-full border rounded px-3 py-2 mb-2"
                @change="loadTeamPlayers(index)"
              >
                <option value="">Select Team</option>
                <option
                  v-for="team in availableTeams"
                  :key="team.id"
                  :value="team.id"
                >
                  {{ team.name }}
                </option>
              </select>
              
              <div v-if="registrationForm.teams[index].teamId" class="mt-4">
                <label class="block text-sm font-medium mb-2">Select Players</label>
                <div v-if="getAvailablePlayersForTeam(index).length === 0" class="text-gray-500 text-sm py-2">
                  <span v-if="availablePlayers.length === 0">
                    No available players. All players are currently assigned to teams.
                  </span>
                  <span v-else>
                    No players available for this team. All players are already selected for other teams.
                  </span>
                </div>
                <div v-else class="space-y-2 max-h-48 overflow-y-auto">
                  <label
                    v-for="player in getAvailablePlayersForTeam(index)"
                    :key="player.id"
                    class="flex items-center gap-2"
                  >
                    <input
                      type="checkbox"
                      :value="player.id"
                      v-model="registrationForm.teams[index].playerIds"
                    />
                    <span>{{ player.name }}</span>
                  </label>
                </div>
                <div v-if="registrationForm.teams[index].playerIds && registrationForm.teams[index].playerIds.length > 0" class="mt-2 text-sm text-gray-600">
                  Selected: {{ registrationForm.teams[index].playerIds.length }} player(s)
                </div>
              </div>
            </div>
            
            <button
              @click="addTeamSlot"
              class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400"
            >
              Add Team
            </button>
          </div>
          
          <div class="flex gap-4 mt-6">
            <button
              @click="registerTeams"
              class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700"
            >
              Register Teams
            </button>
            <button
              @click="showRegisterModal = false"
              class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../../axios';

export default {
  name: 'Leagues',
  data() {
    return {
      leagues: [],
      showCreateModal: false,
      showEditModal: false,
      showRegisterModal: false,
      selectedLeague: null,
      form: {
        name: '',
        duration: null
      },
      availableTeams: [],
      availablePlayers: [],
      registrationForm: {
        teams: [{ teamId: '', playerIds: [] }]
      }
    };
  },
  mounted() {
    this.fetchLeagues();
    this.fetchAvailableTeams();
    this.fetchAvailablePlayers();
  },
  methods: {
    async fetchLeagues() {
      try {
        const response = await api.get('/leagues');
        this.leagues = response.data;
      } catch (error) {
        console.error('Error fetching leagues:', error);
        alert('Error fetching leagues');
      }
    },
    async fetchAvailableTeams() {
      try {
        const response = await api.get('/teams');
        this.availableTeams = response.data;
      } catch (error) {
        console.error('Error fetching teams:', error);
      }
    },
    async fetchAvailablePlayers() {
      try {
        const response = await api.get('/players?available=true');
        this.availablePlayers = response.data;
      } catch (error) {
        console.error('Error fetching players:', error);
      }
    },
    async saveLeague() {
      try {
        if (this.showEditModal) {
          await api.put(`/leagues/${this.form.id}`, this.form);
        } else {
          await api.post('/leagues', this.form);
        }
        this.closeModal();
        this.fetchLeagues();
      } catch (error) {
        console.error('Error saving league:', error);
        alert('Error saving league');
      }
    },
    async startLeague(id) {
      try {
        await api.post(`/leagues/${id}/start`);
        this.fetchLeagues();
        alert('League started successfully');
      } catch (error) {
        console.error('Error starting league:', error);
        alert(error.response?.data?.error || 'Error starting league');
      }
    },
    async endLeague(id) {
      try {
        await api.post(`/leagues/${id}/end`);
        this.fetchLeagues();
        this.fetchAvailablePlayers(); // Refresh available players
        alert('League ended successfully. Players have been freed for new leagues.');
      } catch (error) {
        console.error('Error ending league:', error);
        alert(error.response?.data?.error || 'Error ending league');
      }
    },
    async resetLeague(id) {
      if (!confirm('Reset this league? This will free all players and remove teams from the league.')) return;
      
      try {
        await api.post(`/leagues/${id}/reset`);
        this.fetchLeagues();
        this.fetchAvailablePlayers(); // Refresh available players
        alert('League reset successfully. You can now register new teams.');
      } catch (error) {
        console.error('Error resetting league:', error);
        alert(error.response?.data?.error || 'Error resetting league');
      }
    },
    async registerTeams() {
      try {
        const teamIds = this.registrationForm.teams
          .map(t => t.teamId)
          .filter(id => id);
        
        if (teamIds.length === 0) {
          alert('Please select at least one team');
          return;
        }
        
        // Check for duplicate players across teams
        const allSelectedPlayerIds = [];
        this.registrationForm.teams.forEach((team) => {
          if (team.playerIds && team.playerIds.length > 0) {
            allSelectedPlayerIds.push(...team.playerIds);
          }
        });
        
        const uniquePlayerIds = [...new Set(allSelectedPlayerIds)];
        if (allSelectedPlayerIds.length !== uniquePlayerIds.length) {
          alert('Error: Some players are selected for multiple teams. Please select unique players for each team.');
          return;
        }
        
        const playerIds = {};
        this.registrationForm.teams.forEach((team) => {
          if (team.teamId && team.playerIds && team.playerIds.length > 0) {
            playerIds[team.teamId] = team.playerIds;
          }
        });

        await api.post(`/leagues/${this.selectedLeague.id}/register-teams`, {
          team_ids: teamIds,
          player_ids: playerIds
        });
        
        this.showRegisterModal = false;
        this.fetchLeagues();
        this.fetchAvailablePlayers();
        alert('Teams registered successfully');
      } catch (error) {
        console.error('Error registering teams:', error);
        alert(error.response?.data?.error || 'Error registering teams');
      }
    },
    editLeague(league) {
      this.form = {
        id: league.id,
        name: league.name,
        duration: league.duration
      };
      this.showEditModal = true;
    },
    openRegisterModal(league) {
      this.selectedLeague = league;
      this.registrationForm.teams = [{ teamId: '', playerIds: [] }];
      this.showRegisterModal = true;
      // Refresh available players when opening modal
      this.fetchAvailablePlayers();
    },
    loadTeamPlayers(index) {
      // Refresh available players when team selection changes
      this.fetchAvailablePlayers();
    },
    getAvailablePlayersForTeam(teamIndex) {
      // Get all players selected in other teams
      const selectedInOtherTeams = [];
      this.registrationForm.teams.forEach((team, index) => {
        if (index !== teamIndex && team.playerIds && team.playerIds.length > 0) {
          selectedInOtherTeams.push(...team.playerIds);
        }
      });
      
      // Filter out players already selected for other teams
      return this.availablePlayers.filter(player => 
        !selectedInOtherTeams.includes(player.id)
      );
    },
    isPlayerSelectedInOtherTeam(playerId, currentTeamIndex) {
      // Check if player is selected in any other team slot
      return this.registrationForm.teams.some((team, index) => 
        index !== currentTeamIndex && 
        team.playerIds && 
        team.playerIds.includes(playerId)
      );
    },
    addTeamSlot() {
      if (this.registrationForm.teams.length < 2) {
        this.registrationForm.teams.push({ teamId: '', playerIds: [] });
      }
    },
    loadTeamPlayers(index) {
      // This can be used to load players already assigned to a team
      // For now, we'll just use available players
    },
    async deleteLeague(id) {
      if (!confirm('Are you sure you want to delete this league?')) return;
      
      try {
        await api.delete(`/leagues/${id}`);
        this.fetchLeagues();
      } catch (error) {
        console.error('Error deleting league:', error);
        alert('Error deleting league');
      }
    },
    closeModal() {
      this.showCreateModal = false;
      this.showEditModal = false;
      this.form = { name: '', duration: null };
    },
    formatDate(dateString) {
      if (!dateString) return '';
      return new Date(dateString).toLocaleString();
    }
  }
};
</script>

