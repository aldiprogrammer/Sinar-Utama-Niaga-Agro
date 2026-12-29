export default function Pagination({ meta, onPageChange }) {
    if (!meta || meta.last_page <= 1) {
        return null;
    }

    const pages = [];
    const lastPage = meta.last_page;
    const current = meta.current_page;
    const start = Math.max(1, current - 1);
    const end = Math.min(lastPage, current + 1);

    for (let page = start; page <= end; page += 1) {
        pages.push(page);
    }

    const buttonClass =
        'inline-flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-xs font-bold transition disabled:cursor-not-allowed disabled:opacity-40';

    return (
        <div className="flex flex-col items-center justify-between gap-3 sm:flex-row">
            <p className="text-xs text-slate-500">
                Menampilkan {meta.from ?? 0}&ndash;{meta.to ?? 0} dari {meta.total} data
            </p>
            <div className="flex items-center gap-1.5">
                <button
                    type="button"
                    className={`${buttonClass} border-slate-200 bg-white text-slate-600 hover:bg-slate-50`}
                    disabled={current <= 1}
                    onClick={() => onPageChange(current - 1)}
                >
                    Sebelumnya
                </button>

                {start > 1 && (
                    <>
                        <button
                            type="button"
                            className={`${buttonClass} border-slate-200 bg-white text-slate-600 hover:bg-slate-50`}
                            onClick={() => onPageChange(1)}
                        >
                            1
                        </button>
                        {start > 2 && <span className="px-1 text-xs text-slate-400">&hellip;</span>}
                    </>
                )}

                {pages.map((page) => (
                    <button
                        key={page}
                        type="button"
                        className={`${buttonClass} ${
                            page === current
                                ? 'border-brand-700 bg-brand-700 text-white shadow-sm'
                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                        }`}
                        onClick={() => onPageChange(page)}
                    >
                        {page}
                    </button>
                ))}

                {end < lastPage && (
                    <>
                        {end < lastPage - 1 && <span className="px-1 text-xs text-slate-400">&hellip;</span>}
                        <button
                            type="button"
                            className={`${buttonClass} border-slate-200 bg-white text-slate-600 hover:bg-slate-50`}
                            onClick={() => onPageChange(lastPage)}
                        >
                            {lastPage}
                        </button>
                    </>
                )}

                <button
                    type="button"
                    className={`${buttonClass} border-slate-200 bg-white text-slate-600 hover:bg-slate-50`}
                    disabled={current >= lastPage}
                    onClick={() => onPageChange(current + 1)}
                >
                    Berikutnya
                </button>
            </div>
        </div>
    );
}
