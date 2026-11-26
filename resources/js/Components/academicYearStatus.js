const pendingBadge = 'bg-amber-100 text-amber-700 ring-amber-200';
const statuses = {
    pending: { label: 'Menunggu Persetujuan', badge: pendingBadge },
    active: { label: 'Aktif', badge: 'bg-emerald-100 text-emerald-700 ring-emerald-200' },
    closed: { label: 'Ditutup', badge: 'bg-slate-100 text-slate-500 ring-slate-200' },
};

export function isPastActivePeriod(year, today) {
    return year.status === 'active' && year.end_date.slice(0, 10) < today;
}

export function academicYearStatus(year, today) {
    if (isPastActivePeriod(year, today)) return { label: 'Aktif (periode berakhir)', badge: pendingBadge };
    if (year.revision_note) return { label: 'Perlu perbaikan', badge: pendingBadge };
    if (year.status === 'pending' && year.approved_at) return { label: 'Disetujui, menunggu aktivasi', badge: pendingBadge };
    return statuses[year.status] ?? { label: year.status, badge: statuses.closed.badge };
}
