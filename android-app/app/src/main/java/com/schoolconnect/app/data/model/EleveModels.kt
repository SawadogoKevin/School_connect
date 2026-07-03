package com.schoolconnect.app.data.model

data class Eleve(
    val id: Int,
    val matricule: String?,
    val nom: String,
    val prenom: String,
    val date_naissance: String?,
    val photo: String?,
    val classe: String?,
    val classe_id: Int?,
    val annee_scolaire: String?
)

data class MesEnfantsResponse(
    val success: Boolean,
    val eleves: List<Eleve>
)

data class AjouterEnfantResponse(
    val success: Boolean,
    val message: String?,
    val eleve: Eleve?
)

data class NoteRecente(
    val id: Int,
    val matiere: String,
    val note: Double,
    val trimestre: Int,
    val date: String
)

data class DashboardResponse(
    val success: Boolean,
    val eleve: Eleve,
    val moyenne_generale: Double?,
    val rang: Int?,
    val total_eleves: Int?,
    val trimestre: Int,
    val dernieres_notes: List<NoteRecente>
)
