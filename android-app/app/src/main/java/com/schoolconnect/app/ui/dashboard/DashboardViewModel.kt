package com.schoolconnect.app.ui.dashboard

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.DashboardResponse
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class DashboardUiState {
    object Loading : DashboardUiState()
    data class Success(val data: DashboardResponse) : DashboardUiState()
    data class Error(val message: String) : DashboardUiState()
}

class DashboardViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<DashboardUiState>()
    val uiState: LiveData<DashboardUiState> = _uiState

    fun charger(eleveId: Int, trimestre: Int) {
        _uiState.value = DashboardUiState.Loading
        viewModelScope.launch {
            val result = repository.dashboard(eleveId, trimestre)
            _uiState.value = when (result) {
                is ApiResult.Success -> DashboardUiState.Success(result.data)
                is ApiResult.Error -> DashboardUiState.Error(result.message)
            }
        }
    }
}
