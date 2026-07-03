package com.schoolconnect.app.ui.paiements

import android.view.LayoutInflater
import android.view.ViewGroup
import androidx.recyclerview.widget.RecyclerView
import com.schoolconnect.app.data.model.Paiement
import com.schoolconnect.app.databinding.ItemPaiementBinding
import java.text.NumberFormat
import java.util.Locale

class PaiementAdapter(
    private val onDownloadClick: (Paiement) -> Unit
) : RecyclerView.Adapter<PaiementAdapter.ViewHolder>() {

    private val items = mutableListOf<Paiement>()

    fun submitList(list: List<Paiement>) {
        items.clear()
        items.addAll(list)
        notifyDataSetChanged()
    }

    override fun onCreateViewHolder(parent: ViewGroup, position: Int): ViewHolder {
        val binding = ItemPaiementBinding.inflate(LayoutInflater.from(parent.context), parent, false)
        return ViewHolder(binding)
    }

    override fun onBindViewHolder(holder: ViewHolder, position: Int) = holder.bind(items[position])

    override fun getItemCount() = items.size

    inner class ViewHolder(private val binding: ItemPaiementBinding) :
        RecyclerView.ViewHolder(binding.root) {

        fun bind(paiement: Paiement) {
            val format = NumberFormat.getInstance(Locale.FRANCE)
            binding.tvMontant.text = "${format.format(paiement.montant)} FCFA"
            binding.tvDate.text = paiement.date_paiement

            binding.btnDownload.setOnClickListener { onDownloadClick(paiement) }
        }
    }
}
