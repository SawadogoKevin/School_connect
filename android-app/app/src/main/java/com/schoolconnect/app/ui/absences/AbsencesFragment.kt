package com.schoolconnect.app.ui.absences

import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.fragment.app.Fragment
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.FragmentAbsencesBinding
import com.schoolconnect.app.ui.dashboard.MainActivity
import com.schoolconnect.app.util.ViewModelFactory
import kotlinx.coroutines.launch

class AbsencesFragment : Fragment() {

    private var _binding: FragmentAbsencesBinding? = null
    private val binding get() = _binding!!

    private lateinit var viewModel: AbsencesViewModel
    private lateinit var adapter: AbsenceAdapter
    private var eleveId: Int = -1

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentAbsencesBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)

        val app = requireActivity().application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[AbsencesViewModel::class.java]

        adapter = AbsenceAdapter()
        binding.recyclerAbsences.layoutManager = LinearLayoutManager(requireContext())
        binding.recyclerAbsences.adapter = adapter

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
                is AbsencesUiState.Loading -> {}
                is AbsencesUiState.Success -> {
                    val data = state.data
                    binding.tvTotalAbsences.text = data.total_absences.toString()

                    val justifiees = data.absences.count { it.justifiee }
                    val nonJustifiees = data.absences.count { !it.justifiee }
                    binding.tvAbsencesJustifiees.text = justifiees.toString()
                    binding.tvAbsencesNonJustifiees.text = nonJustifiees.toString()

                    // Nom élève dans le header
                    try { binding.tvNomEleveAbsences.text = "" } catch (_: Exception) {}

                    if (data.absences.isEmpty()) {
                        binding.tvEmpty.visibility = View.VISIBLE
                        binding.recyclerAbsences.visibility = View.GONE
                    } else {
                        binding.tvEmpty.visibility = View.GONE
                        binding.recyclerAbsences.visibility = View.VISIBLE
                        adapter.submitList(data.absences)
                    }
                }
                is AbsencesUiState.Error -> {
                    binding.tvEmpty.text = state.message
                    binding.tvEmpty.visibility = View.VISIBLE
                    binding.recyclerAbsences.visibility = View.GONE
                }
            }
        }
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
