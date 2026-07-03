package com.schoolconnect.app.data.model

data class Annonce(
    val id: Int,
    val titre: String,
    val contenu: String,
    val type: String,
    val classe: String?,
    val date: String
)

data class AnnoncesResponse(
    val success: Boolean,
    val annonces: List<Annonce>
)
