import { useEffect } from 'react';
import Icon from './Icon';

export default function ConfirmModal({
    open,
    title = 'Konfirmasi Hapus',
    description = 'Data yang dihapus tidak dapat dikembalikan.',
    itemName,
    confirmLabel = 'Ya, Hapus',
    loading = false,
    onCancel,
    onConfirm,
}) {
    useEffect(() => {
        if (!open) {
            return undefined;
        }

        const onKeyDown = (event) => {
            if (event.key === 'Escape' && !loading) {
                onCancel();
            }
        };

        document.addEventListener('keydown', onKeyDown);
        document.body.style.overflow = 'hidden';

        return () => {
            document.removeEventListener('keydown', onKeyDown);
            document.body.style.overflow = '';
        };
    }, [open, loading, onCancel]);

    if (!open) {
        return null;
    }

    return (
        <div
            className="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm sm:p-6"
            role="presentation"
            onClick={(event) => {
                if (event.target === event.currentTarget && !loading) {
                    onCancel();
                }
            }}
        >
            <div
                role="dialog"
                aria-modal="true"
                aria-labelledby="confirm-modal-title"
                className="relative w-full max-w-md overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-2xl shadow-slate-950/25"
            >
                <div className="pointer-events-none absolute -right-14 -top-14 size-44 rounded-full bg-red-50" />
                <div className="pointer-events-none absolute -bottom-16 -left-16 size-40 rounded-full bg-slate-50" />

                <div className="relative px-6 pb-6 pt-7 sm:px-8">
                    <div className="flex items-start gap-4">
                        <span className="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 text-white shadow-lg shadow-red-500/30 ring-4 ring-red-50">
                            <Icon name="trash" className="size-6" />
                        </span>
                        <div className="min-w-0 pt-0.5">
                            <h2 id="confirm-modal-title" className="text-lg font-bold tracking-tight text-slate-900">
                                {title}
                            </h2>
                            <p className="mt-1 text-sm leading-relaxed text-slate-500">{description}</p>
                        </div>
                    </div>

                    {itemName && (
                        <div className="mt-5 flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-white text-slate-400 shadow-sm ring-1 ring-slate-200">
                                <Icon name="warning" className="size-4" />
                            </span>
                            <p className="truncate text-sm font-bold text-slate-800">{itemName}</p>
                        </div>
                    )}

                    <div className="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            onClick={onCancel}
                            disabled={loading}
                            className="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50 disabled:opacity-60"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            onClick={onConfirm}
                            disabled={loading}
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition hover:from-red-700 hover:to-rose-700 disabled:opacity-60"
                        >
                            {loading ? (
                                <>
                                    <svg
                                        className="size-4 animate-spin"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        aria-hidden="true"
                                    >
                                        <circle
                                            className="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            strokeWidth="4"
                                        />
                                        <path
                                            className="opacity-75"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 0 1 8-8Z"
                                        />
                                    </svg>
                                    Menghapus...
                                </>
                            ) : (
                                <>
                                    <Icon name="trash" className="size-4" />
                                    {confirmLabel}
                                </>
                            )}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
}
