package com.schoolconnect.app.ui.register

import android.content.Intent
import android.os.Bundle
import android.view.View
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.ViewModelProvider
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.ActivityRegisterBinding
import com.schoolconnect.app.ui.dashboard.SelectionEnfantActivity
import com.schoolconnect.app.util.ViewModelFactory

class RegisterActivity : AppCompatActivity() {

    private lateinit var binding: ActivityRegisterBinding
    private lateinit var viewModel: RegisterViewModel

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityRegisterBinding.inflate(layoutInflater)
        setContentView(binding.root)

        val app = application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[RegisterViewModel::class.java]

        binding.btnRegister.setOnClickListener {
            viewModel.register(
                nom = binding.etNom.text.toString().trim(),
                prenom = binding.etPrenom.text.toString().trim(),
                email = binding.etEmail.text.toString().trim(),
                telephone = binding.etTelephone.text.toString().trim(),
                password = binding.etPassword.text.toString(),
                passwordConfirm = binding.etPasswordConfirm.text.toString(),
                matricule = binding.etMatricule.text.toString().trim()
            )
        }

        binding.tvGoToLogin.setOnClickListener {
            finish()
        }

        observeViewModel()
    }

    private fun observeViewModel() {
        viewModel.uiState.observe(this) { state ->
            when (state) {
                is RegisterUiState.Idle -> {
                    binding.progressBar.visibility = View.GONE
                    binding.tvError.visibility = View.GONE
                }
                is RegisterUiState.Loading -> {
                    binding.progressBar.visibility = View.VISIBLE
                    binding.tvError.visibility = View.GONE
                    binding.btnRegister.isEnabled = false
                }
                is RegisterUiState.Success -> {
                    binding.progressBar.visibility = View.GONE
                    binding.btnRegister.isEnabled = true
                    goToDashboard()
                }
                is RegisterUiState.Error -> {
                    binding.progressBar.visibility = View.GONE
                    binding.btnRegister.isEnabled = true
                    binding.tvError.text = state.message
                    binding.tvError.visibility = View.VISIBLE
                }
            }
        }
    }

    private fun goToDashboard() {
        val intent = Intent(this, SelectionEnfantActivity::class.java)
        intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
        startActivity(intent)
        finish()
    }
}
