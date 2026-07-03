package com.schoolconnect.app.ui.paiements

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.PaiementsResponse
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class PaiementsUiState {
    object Loading : PaiementsUiState()
    data class Success(val data: PaiementsResponse) : PaiementsUiState()
    data class Error(val message: String) : PaiementsUiState()
}

class PaiementsViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<PaiementsUiState>()
    val uiState: LiveData<PaiementsUiState> = _uiState

    fun charger(eleveId: Int) {
        _uiState.value = PaiementsUiState.Loading
        viewModelScope.launch {
            val result = repository.paiements(eleveId)
            _uiState.value = when (result) {
                is ApiResult.Success -> PaiementsUiState.Success(result.data)
                is ApiResult.Error -> PaiementsUiState.Error(result.message)
            }
        }
    }
}
