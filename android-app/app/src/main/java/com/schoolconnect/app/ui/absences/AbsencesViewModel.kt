package com.schoolconnect.app.ui.absences

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.AbsencesResponse
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class AbsencesUiState {
    object Loading : AbsencesUiState()
    data class Success(val data: AbsencesResponse) : AbsencesUiState()
    data class Error(val message: String) : AbsencesUiState()
}

class AbsencesViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<AbsencesUiState>()
    val uiState: LiveData<AbsencesUiState> = _uiState

    fun charger(eleveId: Int) {
        _uiState.value = AbsencesUiState.Loading
        viewModelScope.launch {
            val result = repository.absences(eleveId)
            _uiState.value = when (result) {
                is ApiResult.Success -> AbsencesUiState.Success(result.data)
                is ApiResult.Error -> AbsencesUiState.Error(result.message)
            }
        }
    }
}
