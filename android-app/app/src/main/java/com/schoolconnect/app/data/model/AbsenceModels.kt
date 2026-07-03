package com.schoolconnect.app.data.model

data class Absence(
    val id: Int,
    val date_absence: String,
    val motif: String?,
    val justifiee: Boolean
)

data class AbsencesResponse(
    val success: Boolean,
    val absences: List<Absence>,
    val total_absences: Int
)
