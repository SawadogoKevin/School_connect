package com.schoolconnect.app.data.model

data class MatiereNote(
    val matiere_id: Int,
    val matiere: String,
    val coefficient: Int,
    val note: Double?
)

data class NotesResponse(
    val success: Boolean,
    val trimestre: Int,
    val matieres: List<MatiereNote>,
    val moyenne_trimestre: Double?
)

data class MoyennesAnnuelles(
    val trimestre_1: Double?,
    val trimestre_2: Double?,
    val trimestre_3: Double?
)

data class MoyennesAnnuellesResponse(
    val success: Boolean,
    val moyennes: MoyennesAnnuelles
)
