package com.schoolconnect.app.ui.notes

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.NotesResponse
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class NotesUiState {
    object Loading : NotesUiState()
    data class Success(val data: NotesResponse) : NotesUiState()
    data class Error(val message: String) : NotesUiState()
}

class NotesViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<NotesUiState>()
    val uiState: LiveData<NotesUiState> = _uiState

    fun charger(eleveId: Int, trimestre: Int) {
        _uiState.value = NotesUiState.Loading
        viewModelScope.launch {
            val result = repository.notes(eleveId, trimestre)
            _uiState.value = when (result) {
                is ApiResult.Success -> NotesUiState.Success(result.data)
                is ApiResult.Error -> NotesUiState.Error(result.message)
            }
        }
    }
}
