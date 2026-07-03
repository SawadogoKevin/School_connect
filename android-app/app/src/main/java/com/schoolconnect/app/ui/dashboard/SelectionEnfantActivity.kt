package com.schoolconnect.app.ui.dashboard

import android.content.Intent
import android.os.Bundle
import android.view.View
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.ActivitySelectionEnfantBinding
import com.schoolconnect.app.util.ViewModelFactory
import kotlinx.coroutines.launch

/**
 * Écran affiché juste après la connexion : liste les enfants liés au
 * compte parent, avec la possibilité d'en ajouter un nouveau via matricule.
 */
class SelectionEnfantActivity : AppCompatActivity() {

    private lateinit var binding: ActivitySelectionEnfantBinding
    private lateinit var viewModel: SelectionEnfantViewModel
    private lateinit var adapter: EnfantAdapter
    private lateinit var app: SchoolConnectApplication

    private val ajouterEnfantLauncher = registerForActivityResult(
        ActivityResultContracts.StartActivityForResult()
    ) { result ->
        if (result.resultCode == RESULT_OK) {
            viewModel.chargerEnfants()
        }
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivitySelectionEnfantBinding.inflate(layoutInflater)
        setContentView(binding.root)

        app = application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[SelectionEnfantViewModel::class.java]

        adapter = EnfantAdapter { eleve ->
            lifecycleScope.launch {
                app.sessionManager.saveSelectedEleveId(eleve.id)
                goToMain()
            }
        }

        binding.recyclerEnfants.layoutManager = LinearLayoutManager(this)
        binding.recyclerEnfants.adapter = adapter
        binding.swipeRefresh.setOnRefreshListener { viewModel.chargerEnfants() }

        binding.fabAjouterEnfant.setOnClickListener {
            ajouterEnfantLauncher.launch(Intent(this, AjouterEnfantActivity::class.java))
        }

        observeViewModel()
        viewModel.chargerEnfants()
    }

    private fun observeViewModel() {
        viewModel.uiState.observe(this) { state ->
            binding.swipeRefresh.isRefreshing = false

            when (state) {
                is EnfantsUiState.Loading -> {
                    binding.progressBar.visibility = View.VISIBLE
                    binding.tvEmpty.visibility = View.GONE
                }
                is EnfantsUiState.Success -> {
                    binding.progressBar.visibility = View.GONE

                    if (state.eleves.isEmpty()) {
                        binding.tvEmpty.visibility = View.VISIBLE
                    } else {
                        binding.tvEmpty.visibility = View.GONE
                        adapter.submitList(state.eleves)
                    }
                }
                is EnfantsUiState.Error -> {
                    binding.progressBar.visibility = View.GONE
                    binding.tvEmpty.text = state.message
                    binding.tvEmpty.visibility = View.VISIBLE
                }
            }
        }
    }

    private fun goToMain() {
        startActivity(Intent(this, MainActivity::class.java))
        finish()
    }
}
