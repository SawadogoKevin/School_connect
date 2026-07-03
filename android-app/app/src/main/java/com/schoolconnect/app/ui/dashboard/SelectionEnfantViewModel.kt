package com.schoolconnect.app.ui.dashboard

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.Eleve
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class EnfantsUiState {
    object Loading : EnfantsUiState()
    data class Success(val eleves: List<Eleve>) : EnfantsUiState()
    data class Error(val message: String) : EnfantsUiState()
}

class SelectionEnfantViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<EnfantsUiState>()
    val uiState: LiveData<EnfantsUiState> = _uiState

    fun chargerEnfants() {
        _uiState.value = EnfantsUiState.Loading
        viewModelScope.launch {
            val result = repository.mesEnfants()
            _uiState.value = when (result) {
                is ApiResult.Success -> EnfantsUiState.Success(result.data)
                is ApiResult.Error -> EnfantsUiState.Error(result.message)
            }
        }
    }
}
