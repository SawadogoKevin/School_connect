package com.schoolconnect.app.ui.dashboard

import android.os.Bundle
import android.view.View
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.ViewModelProvider
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.ActivityAjouterEnfantBinding
import com.schoolconnect.app.util.ViewModelFactory

/**
 * Permet à un parent déjà connecté de lier un enfant supplémentaire
 * à son compte via le matricule de l'élève.
 */
class AjouterEnfantActivity : AppCompatActivity() {

    private lateinit var binding: ActivityAjouterEnfantBinding
    private lateinit var viewModel: AjouterEnfantViewModel

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityAjouterEnfantBinding.inflate(layoutInflater)
        setContentView(binding.root)

        val app = application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[AjouterEnfantViewModel::class.java]

        binding.btnAjouter.setOnClickListener {
            viewModel.ajouter(binding.etMatricule.text.toString())
        }

        binding.ivBack.setOnClickListener { finish() }

        observeViewModel()
    }

    private fun observeViewModel() {
        viewModel.uiState.observe(this) { state ->
            when (state) {
                is AjouterEnfantUiState.Idle -> {
                    binding.progressBar.visibility = View.GONE
                    binding.tvError.visibility = View.GONE
                }
                is AjouterEnfantUiState.Loading -> {
                    binding.progressBar.visibility = View.VISIBLE
                    binding.tvError.visibility = View.GONE
                    binding.btnAjouter.isEnabled = false
                }
                is AjouterEnfantUiState.Success -> {
                    binding.progressBar.visibility = View.GONE
                    binding.btnAjouter.isEnabled = true
                    Toast.makeText(
                        this,
                        "${state.eleve.prenom} ${state.eleve.nom} a été ajouté(e) avec succès",
                        Toast.LENGTH_LONG
                    ).show()
                    setResult(RESULT_OK)
                    finish()
                }
                is AjouterEnfantUiState.Error -> {
                    binding.progressBar.visibility = View.GONE
                    binding.btnAjouter.isEnabled = true
                    binding.tvError.text = state.message
                    binding.tvError.visibility = View.VISIBLE
                }
            }
        }
    }
}
