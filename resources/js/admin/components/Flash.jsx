import Icon from './Icon';

export default function Flash({ flash, onClose }) {
    if (!flash?.message) {
        return null;
    }

    const isError = flash.type === 'error';

    return (
        <div
            className={`mb-6 flex items-start justify-between gap-3 rounded-2xl border px-4 py-3.5 text-sm font-medium shadow-sm ${
                isError
                    ? 'border-red-200 bg-red-50 text-red-800'
                    : 'border-brand-200 bg-brand-50 text-brand-800'
            }`}
            role="alert"
        >
            <div className="flex items-start gap-3">
                <Icon
                    name={isError ? 'warning' : 'check'}
                    className={`mt-0.5 size-5 shrink-0 ${isError ? 'text-red-600' : 'text-brand-600'}`}
                />
                <span>{flash.message}</span>
            </div>
            {onClose && (
                <button
                    type="button"
                    onClick={onClose}
                    className="shrink-0 rounded-md p-1 opacity-60 transition hover:bg-black/5 hover:opacity-100"
                    aria-label="Tutup notifikasi"
                >
                    <Icon name="close" className="size-4" strokeWidth={2} />
                </button>
            )}
        </div>
    );
}
