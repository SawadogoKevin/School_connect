package com.schoolconnect.app.data.local

import android.content.Context
import androidx.datastore.preferences.core.edit
import androidx.datastore.preferences.core.stringPreferencesKey
import androidx.datastore.preferences.preferencesDataStore
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.flow.map

private val Context.dataStore by preferencesDataStore(name = "school_connect_prefs")

/**
 * Gère la persistance locale du token d'authentification et des infos du parent connecté.
 * Permet de rester connecté entre deux ouvertures de l'application.
 */
class SessionManager(private val context: Context) {

    companion object {
        val TOKEN_KEY = stringPreferencesKey("auth_token")
        val PARENT_NOM_KEY = stringPreferencesKey("parent_nom")
        val PARENT_PRENOM_KEY = stringPreferencesKey("parent_prenom")
        val PARENT_EMAIL_KEY = stringPreferencesKey("parent_email")
        val SELECTED_ELEVE_ID_KEY = stringPreferencesKey("selected_eleve_id")
    }

    suspend fun saveToken(token: String) {
        context.dataStore.edit { prefs -> prefs[TOKEN_KEY] = token }
    }

    suspend fun getToken(): String? {
        return context.dataStore.data.map { it[TOKEN_KEY] }.first()
    }

    fun getTokenFlow(): Flow<String?> {
        return context.dataStore.data.map { it[TOKEN_KEY] }
    }

    suspend fun saveParentInfo(nom: String, prenom: String, email: String) {
        context.dataStore.edit { prefs ->
            prefs[PARENT_NOM_KEY] = nom
            prefs[PARENT_PRENOM_KEY] = prenom
            prefs[PARENT_EMAIL_KEY] = email
        }
    }

    suspend fun getParentNomComplet(): String {
        val prefs = context.dataStore.data.first()
        val nom = prefs[PARENT_NOM_KEY] ?: ""
        val prenom = prefs[PARENT_PRENOM_KEY] ?: ""
        return "$prenom $nom".trim()
    }

    suspend fun saveSelectedEleveId(eleveId: Int) {
        context.dataStore.edit { prefs -> prefs[SELECTED_ELEVE_ID_KEY] = eleveId.toString() }
    }

    suspend fun getSelectedEleveId(): Int? {
        val value = context.dataStore.data.map { it[SELECTED_ELEVE_ID_KEY] }.first()
        return value?.toIntOrNull()
    }

    /** Efface toutes les données de session (déconnexion). */
    suspend fun clearSession() {
        context.dataStore.edit { prefs -> prefs.clear() }
    }
}
