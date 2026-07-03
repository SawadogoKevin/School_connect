package com.schoolconnect.app.data.api

import com.schoolconnect.app.data.model.*
import retrofit2.Response
import retrofit2.http.*

/**
 * Interface Retrofit décrivant tous les appels possibles à l'API Laravel.
 * Base URL définie dans BuildConfig.BASE_URL (voir app/build.gradle.kts).
 */
interface ApiService {

    // ── AUTHENTIFICATION ──

    @POST("login")
    suspend fun login(@Body request: LoginRequest): Response<LoginResponse>

    @POST("register")
    suspend fun register(@Body request: RegisterRequest): Response<LoginResponse>

    @POST("logout")
    suspend fun logout(): Response<SimpleResponse>

    @POST("change-password")
    suspend fun changePassword(@Body request: ChangePasswordRequest): Response<SimpleResponse>

    @GET("me")
    suspend fun me(): Response<LoginResponse>

    // ── ÉLÈVES ──

    @GET("mes-enfants")
    suspend fun mesEnfants(): Response<MesEnfantsResponse>

    @POST("mes-enfants/ajouter")
    suspend fun ajouterEnfant(@Body request: AjouterEnfantRequest): Response<AjouterEnfantResponse>

    @GET("eleves/{eleve}/dashboard")
    suspend fun dashboard(
        @Path("eleve") eleveId: Int,
        @Query("trimestre") trimestre: Int = 1
    ): Response<DashboardResponse>

    // ── NOTES ──

    @GET("eleves/{eleve}/notes")
    suspend fun notes(
        @Path("eleve") eleveId: Int,
        @Query("trimestre") trimestre: Int = 1
    ): Response<NotesResponse>

    @GET("eleves/{eleve}/notes/moyennes")
    suspend fun moyennesAnnuelles(@Path("eleve") eleveId: Int): Response<MoyennesAnnuellesResponse>

    // ── PAIEMENTS ──

    @GET("eleves/{eleve}/paiements")
    suspend fun paiements(@Path("eleve") eleveId: Int): Response<PaiementsResponse>

    // Le reçu PDF est téléchargé via une URL directe (voir RecuDownloadHelper),
    // car Retrofit + Gson n'est pas adapté au téléchargement de fichiers binaires.

    // ── ABSENCES ──

    @GET("eleves/{eleve}/absences")
    suspend fun absences(@Path("eleve") eleveId: Int): Response<AbsencesResponse>

    // ── ANNONCES ──

    @GET("annonces")
    suspend fun annonces(): Response<AnnoncesResponse>
}
