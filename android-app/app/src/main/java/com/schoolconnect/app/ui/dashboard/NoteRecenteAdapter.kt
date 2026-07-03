package com.schoolconnect.app.ui.dashboard

import android.view.LayoutInflater
import android.view.ViewGroup
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.RecyclerView
import com.schoolconnect.app.R
import com.schoolconnect.app.data.model.NoteRecente
import com.schoolconnect.app.databinding.ItemNoteRecenteBinding
import java.text.SimpleDateFormat
import java.util.Locale

class NoteRecenteAdapter : RecyclerView.Adapter<NoteRecenteAdapter.ViewHolder>() {

    private val items = mutableListOf<NoteRecente>()
    private val inputFmt = SimpleDateFormat("yyyy-MM-dd", Locale.FRENCH)
    private val displayFmt = SimpleDateFormat("d MMM", Locale.FRENCH)

    private val colors = listOf(
        R.color.accent_purple, R.color.accent_pink, R.color.accent_green,
        R.color.accent_yellow, R.color.accent_blue
    )

    fun submitList(list: List<NoteRecente>) {
        items.clear()
        items.addAll(list)
        notifyDataSetChanged()
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int) =
        ViewHolder(ItemNoteRecenteBinding.inflate(LayoutInflater.from(parent.context), parent, false))

    override fun onBindViewHolder(h: ViewHolder, pos: Int) = h.bind(items[pos], pos)
    override fun getItemCount() = items.size

    inner class ViewHolder(private val b: ItemNoteRecenteBinding) : RecyclerView.ViewHolder(b.root) {
        fun bind(n: NoteRecente, pos: Int) {
            val ctx = b.root.context
            val color = ContextCompat.getColor(ctx, colors[pos % colors.size])

            b.tvMatiere.text = n.matiere
            val date = try { inputFmt.parse(n.date) } catch (_: Exception) { null }
            b.tvDate.text = date?.let { displayFmt.format(it) } ?: n.date

            b.tvNote.text = "${n.note}/20"
            b.tvNote.setTextColor(color)
            b.ivIconMatiere.setColorFilter(color)

            b.tvAppreciation.text = when {
                n.note >= 18 -> "Excellent"
                n.note >= 14 -> "Bien"
                n.note >= 10 -> "Passable"
                else -> "Insuffisant"
            }
            b.tvAppreciation.backgroundTintList = android.content.res.ColorStateList.valueOf(color)
        }
    }
}
