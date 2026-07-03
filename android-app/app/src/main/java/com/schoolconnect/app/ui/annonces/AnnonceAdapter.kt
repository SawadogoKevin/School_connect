package com.schoolconnect.app.ui.annonces

import android.view.LayoutInflater
import android.view.ViewGroup
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.RecyclerView
import com.schoolconnect.app.R
import com.schoolconnect.app.data.model.Annonce
import com.schoolconnect.app.databinding.ItemAnnonceBinding

class AnnonceAdapter : RecyclerView.Adapter<AnnonceAdapter.ViewHolder>() {

    private val items = mutableListOf<Annonce>()

    fun submitList(list: List<Annonce>) {
        items.clear()
        items.addAll(list)
        notifyDataSetChanged()
    }

    override fun onCreateViewHolder(parent: ViewGroup, position: Int): ViewHolder {
        val binding = ItemAnnonceBinding.inflate(LayoutInflater.from(parent.context), parent, false)
        return ViewHolder(binding)
    }

    override fun onBindViewHolder(holder: ViewHolder, position: Int) = holder.bind(items[position])

    override fun getItemCount() = items.size

    inner class ViewHolder(private val binding: ItemAnnonceBinding) :
        RecyclerView.ViewHolder(binding.root) {

        fun bind(annonce: Annonce) {
            binding.tvTitre.text = annonce.titre
            binding.tvContenu.text = annonce.contenu
            binding.tvDate.text = annonce.date
            binding.tvClasse.text = "📌 ${annonce.classe ?: "Toute l'école"}"

            val (label, bg, textColor) = when (annonce.type) {
                "important" -> Triple("IMPORTANT", R.drawable.bg_badge_error, R.color.error)
                "paiement"  -> Triple("PAIEMENT", R.drawable.bg_badge_warning, R.color.warning)
                "examen"    -> Triple("EXAMEN", R.drawable.bg_badge_warning, R.color.warning)
                "reunion"   -> Triple("RÉUNION", R.drawable.bg_badge_success, R.color.success)
                else        -> Triple("INFO", R.drawable.bg_badge_info, R.color.primary)
            }

            binding.tvType.text = label
            binding.tvType.setBackgroundResource(bg)
            binding.tvType.setTextColor(ContextCompat.getColor(binding.root.context, textColor))
        }
    }
}
