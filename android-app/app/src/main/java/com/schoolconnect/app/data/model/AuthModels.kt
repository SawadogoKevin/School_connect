package com.schoolconnect.app.data.model

data class LoginRequest(
    val email: String,
    val password: String
)

data class RegisterRequest(
    val nom: String,
    val prenom: String,
    val email: String,
    val telephone: String?,
    val password: String,
    val password_confirmation: String,
    val matricule: String
)

data class AjouterEnfantRequest(
    val matricule: String
)

data class LoginResponse(
    val success: Boolean,
    val message: String?,
    val token: String?,
    val parent: Parent?
)

data class Parent(
    val id: Int,
    val nom: String,
    val prenom: String,
    val email: String,
    val telephone: String?,
    val photo: String?
)

data class ChangePasswordRequest(
    val current_password: String,
    val new_password: String,
    val new_password_confirmation: String
)

data class SimpleResponse(
    val success: Boolean,
    val message: String?
)
