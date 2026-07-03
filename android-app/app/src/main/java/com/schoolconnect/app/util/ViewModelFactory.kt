package com.schoolconnect.app.util

import androidx.lifecycle.ViewModel
import androidx.lifecycle.ViewModelProvider
import com.schoolconnect.app.data.repository.SchoolRepository

/**
 * Factory générique permettant de créer n'importe quel ViewModel qui prend
 * un SchoolRepository en paramètre de constructeur, sans avoir besoin
 * d'une librairie d'injection de dépendances comme Hilt/Dagger.
 */
@Suppress("UNCHECKED_CAST")
class ViewModelFactory(private val repository: SchoolRepository) : ViewModelProvider.Factory {

    override fun <T : ViewModel> create(modelClass: Class<T>): T {
        return try {
            modelClass.getConstructor(SchoolRepository::class.java).newInstance(repository)
        } catch (e: Exception) {
            throw IllegalArgumentException("Impossible de créer le ViewModel : ${modelClass.name}", e)
        }
    }
}
