package com.schoolconnect.app.ui.absences

import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.RecyclerView
import com.schoolconnect.app.R
import com.schoolconnect.app.data.model.Absence
import com.schoolconnect.app.databinding.ItemAbsenceBinding
import java.text.SimpleDateFormat
import java.util.Locale

class AbsenceAdapter : RecyclerView.Adapter<AbsenceAdapter.ViewHolder>() {

    private val items = mutableListOf<Absence>()
    private val inputFmt = SimpleDateFormat("yyyy-MM-dd", Locale.FRENCH)
    private val displayFmt = SimpleDateFormat("d MMM yyyy", Locale.FRENCH)

    fun submitList(list: List<Absence>) {
        items.clear()
        items.addAll(list)
        notifyDataSetChanged()
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int) =
        ViewHolder(ItemAbsenceBinding.inflate(LayoutInflater.from(parent.context), parent, false))

    override fun onBindViewHolder(holder: ViewHolder, position: Int) = holder.bind(items[position])
    override fun getItemCount() = items.size

    inner class ViewHolder(private val b: ItemAbsenceBinding) : RecyclerView.ViewHolder(b.root) {
        fun bind(a: Absence) {
            val ctx = b.root.context
            val date = try { inputFmt.parse(a.date_absence) } catch (_: Exception) { null }
            b.tvJour.text = date?.let { displayFmt.format(it) } ?: a.date_absence

            if (a.justifiee) {
                b.tvStatut.text = "Justifiée"
                b.tvStatut.setTextColor(ContextCompat.getColor(ctx, R.color.accent_green))
                b.tvStatut.setBackgroundResource(R.drawable.bg_tag_green)
                b.ivStatutIcon.setColorFilter(ContextCompat.getColor(ctx, R.color.accent_green))
            } else {
                b.tvStatut.text = "Non justifiée"
                b.tvStatut.setTextColor(ContextCompat.getColor(ctx, R.color.accent_red))
                b.tvStatut.setBackgroundResource(R.drawable.bg_tag_red)
                b.ivStatutIcon.setColorFilter(ContextCompat.getColor(ctx, R.color.accent_red))
            }

            if (!a.motif.isNullOrBlank()) {
                b.tvMotif.text = "\"${a.motif}\""
                b.tvMotif.visibility = View.VISIBLE
            } else {
                b.tvMotif.visibility = View.GONE
            }
        }
    }
}
