package com.schoolconnect.app.ui.paiements

import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.Toast
import androidx.fragment.app.Fragment
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.FragmentPaiementsBinding
import com.schoolconnect.app.ui.dashboard.MainActivity
import com.schoolconnect.app.util.RecuDownloadHelper
import com.schoolconnect.app.util.ViewModelFactory
import kotlinx.coroutines.launch
import java.text.NumberFormat
import java.util.Locale
import kotlin.math.roundToInt

class PaiementsFragment : Fragment() {

    private var _binding: FragmentPaiementsBinding? = null
    private val binding get() = _binding!!

    private lateinit var viewModel: PaiementsViewModel
    private lateinit var adapter: PaiementAdapter
    private lateinit var app: SchoolConnectApplication
    private var eleveId: Int = -1

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentPaiementsBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)

        app = requireActivity().application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[PaiementsViewModel::class.java]

        adapter = PaiementAdapter { paiement ->
            lifecycleScope.launch {
                val token = app.sessionManager.getToken()
                RecuDownloadHelper.telechargerRecu(requireContext(), eleveId, paiement.id, token)
                Toast.makeText(requireContext(), "Téléchargement du reçu en cours...", Toast.LENGTH_SHORT).show()
            }
        }

        binding.recyclerPaiements.layoutManager = LinearLayoutManager(requireContext())
        binding.recyclerPaiements.adapter = adapter

        binding.btnMenu.setOnClickListener { (requireActivity() as MainActivity).openDrawer() }
        binding.swipeRefresh.setOnRefreshListener { charger() }

        observeViewModel()

        lifecycleScope.launch {
            eleveId = app.sessionManager.getSelectedEleveId() ?: -1
            if (eleveId != -1) charger()
        }
    }

    private fun charger() {
        if (eleveId != -1) viewModel.charger(eleveId)
    }

    private fun observeViewModel() {
        viewModel.uiState.observe(viewLifecycleOwner) { state ->
            binding.swipeRefresh.isRefreshing = false
            when (state) {
                is PaiementsUiState.Loading -> {}
                is PaiementsUiState.Success -> {
                    val format = NumberFormat.getInstance(Locale.FRANCE)
                    val total = state.data.total_paye
                    val reste = state.data.reste_a_payer
                    val totalGeneral = total + reste

                    binding.tvTotalPaye.text = format.format(total)
                    binding.tvResteAPayer.text = format.format(reste)

                    // Pourcentage & cercle
                    val pct = if (totalGeneral > 0) ((total / totalGeneral) * 100).roundToInt() else 0
                    binding.tvPourcentage.text = "$pct%"
                    binding.progressPaiement.progress = pct

                    val n = state.data.paiements.size
                    binding.tvNbVersements.text = "$n versement${if (n > 1) "s" else ""}"

                    adapter.submitList(state.data.paiements)
                }
                is PaiementsUiState.Error -> {
                    Toast.makeText(requireContext(), state.message, Toast.LENGTH_SHORT).show()
                }
            }
        }
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
