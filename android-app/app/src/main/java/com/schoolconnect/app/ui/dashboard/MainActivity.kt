package com.schoolconnect.app.ui.dashboard

import android.content.Intent
import android.os.Bundle
import android.view.View
import androidx.appcompat.app.AppCompatActivity
import androidx.drawerlayout.widget.DrawerLayout
import androidx.fragment.app.Fragment
import androidx.lifecycle.lifecycleScope
import com.bumptech.glide.Glide
import com.schoolconnect.app.R
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.ActivityMainBinding
import com.schoolconnect.app.ui.absences.AbsencesFragment
import com.schoolconnect.app.ui.annonces.AnnoncesFragment
import com.schoolconnect.app.ui.login.LoginActivity
import com.schoolconnect.app.ui.notes.NotesFragment
import com.schoolconnect.app.ui.paiements.PaiementsFragment
import kotlinx.coroutines.launch

class MainActivity : AppCompatActivity() {

    private lateinit var binding: ActivityMainBinding
    private lateinit var app: SchoolConnectApplication
    private lateinit var repository: SchoolRepository

    private var currentNavId: Int = R.id.navDashboard

    companion object {
        private const val KEY_CURRENT_NAV_ID = "current_nav_id"
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityMainBinding.inflate(layoutInflater)
        setContentView(binding.root)

        app = application as SchoolConnectApplication
        repository = SchoolRepository(app.apiService, app.sessionManager)

        currentNavId = savedInstanceState?.getInt(KEY_CURRENT_NAV_ID) ?: R.id.navDashboard

        if (savedInstanceState == null) {
            replaceFragment(DashboardFragment())
        }

        // Charge infos élève dans le drawer
        loadDrawerInfo()

        // Clicks de navigation
        binding.navDashboard.setOnClickListener { navigate(DashboardFragment(), binding.navDashboard) }
        binding.navNotes.setOnClickListener     { navigate(NotesFragment(),     binding.navNotes) }
        binding.navPaiements.setOnClickListener { navigate(PaiementsFragment(), binding.navPaiements) }
        binding.navAbsences.setOnClickListener  { navigate(AbsencesFragment(),  binding.navAbsences) }
        binding.navAnnonces.setOnClickListener  { navigate(AnnoncesFragment(),  binding.navAnnonces) }

        binding.btnCloseDrawer.setOnClickListener { binding.drawerLayout.closeDrawers() }

        binding.navLogout.setOnClickListener {
            lifecycleScope.launch {
                repository.logout()
                val intent = Intent(this@MainActivity, LoginActivity::class.java)
                intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
                startActivity(intent)
            }
        }

        // Resynchronise le surlignage du menu avec l'écran réellement affiché
        // (important après une recréation de l'Activity, ex: rotation d'écran)
        updateDrawerSelection(viewForNavId(currentNavId))
    }

    override fun onSaveInstanceState(outState: Bundle) {
        super.onSaveInstanceState(outState)
        outState.putInt(KEY_CURRENT_NAV_ID, currentNavId)
    }

    fun openDrawer() {
        binding.drawerLayout.openDrawer(binding.navDrawer)
    }

    private fun navigate(fragment: Fragment, clickedItem: View) {
        binding.drawerLayout.closeDrawers()
        replaceFragment(fragment)
        currentNavId = clickedItem.id
        updateDrawerSelection(clickedItem)
    }

    private fun viewForNavId(navId: Int): View = when (navId) {
        R.id.navNotes -> binding.navNotes
        R.id.navPaiements -> binding.navPaiements
        R.id.navAbsences -> binding.navAbsences
        R.id.navAnnonces -> binding.navAnnonces
        else -> binding.navDashboard
    }

    private fun updateDrawerSelection(selected: View) {
        val items = listOf(
            Triple(binding.navDashboard, binding.icDashboard, binding.tvDashboard),
            Triple(binding.navNotes, binding.icNotes, binding.tvNotes),
            Triple(binding.navPaiements, binding.icPaiements, binding.tvPaiements),
            Triple(binding.navAbsences, binding.icAbsences, binding.tvAbsences),
            Triple(binding.navAnnonces, binding.icAnnonces, binding.tvAnnonces)
        )
        val activeColor = androidx.core.content.ContextCompat.getColor(this, R.color.white)
        val inactiveColor = androidx.core.content.ContextCompat.getColor(this, R.color.drawer_item_text)

        items.forEach { (container, icon, label) ->
            val isSelected = container.id == selected.id
            container.setBackgroundResource(if (isSelected) R.drawable.bg_drawer_selected else 0)
            icon.setColorFilter(if (isSelected) activeColor else inactiveColor)
            label.setTextColor(if (isSelected) activeColor else inactiveColor)
        }
    }

    private fun loadDrawerInfo() {
        lifecycleScope.launch {
            val eleveId = app.sessionManager.getSelectedEleveId() ?: return@launch
            try {
                val response = app.apiService.mesEnfants()
                val eleve = response.body()?.eleves?.find { it.id == eleveId }
                if (eleve != null) {
                    binding.drawerNomEleve.text = "${eleve.prenom} ${eleve.nom}"
                    binding.drawerClasse.text = eleve.classe ?: "—"
                    if (!eleve.photo.isNullOrEmpty()) {
                        Glide.with(this@MainActivity)
                            .load(eleve.photo)
                            .centerCrop()
                            .into(binding.drawerImgPhoto)
                    }
                }
            } catch (e: Exception) { /* silencieux */ }
        }
    }

    private fun replaceFragment(fragment: Fragment) {
        supportFragmentManager.beginTransaction()
            .replace(R.id.fragmentContainer, fragment)
            .commit()
    }
}
