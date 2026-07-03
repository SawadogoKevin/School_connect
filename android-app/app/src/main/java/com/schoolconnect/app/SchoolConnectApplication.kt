package com.schoolconnect.app

import android.app.Application
import com.schoolconnect.app.data.api.ApiService
import com.schoolconnect.app.data.api.RetrofitClient
import com.schoolconnect.app.data.local.SessionManager

/**
 * Classe Application personnalisée : initialise les singletons globaux
 * (SessionManager et ApiService) et les expose à toute l'application
 * sans avoir besoin d'un framework d'injection de dépendances complet.
 */
class SchoolConnectApplication : Application() {

    lateinit var sessionManager: SessionManager
    lateinit var apiService: ApiService

    override fun onCreate() {
        super.onCreate()
        sessionManager = SessionManager(this)
        apiService = RetrofitClient.getApiService(sessionManager)
    }
}
