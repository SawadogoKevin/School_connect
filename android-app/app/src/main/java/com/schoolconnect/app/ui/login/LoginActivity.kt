package com.schoolconnect.app.ui.login

import android.content.Intent
import android.os.Bundle
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.lifecycleScope
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.ActivityLoginBinding
import com.schoolconnect.app.ui.dashboard.SelectionEnfantActivity
import com.schoolconnect.app.ui.register.RegisterActivity
import com.schoolconnect.app.util.ViewModelFactory
import kotlinx.coroutines.launch

class LoginActivity : AppCompatActivity() {

    private lateinit var binding: ActivityLoginBinding
    private lateinit var viewModel: LoginViewModel

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityLoginBinding.inflate(layoutInflater)
        setContentView(binding.root)

        val app = application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[LoginViewModel::class.java]

        // Si un token existe déjà localement, on passe directement au tableau de bord.
        lifecycleScope.launch {
            val token = app.sessionManager.getToken()
            if (!token.isNullOrEmpty()) {
                goToDashboard()
            }
        }

        binding.btnLogin.setOnClickListener {
            val email = binding.etEmail.text.toString().trim()
            val password = binding.etPassword.text.toString().trim()
            viewModel.login(email, password)
        }

        binding.tvGoToRegister.setOnClickListener {
            startActivity(Intent(this, RegisterActivity::class.java))
        }

        observeViewModel()
    }

    private fun observeViewModel() {
        viewModel.uiState.observe(this) { state ->
            when (state) {
                is LoginUiState.Idle -> {
                    binding.progressBar.visibility = android.view.View.GONE
                    binding.tvError.visibility = android.view.View.GONE
                }
                is LoginUiState.Loading -> {
                    binding.progressBar.visibility = android.view.View.VISIBLE
                    binding.tvError.visibility = android.view.View.GONE
                    binding.btnLogin.isEnabled = false
                }
                is LoginUiState.Success -> {
                    binding.progressBar.visibility = android.view.View.GONE
                    binding.btnLogin.isEnabled = true
                    goToDashboard()
                }
                is LoginUiState.Error -> {
                    binding.progressBar.visibility = android.view.View.GONE
                    binding.btnLogin.isEnabled = true
                    binding.tvError.text = state.message
                    binding.tvError.visibility = android.view.View.VISIBLE
                }
            }
        }
    }

    private fun goToDashboard() {
        startActivity(Intent(this, SelectionEnfantActivity::class.java))
        finish()
    }
}
