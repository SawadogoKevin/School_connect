package com.schoolconnect.app.ui.dashboard

import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.recyclerview.widget.RecyclerView
import com.bumptech.glide.Glide
import com.schoolconnect.app.data.model.Eleve
import com.schoolconnect.app.databinding.ItemEnfantBinding

class EnfantAdapter(
    private val onClick: (Eleve) -> Unit
) : RecyclerView.Adapter<EnfantAdapter.EnfantViewHolder>() {

    private val eleves = mutableListOf<Eleve>()

    fun submitList(list: List<Eleve>) {
        eleves.clear()
        eleves.addAll(list)
        notifyDataSetChanged()
    }

    override fun onCreateViewHolder(parent: ViewGroup, position: Int): EnfantViewHolder {
        val binding = ItemEnfantBinding.inflate(LayoutInflater.from(parent.context), parent, false)
        return EnfantViewHolder(binding)
    }

    override fun onBindViewHolder(holder: EnfantViewHolder, position: Int) {
        holder.bind(eleves[position])
    }

    override fun getItemCount() = eleves.size

    inner class EnfantViewHolder(private val binding: ItemEnfantBinding) :
        RecyclerView.ViewHolder(binding.root) {

        fun bind(eleve: Eleve) {
            binding.tvNomComplet.text = "${eleve.prenom} ${eleve.nom}"
            binding.tvClasse.text = eleve.classe ?: "—"
            binding.tvAnnee.text = eleve.annee_scolaire ?: ""

            if (!eleve.photo.isNullOrEmpty()) {
                Glide.with(binding.root.context)
                    .load(eleve.photo)
                    .centerCrop()
                    .into(binding.imgPhoto)
            }

            binding.root.setOnClickListener { onClick(eleve) }
        }
    }
}
