package com.schoolconnect.app.ui.dashboard

import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.fragment.app.Fragment
import androidx.lifecycle.ViewModelProvider
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import com.bumptech.glide.Glide
import com.schoolconnect.app.R
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.FragmentDashboardBinding
import com.schoolconnect.app.util.ViewModelFactory
import kotlinx.coroutines.launch

class DashboardFragment : Fragment() {

    private var _binding: FragmentDashboardBinding? = null
    private val binding get() = _binding!!

    private lateinit var viewModel: DashboardViewModel
    private lateinit var notesAdapter: NoteRecenteAdapter
    private lateinit var app: SchoolConnectApplication

    private var eleveId: Int = -1
    private var trimestreActuel: Int = 3

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentDashboardBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)

        app = requireActivity().application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[DashboardViewModel::class.java]

        notesAdapter = NoteRecenteAdapter()
        binding.recyclerNotes.layoutManager = LinearLayoutManager(requireContext())
        binding.recyclerNotes.adapter = notesAdapter

        binding.toggleTrimestre.check(R.id.btnT3)
        updateToggleTrimestreColors(R.id.btnT3)
        binding.toggleTrimestre.addOnButtonCheckedListener { _, checkedId, isChecked ->
            if (!isChecked) return@addOnButtonCheckedListener
            trimestreActuel = when (checkedId) { R.id.btnT2 -> 2; R.id.btnT3 -> 3; else -> 1 }
            updateToggleTrimestreColors(checkedId)
            chargerDonnees()
        }

        binding.btnMenu.setOnClickListener { (requireActivity() as MainActivity).openDrawer() }
        binding.swipeRefresh.setOnRefreshListener { chargerDonnees() }

        binding.cardEnfantSelectionne.setOnClickListener {
            val intent = android.content.Intent(requireContext(), SelectionEnfantActivity::class.java)
            intent.flags = android.content.Intent.FLAG_ACTIVITY_NEW_TASK or android.content.Intent.FLAG_ACTIVITY_CLEAR_TASK
            startActivity(intent)
        }

        observeViewModel()

        // Charger "Bienvenue [prénom nom]" depuis la session
        lifecycleScope.launch {
            val nomComplet = app.sessionManager.getParentNomComplet()
            binding.tvNomParent.text = if (nomComplet.isNotBlank()) "Bienvenue $nomComplet" else "Bienvenue"
            eleveId = app.sessionManager.getSelectedEleveId() ?: -1
            if (eleveId != -1) chargerDonnees()
        }
    }

    private fun chargerDonnees() {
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
                is DashboardUiState.Loading -> {}
                is DashboardUiState.Success -> {
                    val data = state.data
                    binding.tvNomEleve.text = "${data.eleve.prenom} ${data.eleve.nom}"
                    binding.tvClasseEleve.text = data.eleve.classe ?: "—"

                    binding.tvMoyenne.text = data.moyenne_generale?.let { "%.1f".format(it) } ?: "--"
                    if (data.rang != null && data.total_eleves != null) {
                        binding.tvRang.text = "${data.rang}e"
                        binding.tvTotalEleves.text = "sur ${data.total_eleves} élèves"
                    } else {
                        binding.tvRang.text = "--"
                        binding.tvTotalEleves.text = "élèves"
                    }

                    if (!data.eleve.photo.isNullOrEmpty()) {
                        Glide.with(this).load(data.eleve.photo).centerCrop().into(binding.imgPhoto)
                    }

                    if (data.dernieres_notes.isEmpty()) {
                        binding.tvEmptyNotes.visibility = View.VISIBLE
                        binding.recyclerNotes.visibility = View.GONE
                    } else {
                        binding.tvEmptyNotes.visibility = View.GONE
                        binding.recyclerNotes.visibility = View.VISIBLE
                        notesAdapter.submitList(data.dernieres_notes)
                    }
                }
                is DashboardUiState.Error -> {
                    binding.tvEmptyNotes.text = state.message
                    binding.tvEmptyNotes.visibility = View.VISIBLE
                    binding.recyclerNotes.visibility = View.GONE
                }
            }
        }
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
