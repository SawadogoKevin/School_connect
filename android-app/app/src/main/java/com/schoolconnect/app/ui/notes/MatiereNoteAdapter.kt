package com.schoolconnect.app.ui.notes

import android.view.LayoutInflater
import android.view.ViewGroup
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.RecyclerView
import com.schoolconnect.app.R
import com.schoolconnect.app.data.model.MatiereNote
import com.schoolconnect.app.databinding.ItemMatiereNoteBinding

class MatiereNoteAdapter : RecyclerView.Adapter<MatiereNoteAdapter.ViewHolder>() {

    private val items = mutableListOf<MatiereNote>()

    // Couleurs par matière (rotation)
    private val progressColors = listOf(
        R.color.accent_purple,
        R.color.accent_pink,
        R.color.accent_green,
        R.color.accent_yellow,
        R.color.accent_blue,
        R.color.accent_orange
    )

    fun submitList(list: List<MatiereNote>) {
        items.clear()
        items.addAll(list)
        notifyDataSetChanged()
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int) =
        ViewHolder(ItemMatiereNoteBinding.inflate(LayoutInflater.from(parent.context), parent, false))

    override fun onBindViewHolder(holder: ViewHolder, position: Int) = holder.bind(items[position], position)
    override fun getItemCount() = items.size

    inner class ViewHolder(private val b: ItemMatiereNoteBinding) : RecyclerView.ViewHolder(b.root) {
        fun bind(item: MatiereNote, position: Int) {
            val ctx = b.root.context
            b.tvMatiere.text = item.matiere
            b.tvCoeff.text = "Coeff. ${item.coefficient}"

            val colorRes = progressColors[position % progressColors.size]
            val color = ContextCompat.getColor(ctx, colorRes)

            if (item.note != null) {
                val noteOn20 = (item.note * 2).toInt().coerceIn(0, 20)
                b.tvNote.text = "${item.note}"
                b.tvNote.setTextColor(color)
                b.progressNote.progress = noteOn20
                b.progressNote.progressTintList = android.content.res.ColorStateList.valueOf(color)

                // Appréciation
                b.tvAppreciation.text = when {
                    item.note >= 18 -> "Excellent"
                    item.note >= 14 -> "Bien"
                    item.note >= 10 -> "Passable"
                    else -> "Insuffisant"
                }
                b.tvAppreciation.setBackgroundTintList(android.content.res.ColorStateList.valueOf(color))
            } else {
                b.tvNote.text = "—"
                b.tvNote.setTextColor(ContextCompat.getColor(ctx, R.color.text_hint))
                b.progressNote.progress = 0
                b.tvAppreciation.text = "—"
            }

            b.ivIconMatiere.setColorFilter(color)
        }
    }
}
