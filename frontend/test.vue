<template>
  <div class="dashboard">
    <!-- En-tête du Tableau de Bord -->
    <header class="dashboard-header">
      <h2>📋 Tableau de Bord - Gestionnaire</h2>
      <p>Suivi en temps réel des consultations vétérinaires</p>
    </header>

    <!-- Barre de Filtrage Avancée (Réseau & BDD) -->
    <section class="filters-section">
      <div class="filter-group">
        <label for="doctor-filter">Filtrer par Vétérinaire :</label>
        <select id="doctor-filter" v-model="selectedDoctor" @change="applyFilters">
          <option value="">Tous les médecins</option>
          <option value="1">Dr. Traoré</option>
          <option value="2">Dr. Nguyen</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="cabinet-filter">Cabinet :</label>
        <select id="cabinet-filter" v-model="selectedCabinet" @change="applyFilters">
          <option value="">Tous les cabinets</option>
          <option value="Salle A-102">Salle A-102</option>
          <option value="Salle B-205">Salle B-205</option>
        </select>
      </div>
    </section>

    <!-- Liste des Consultations Active -->
    <main class="appointments-list">
      <div v-if="filteredAppointments.length === 0" class="empty-state">
        <p>Aucune consultation ne correspond à ces critères de recherche.</p>
      </div>

      <div 
        v-for="appointment in filteredAppointments" 
        :key="appointment.id_rendez_vous"
        class="appointment-card"
        :class="`status-${appointment.statut.toLowerCase()}`"
      >
        <div class="card-info">
          <h3>🐾 {{ appointment.nom_animal }} <span>({{ appointment.espece }})</span></h3>
          <p><strong>Propriétaire :</strong> {{ appointment.nom_client }}</p>
          <p><strong>Vétérinaire :</strong> {{ appointment.nom_medecin }}</p>
          <p><strong>Cabinet :</strong> {{ appointment.cabinet }}</p>
        </div>
        
        <div class="card-meta">
          <span class="badge">{{ appointment.statut }}</span>
          <p class="date-text">{{ formatDate(appointment.datetime_prevue) }}</p>
          <!-- Bouton d'action pour le gestionnaire -->
          <button 
            v-if="appointment.statut === 'Planifié'"
            @click="moveToTrash(appointment.id_rendez_vous)"
            class="btn-trash"
          >
            Mettre à la corbeille
          </button>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

// 1. Définition stricte des types (TypeScript) pour valider l'autocomplétion
interface Appointment {
  id_rendez_vous: number;
  nom_animal: string;
  espece: string;
  nom_client: string;
  nom_medecin: string;
  cabinet: string;
  datetime_prevue: string;
  statut: 'Planifié' | 'Repoussé' | 'Annulé' | 'Terminé';
}

// 2. Variables réactives pour les filtres
const selectedDoctor = ref<string>('')
const selectedCabinet = ref<string>('')

// 3. Simulation d'un jeu de données provenant de votre base SQL
const appointments = ref<Appointment[]>([
  {
    id_rendez_vous: 1,
    nom_animal: 'Médor',
    espece: 'Chien',
    nom_client: 'Dupont Jean',
    nom_medecin: 'Dr. Traoré',
    cabinet: 'Salle A-102',
    datetime_prevue: '2026-12-15T14:00:00',
    statut: 'Planifié'
  },
  {
    id_rendez_vous: 2,
    nom_animal: 'Réglisse',
    espece: 'Chat',
    nom_client: 'Martin Sophie',
    nom_medecin: 'Dr. Nguyen',
    cabinet: 'Salle B-205',
    datetime_prevue: '2026-12-16T10:30:00',
    statut: 'Planifié'
  }
])

// 4. Logique de filtrage dynamique (Computed property)
const filteredAppointments = computed(() => {
  return appointments.value.filter(app => {
    const matchDoctor = selectedDoctor.value === '' || app.nom_medecin.includes(selectedDoctor.value === '1' ? 'Traoré' : 'Nguyen')
    const matchCabinet = selectedCabinet.value === '' || app.cabinet === selectedCabinet.value
    return matchDoctor && matchCabinet
  })
})

// 5. Fonctions métiers pour tester les méthodes JavaScript
const applyFilters = (): void => {
  console.log(`Filtres appliqués : Docteur ID ${selectedDoctor.value} | Cabinet ${selectedCabinet.value}`)
}

const moveToTrash = (id: number): void => {
  const index = appointments.value.findIndex(app => app.id_rendez_vous === id)
  if (index !== -1) {
    appointments.value[index].statut = 'Annulé'
    alert(`La consultation N°${id} a été déplacée dans la corbeille. (Simulé via modification d'état)`)
  }
}

const formatDate = (isoString: string): string => {
  const date = new Date(isoString)
  return date.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}
</script>

<style scoped>
.dashboard { padding: 24px; background: #ffffff; border-radius: 12px; max-width: 800px; margin: 0 auto; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
.dashboard-header h2 { color: #1e293b; margin: 0; }
.dashboard-header p { color: #64748b; margin: 4px 0 20px 0; }

.filters-section { display: flex; gap: 16px; background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 24px; }
.filter-group { display: flex; flex-direction: column; gap: 6px; flex: 1; }
.filter-group label { font-size: 13px; font-weight: 600; color: #475569; }
.filter-group select { padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; }

.appointment-card { display: flex; justify-content: space-between; align-items: center; padding: 16px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 12px; border-left: 4px solid #3b82f6; }
.card-info h3 { margin: 0 0 8px 0; font-size: 18px; color: #0f172a; }
.card-info h3 span { font-size: 14px; font-weight: normal; color: #64748b; }
.card-info p { margin: 4px 0; font-size: 14px; color: #334155; }

.card-meta { text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
.badge { background: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
.date-text { margin: 0; font-size: 13px; color: #64748b; }

.btn-trash { background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; transition: background 0.2s; }
.btn-trash:hover { background: #dc2626; }
.empty-state { text-align: center; color: #94a3b8; padding: 40px 0; }
</style>
