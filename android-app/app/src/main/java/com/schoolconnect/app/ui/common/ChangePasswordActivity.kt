package com.schoolconnect.app.ui.common

import android.os.Bundle
import android.view.View
import androidx.appcompat.app.AppCompatActivity
import androidx.core.content.ContextCompat
import androidx.lifecycle.lifecycleScope
import com.schoolconnect.app.R
import com.schoolconnect.app.SchoolConnectApplication
import com.schoolconnect.app.data.repository.ApiResult
import com.schoolconnect.app.data.repository.SchoolRepository
import com.schoolconnect.app.databinding.ActivityChangePasswordBinding
import kotlinx.coroutines.launch

/**
 * Permet au parent connecté de modifier son mot de passe
 * (fonctionnalité demandée explicitement dans le cahier des charges).
 */
class ChangePasswordActivity : AppCompatActivity() {

    private lateinit var binding: ActivityChangePasswordBinding
    private lateinit var repository: SchoolRepository

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityChangePasswordBinding.inflate(layoutInflater)
        setContentView(binding.root)

        val app = application as SchoolConnectApplication
        repository = SchoolRepository(app.apiService, app.sessionManager)

        binding.btnChangePassword.setOnClickListener { soumettre() }
    }

    private fun soumettre() {
        val current = binding.etCurrentPassword.text.toString().trim()
        val new = binding.etNewPassword.text.toString().trim()
        val confirm = binding.etConfirmPassword.text.toString().trim()

        if (current.isEmpty() || new.isEmpty() || confirm.isEmpty()) {
            afficherMessage("Veuillez remplir tous les champs", isError = true)
            return
        }

        if (new.length < 6) {
            afficherMessage("Le nouveau mot de passe doit contenir au moins 6 caractères", isError = true)
            return
        }

        if (new != confirm) {
            afficherMessage("Les mots de passe ne correspondent pas", isError = true)
            return
        }

        binding.progressBar.visibility = View.VISIBLE
        binding.btnChangePassword.isEnabled = false

        lifecycleScope.launch {
            val result = repository.changePassword(current, new, confirm)
            binding.progressBar.visibility = View.GONE
            binding.btnChangePassword.isEnabled = true

            when (result) {
                is ApiResult.Success -> {
                    afficherMessage(result.data, isError = false)
                    binding.etCurrentPassword.text?.clear()
                    binding.etNewPassword.text?.clear()
                    binding.etConfirmPassword.text?.clear()
                }
                is ApiResult.Error -> afficherMessage(result.message, isError = true)
            }
        }
    }

    private fun afficherMessage(message: String, isError: Boolean) {
        binding.tvMessage.text = message
        binding.tvMessage.setTextColor(
            ContextCompat.getColor(this, if (isError) R.color.error else R.color.success)
        )
        binding.tvMessage.visibility = View.VISIBLE
    }
}
