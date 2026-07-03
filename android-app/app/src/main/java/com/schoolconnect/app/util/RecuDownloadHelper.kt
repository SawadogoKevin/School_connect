package com.schoolconnect.app.util

import android.app.DownloadManager
import android.content.Context
import android.net.Uri
import android.os.Environment
import com.schoolconnect.app.BuildConfig

/**
 * Gère le téléchargement du reçu de paiement (fichier PDF) via le
 * DownloadManager natif d'Android. On ne passe pas par Retrofit pour
 * cela, car Retrofit + Gson est conçu pour du JSON, pas pour des fichiers
 * binaires : on utilise ici l'URL directe + le token en en-tête.
 */
object RecuDownloadHelper {

    fun telechargerRecu(context: Context, eleveId: Int, paiementId: Int, token: String?) {
        val url = "${BuildConfig.BASE_URL}eleves/$eleveId/paiements/$paiementId/recu"

        val request = DownloadManager.Request(Uri.parse(url)).apply {
            if (!token.isNullOrEmpty()) {
                addRequestHeader("Authorization", "Bearer $token")
            }
            setTitle("Reçu de paiement")
            setDescription("Téléchargement du reçu...")
            setNotificationVisibility(DownloadManager.Request.VISIBILITY_VISIBLE_NOTIFY_COMPLETED)
            setDestinationInExternalPublicDir(
                Environment.DIRECTORY_DOWNLOADS,
                "recu_paiement_$paiementId.pdf"
            )
            setAllowedOverMetered(true)
            setAllowedOverRoaming(true)
        }

        val downloadManager = context.getSystemService(Context.DOWNLOAD_SERVICE) as DownloadManager
        downloadManager.enqueue(request)
    }
}
