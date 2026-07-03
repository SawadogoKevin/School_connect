package com.schoolconnect.app.data.repository

import com.schoolconnect.app.data.api.ApiService
import com.schoolconnect.app.data.local.SessionManager
import com.schoolconnect.app.data.model.*

/**
 * Représente le résultat d'un appel réseau : succès avec données,
 * ou échec avec un message d'erreur lisible par l'utilisateur.
 */
sealed class ApiResult<out T> {
    data class Success<T>(val data: T) : ApiResult<T>()
    data class Error(val message: String) : ApiResult<Nothing>()
}

/**
 * Centralise tous les appels à l'API et la gestion des erreurs réseau,
 * pour que les ViewModels n'aient pas à gérer try/catch et codes HTTP eux-mêmes.
 */
class SchoolRepository(
    private val api: ApiService,
    private val sessionManager: SessionManager
) {

    suspend fun login(email: String, password: String): ApiResult<LoginResponse> {
        return try {
            val response = api.login(LoginRequest(email, password))
            if (response.isSuccessful && response.body()?.success == true) {
                val body = response.body()!!
                body.token?.let { sessionManager.saveToken(it) }
                body.parent?.let {
                    sessionManager.saveParentInfo(it.nom, it.prenom, it.email)
                }
                ApiResult.Success(body)
            } else {
                ApiResult.Error("Email ou mot de passe incorrect")
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun register(
        nom: String,
        prenom: String,
        email: String,
        telephone: String?,
        password: String,
        passwordConfirmation: String,
        matricule: String
    ): ApiResult<LoginResponse> {
        return try {
            val response = api.register(
                RegisterRequest(
                    nom = nom,
                    prenom = prenom,
                    email = email,
                    telephone = telephone,
                    password = password,
                    password_confirmation = passwordConfirmation,
                    matricule = matricule
                )
            )
            if (response.isSuccessful && response.body()?.success == true) {
                val body = response.body()!!
                body.token?.let { sessionManager.saveToken(it) }
                body.parent?.let {
                    sessionManager.saveParentInfo(it.nom, it.prenom, it.email)
                }
                ApiResult.Success(body)
            } else {
                ApiResult.Error(extractErrorMessage(response.errorBody()?.string()))
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun ajouterEnfant(matricule: String): ApiResult<Eleve> {
        return try {
            val response = api.ajouterEnfant(AjouterEnfantRequest(matricule))
            if (response.isSuccessful && response.body()?.success == true && response.body()?.eleve != null) {
                ApiResult.Success(response.body()!!.eleve!!)
            } else {
                val msg = extractMessageOrError(response.errorBody()?.string())
                ApiResult.Error(msg)
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    /**
     * Extrait le champ "message" d'un corps JSON d'erreur (ex: {"success":false,"message":"..."}).
     * Retombe sur l'extraction générique de message de validation si absent.
     */
    private fun extractMessageOrError(errorBody: String?): String {
        if (errorBody.isNullOrBlank()) return "Une erreur est survenue"
        return try {
            val messageRegex = "\"message\"\\s*:\\s*\"([^\"]+)\"".toRegex()
            messageRegex.find(errorBody)?.groupValues?.get(1) ?: extractErrorMessage(errorBody)
        } catch (e: Exception) {
            "Une erreur est survenue"
        }
    }

    suspend fun logout(): ApiResult<Unit> {
        return try {
            api.logout()
            sessionManager.clearSession()
            ApiResult.Success(Unit)
        } catch (e: Exception) {
            // Même en cas d'erreur réseau, on déconnecte localement.
            sessionManager.clearSession()
            ApiResult.Success(Unit)
        }
    }

    suspend fun changePassword(current: String, new: String, confirm: String): ApiResult<String> {
        return try {
            val response = api.changePassword(ChangePasswordRequest(current, new, confirm))
            if (response.isSuccessful && response.body()?.success == true) {
                ApiResult.Success(response.body()?.message ?: "Mot de passe modifié")
            } else {
                ApiResult.Error(extractErrorMessage(response.errorBody()?.string()))
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun mesEnfants(): ApiResult<List<Eleve>> {
        return try {
            val response = api.mesEnfants()
            if (response.isSuccessful && response.body()?.success == true) {
                ApiResult.Success(response.body()!!.eleves)
            } else {
                ApiResult.Error("Impossible de récupérer la liste des enfants")
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun dashboard(eleveId: Int, trimestre: Int): ApiResult<DashboardResponse> {
        return try {
            val response = api.dashboard(eleveId, trimestre)
            if (response.isSuccessful && response.body()?.success == true) {
                ApiResult.Success(response.body()!!)
            } else {
                ApiResult.Error("Impossible de charger le tableau de bord")
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun notes(eleveId: Int, trimestre: Int): ApiResult<NotesResponse> {
        return try {
            val response = api.notes(eleveId, trimestre)
            if (response.isSuccessful && response.body()?.success == true) {
                ApiResult.Success(response.body()!!)
            } else {
                ApiResult.Error("Impossible de charger les notes")
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun paiements(eleveId: Int): ApiResult<PaiementsResponse> {
        return try {
            val response = api.paiements(eleveId)
            if (response.isSuccessful && response.body()?.success == true) {
                ApiResult.Success(response.body()!!)
            } else {
                ApiResult.Error("Impossible de charger les paiements")
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun absences(eleveId: Int): ApiResult<AbsencesResponse> {
        return try {
            val response = api.absences(eleveId)
            if (response.isSuccessful && response.body()?.success == true) {
                ApiResult.Success(response.body()!!)
            } else {
                ApiResult.Error("Impossible de charger les absences")
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    suspend fun annonces(): ApiResult<List<Annonce>> {
        return try {
            val response = api.annonces()
            if (response.isSuccessful && response.body()?.success == true) {
                ApiResult.Success(response.body()!!.annonces)
            } else {
                ApiResult.Error("Impossible de charger les annonces")
            }
        } catch (e: Exception) {
            ApiResult.Error("Erreur réseau : ${e.localizedMessage ?: "vérifiez votre connexion"}")
        }
    }

    private fun extractErrorMessage(errorBody: String?): String {
        return errorBody?.let {
            try {
                // Extraction simple du premier message d'erreur de validation Laravel
                val regex = "\"([^\"]+)\"\\s*]".toRegex()
                regex.find(it)?.groupValues?.get(1) ?: "Une erreur est survenue"
            } catch (e: Exception) {
                "Une erreur est survenue"
            }
        } ?: "Une erreur est survenue"
    }
}
