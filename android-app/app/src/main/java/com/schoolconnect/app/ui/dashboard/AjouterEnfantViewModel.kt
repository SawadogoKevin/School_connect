package com.schoolconnect.app.ui.dashboard

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.Eleve
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class AjouterEnfantUiState {
    object Idle : AjouterEnfantUiState()
    object Loading : AjouterEnfantUiState()
    data class Success(val eleve: Eleve) : AjouterEnfantUiState()
    data class Error(val message: String) : AjouterEnfantUiState()
}

class AjouterEnfantViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<AjouterEnfantUiState>(AjouterEnfantUiState.Idle)
    val uiState: LiveData<AjouterEnfantUiState> = _uiState

    fun ajouter(matricule: String) {
        if (matricule.isBlank()) {
            _uiState.value = AjouterEnfantUiState.Error("Veuillez saisir un matricule")
            return
        }

        _uiState.value = AjouterEnfantUiState.Loading

        viewModelScope.launch {
            val result = repository.ajouterEnfant(matricule.trim())
            _uiState.value = when (result) {
                is ApiResult.Success -> AjouterEnfantUiState.Success(result.data)
                is ApiResult.Error -> AjouterEnfantUiState.Error(result.message)
            }
        }
    }
}
