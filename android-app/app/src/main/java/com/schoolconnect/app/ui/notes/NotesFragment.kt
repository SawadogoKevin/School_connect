package com.schoolconnect.app.ui.notes

import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.fragment.app.Fragment
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import com.schoolconnect.app.R
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.FragmentNotesBinding
import com.schoolconnect.app.ui.dashboard.MainActivity
import com.schoolconnect.app.util.ViewModelFactory
import kotlinx.coroutines.launch

class NotesFragment : Fragment() {

    private var _binding: FragmentNotesBinding? = null
    private val binding get() = _binding!!

    private lateinit var viewModel: NotesViewModel
    private lateinit var adapter: MatiereNoteAdapter
    private var eleveId: Int = -1
    private var trimestreActuel: Int = 3

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentNotesBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)

        val app = requireActivity().application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[NotesViewModel::class.java]

        adapter = MatiereNoteAdapter()
        binding.recyclerMatieres.layoutManager = LinearLayoutManager(requireContext())
        binding.recyclerMatieres.adapter = adapter

        binding.toggleTrimestre.check(R.id.btnT3)
        updateToggleTrimestreColors(R.id.btnT3)
        binding.toggleTrimestre.addOnButtonCheckedListener { _, checkedId, isChecked ->
            if (!isChecked) return@addOnButtonCheckedListener
            trimestreActuel = when (checkedId) {
                R.id.btnT2 -> 2
                R.id.btnT3 -> 3
                else -> 1
            }
            binding.tvLabelMoyenne.text = "Moyenne générale · Trimestre $trimestreActuel"
            updateToggleTrimestreColors(checkedId)
            charger()
        }

        binding.btnMenu.setOnClickListener { (requireActivity() as MainActivity).openDrawer() }
        binding.swipeRefresh.setOnRefreshListener { charger() }

        observeViewModel()

        lifecycleScope.launch {
            eleveId = app.sessionManager.getSelectedEleveId() ?: -1
            if (eleveId != -1) charger()
        }
    }

    private fun charger() {
        if (eleveId != -1) viewModel.charger(eleveId, trimestreActuel)
    }

    private fun updateToggleTrimestreColors(selectedId: Int) {
        val ctx = requireContext()
        val activeColor = androidx.core.content.ContextCompat.getColor(ctx, R.color.brand_primary)
        val inactiveColor = androidx.core.content.ContextCompat.getColor(ctx, R.color.bg_secondary)
        val activeText = androidx.core.content.ContextCompat.getColor(ctx, R.color.white)
        val inactiveText = androidx.core.content.ContextCompat.getColor(ctx, R.color.text_on_dark_secondary)

        listOf(binding.btnT1, binding.btnT2, binding.btnT3).forEach { btn ->
            if (btn.id == selectedId) {
                btn.backgroundTintList = android.content.res.ColorStateList.valueOf(activeColor)
                btn.setTextColor(activeText)
            } else {
                btn.backgroundTintList = android.content.res.ColorStateList.valueOf(inactiveColor)
                btn.setTextColor(inactiveText)
            }
        }
    }

    private fun observeViewModel() {
        viewModel.uiState.observe(viewLifecycleOwner) { state ->
            binding.swipeRefresh.isRefreshing = false
            when (state) {
                is NotesUiState.Loading -> {}
                is NotesUiState.Success -> {
                    adapter.submitList(state.data.matieres)
                    val moy = state.data.moyenne_trimestre
                    binding.tvMoyenneTrimestre.text = moy?.let { "%.1f".format(it) } ?: "--"
                    binding.tvLabelMoyenne.text = "Moyenne générale · Trimestre $trimestreActuel"
                    // Nom élève
                    try {
                        binding.tvNomEleveNotes.text = state.data.matieres.firstOrNull()?.let { "" } ?: ""
                    } catch (_: Exception) {}
                }
                is NotesUiState.Error -> {
                    binding.tvMoyenneTrimestre.text = "--"
                }
            }
        }
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
