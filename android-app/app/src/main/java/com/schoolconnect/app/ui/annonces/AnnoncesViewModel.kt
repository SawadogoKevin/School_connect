package com.schoolconnect.app.ui.annonces

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.Annonce
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class AnnoncesUiState {
    object Loading : AnnoncesUiState()
    data class Success(val annonces: List<Annonce>) : AnnoncesUiState()
    data class Error(val message: String) : AnnoncesUiState()
}

class AnnoncesViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<AnnoncesUiState>()
    val uiState: LiveData<AnnoncesUiState> = _uiState

    fun charger() {
        _uiState.value = AnnoncesUiState.Loading
        viewModelScope.launch {
            val result = repository.annonces()
            _uiState.value = when (result) {
                is ApiResult.Success -> AnnoncesUiState.Success(result.data)
                is ApiResult.Error -> AnnoncesUiState.Error(result.message)
            }
        }
    }
}
