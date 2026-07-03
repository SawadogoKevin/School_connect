package com.schoolconnect.app.data.model

data class Paiement(
    val id: Int,
    val montant: Double,
    val date_paiement: String
)

data class PaiementsResponse(
    val success: Boolean,
    val paiements: List<Paiement>,
    val frais_scolarite: Double,
    val total_paye: Double,
    val reste_a_payer: Double
)
