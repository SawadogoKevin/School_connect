package com.schoolconnect.app.ui.register

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.schoolconnect.app.data.model.LoginResponse
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import kotlinx.coroutines.launch

sealed class RegisterUiState {
    object Idle : RegisterUiState()
    object Loading : RegisterUiState()
    data class Success(val response: LoginResponse) : RegisterUiState()
    data class Error(val message: String) : RegisterUiState()
}

class RegisterViewModel(private val repository: SchoolRepository) : ViewModel() {

    private val _uiState = MutableLiveData<RegisterUiState>(RegisterUiState.Idle)
    val uiState: LiveData<RegisterUiState> = _uiState

    fun register(
        nom: String,
        prenom: String,
        email: String,
        telephone: String?,
        password: String,
        passwordConfirm: String,
        matricule: String
    ) {
        if (nom.isBlank() || prenom.isBlank() || email.isBlank() || password.isBlank() || matricule.isBlank()) {
            _uiState.value = RegisterUiState.Error("Veuillez remplir tous les champs obligatoires")
            return
        }

        if (password.length < 6) {
            _uiState.value = RegisterUiState.Error("Le mot de passe doit contenir au moins 6 caractères")
            return
        }

        if (password != passwordConfirm) {
            _uiState.value = RegisterUiState.Error("Les mots de passe ne correspondent pas")
            return
        }

        _uiState.value = RegisterUiState.Loading

        viewModelScope.launch {
            val result = repository.register(
                nom = nom,
                prenom = prenom,
                email = email,
                telephone = telephone?.ifBlank { null },
                password = password,
                passwordConfirmation = passwordConfirm,
                matricule = matricule
            )
            _uiState.value = when (result) {
                is ApiResult.Success -> RegisterUiState.Success(result.data)
                is ApiResult.Error -> RegisterUiState.Error(result.message)
            }
        }
    }
}
