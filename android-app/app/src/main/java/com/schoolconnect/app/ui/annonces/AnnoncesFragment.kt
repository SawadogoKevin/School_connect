package com.schoolconnect.app.ui.annonces

import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.fragment.app.Fragment
import androidx.lifecycle.ViewModelProvider
import androidx.recyclerview.widget.LinearLayoutManager
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.FragmentAnnoncesBinding
import com.schoolconnect.app.ui.dashboard.MainActivity
import com.schoolconnect.app.util.ViewModelFactory

class AnnoncesFragment : Fragment() {

    private var _binding: FragmentAnnoncesBinding? = null
    private val binding get() = _binding!!

    private lateinit var viewModel: AnnoncesViewModel
    private lateinit var adapter: AnnonceAdapter

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentAnnoncesBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)

        val app = requireActivity().application as SchoolConnectApplication
        val repository = SchoolRepository(app.apiService, app.sessionManager)
        viewModel = ViewModelProvider(this, ViewModelFactory(repository))[AnnoncesViewModel::class.java]

        adapter = AnnonceAdapter()
        binding.recyclerAnnonces.layoutManager = LinearLayoutManager(requireContext())
        binding.recyclerAnnonces.adapter = adapter

        binding.btnMenu.setOnClickListener { (requireActivity() as MainActivity).openDrawer() }
        binding.swipeRefresh.setOnRefreshListener { viewModel.charger() }

        observeViewModel()
        viewModel.charger()
    }

    private fun observeViewModel() {
        viewModel.uiState.observe(viewLifecycleOwner) { state ->
            binding.swipeRefresh.isRefreshing = false
            when (state) {
                is AnnoncesUiState.Loading -> {}
                is AnnoncesUiState.Success -> {
                    if (state.annonces.isEmpty()) {
                        binding.tvEmpty.visibility = View.VISIBLE
                        binding.recyclerAnnonces.visibility = View.GONE
                    } else {
                        binding.tvEmpty.visibility = View.GONE
                        binding.recyclerAnnonces.visibility = View.VISIBLE
                        adapter.submitList(state.annonces)
                    }
                }
                is AnnoncesUiState.Error -> {
                    binding.tvEmpty.text = state.message
                    binding.tvEmpty.visibility = View.VISIBLE
                    binding.recyclerAnnonces.visibility = View.GONE
                }
            }
        }
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
