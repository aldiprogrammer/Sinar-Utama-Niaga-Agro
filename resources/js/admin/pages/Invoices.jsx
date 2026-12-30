import { useCallback, useEffect, useState } from 'react';
import { ApiError, apiRequest, formatNumber, formatRupiah } from '../api';
import ConfirmModal from '../components/ConfirmModal';
import Flash from '../components/Flash';
import Icon from '../components/Icon';
import Modal from '../components/Modal';
import Pagination from '../components/Pagination';

const inputClass =
    'w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20';
const labelClass = 'mb-2 block text-sm font-semibold text-slate-800';

function todayString() {
    const now = new Date();

    return new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
}

function formatDate(value) {
    if (!value) {
        return '-';
    }

    const date = new Date(`${value}T00:00:00`);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
}

function addDaysString(value, days) {
    if (!value) {
        return '';
    }

    const date = new Date(`${value}T00:00:00`);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    date.setDate(date.getDate() + days);

    return new Date(date.getTime() - date.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
}

function emptyItem() {
    return { id_produk: '', qty: '1' };
}

function emptyForm() {
    return {
        kode_invoice: '',
        id_customer: '',
        id_ekspedisi: '',
        ppn: '',
        tanggal: todayString(),
        status_pembayaran: 'Lunas',
        termin: 'Cash',
        items: [emptyItem()],
    };
}

export default function Invoices() {
    const [invoices, setInvoices] = useState([]);
    const [meta, setMeta] = useState(null);
    const [loading, setLoading] = useState(true);
    const [page, setPage] = useState(1);
    const [searchInput, setSearchInput] = useState('');
    const [search, setSearch] = useState('');
    const [flash, setFlash] = useState(null);

    const [customers, setCustomers] = useState([]);
    const [ekspedisis, setEkspedisis] = useState([]);
    const [produks, setProduks] = useState([]);
    const [modalOpen, setModalOpen] = useState(false);
    const [editingId, setEditingId] = useState(null);
    const [form, setForm] = useState(emptyForm);
    const [optionsLoading, setOptionsLoading] = useState(false);
    const [errors, setErrors] = useState({});
    const [formError, setFormError] = useState('');
    const [saving, setSaving] = useState(false);

    const [detail, setDetail] = useState(null);
    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);
    const [itemDeleteTarget, setItemDeleteTarget] = useState(null);
    const [deletingItem, setDeletingItem] = useState(false);

    const loadData = useCallback(async () => {
        setLoading(true);

        try {
            const payload = await apiRequest('/invoices', { params: { page, search } });

            setInvoices(payload.invoices.data);
            setMeta({
                current_page: payload.invoices.current_page,
                last_page: payload.invoices.last_page,
                total: payload.invoices.total,
                from: payload.invoices.from,
                to: payload.invoices.to,
            });
        } catch (err) {
            setFlash({ type: 'error', message: err.message });
        } finally {
            setLoading(false);
        }
    }, [page, search]);

    useEffect(() => {
        loadData();
    }, [loadData]);

    const findProduk = (id) => produks.find((produk) => String(produk.id) === String(id));

    const subtotalFor = (item) => {
        const produk = findProduk(item.id_produk);

        if (!produk) {
            return 0;
        }

        return Number(produk.harga_jual) * (parseInt(item.qty, 10) || 0);
    };

    const subtotalTotal = form.items.reduce((total, item) => total + subtotalFor(item), 0);
    const ppnPercent = parseFloat(form.ppn) || 0;
    const ppnAmount = Math.round((subtotalTotal * ppnPercent) / 100);
    const grandTotal = subtotalTotal + ppnAmount;

    const detailPpnPercent = parseFloat(detail?.ppn) || 0;
    const detailSubtotal = (detail?.items ?? []).reduce((total, item) => total + Number(item.total_harga || 0), 0);
    const detailPpnAmount = Math.round((detailSubtotal * detailPpnPercent) / 100);

    const openCreate = async () => {
        setErrors({});
        setFormError('');
        setEditingId(null);
        setForm(emptyForm());
        setModalOpen(true);
        setOptionsLoading(true);

        try {
            const payload = await apiRequest('/invoices/create');

            setCustomers(payload.customers ?? []);
            setEkspedisis(payload.ekspedisis ?? []);
            setProduks(payload.produks ?? []);
            setForm({
                kode_invoice: payload.invoice?.kode_invoice ?? '',
                id_customer: '',
                id_ekspedisi: payload.invoice?.id_ekspedisi ?? '',
                ppn: payload.invoice?.ppn ?? '',
                tanggal: payload.invoice?.tanggal ?? todayString(),
                status_pembayaran: payload.invoice?.status_pembayaran ?? 'Lunas',
                termin: payload.invoice?.termin ?? 'Cash',
                items:
                    payload.invoice?.items?.length > 0
                        ? payload.invoice.items.map((item) => ({
                              id_produk: String(item.id_produk ?? ''),
                              qty: String(item.qty ?? '1'),
                          }))
                        : [emptyItem()],
            });
        } catch (err) {
            setFormError(err.message);
        } finally {
            setOptionsLoading(false);
        }
    };

    const openEdit = async (invoice) => {
        setErrors({});
        setFormError('');
        setEditingId(invoice.id);
        setModalOpen(true);
        setOptionsLoading(true);

        try {
            const payload = await apiRequest(`/invoices/${invoice.id}/edit`);

            setCustomers(payload.customers ?? []);
            setEkspedisis(payload.ekspedisis ?? []);
            setProduks(payload.produks ?? []);

            const current = payload.invoice;
            setForm({
                kode_invoice: current?.kode_invoice ?? '',
                id_customer: current?.id_customer ? String(current.id_customer) : '',
                id_ekspedisi: current?.id_ekspedisi ? String(current.id_ekspedisi) : '',
                ppn: current?.ppn ?? '',
                tanggal: current?.tanggal ?? todayString(),
                status_pembayaran: current?.status_pembayaran ?? 'Lunas',
                termin: current?.termin ?? 'Cash',
                items:
                    current?.items?.length > 0
                        ? current.items.map((item) => ({
                              id_produk: String(item.id_produk ?? ''),
                              qty: String(item.qty ?? '1'),
                          }))
                        : [emptyItem()],
            });
        } catch (err) {
            setFormError(err.message);
        } finally {
            setOptionsLoading(false);
        }
    };

    const closeModal = () => {
        if (!saving) {
            setModalOpen(false);
            setEditingId(null);
        }
    };

    const handleItemChange = (index, field, value) => {
        setForm((prev) => ({
            ...prev,
            items: prev.items.map((item, itemIndex) =>
                itemIndex === index ? { ...item, [field]: value } : item,
            ),
        }));
    };

    const addItem = () => {
        setForm((prev) => ({ ...prev, items: [...prev.items, emptyItem()] }));
    };

    const removeItem = (index) => {
        setForm((prev) => ({
            ...prev,
            items: prev.items.length > 1 ? prev.items.filter((_, itemIndex) => itemIndex !== index) : prev.items,
        }));
    };

    const handleSubmit = async (event) => {
        event.preventDefault();
        setSaving(true);
        setErrors({});
        setFormError('');

        try {
            const isEdit = Boolean(editingId);
            const payload = await apiRequest(isEdit ? `/invoices/${editingId}` : '/invoices', {
                method: isEdit ? 'PUT' : 'POST',
                body: {
                    kode_invoice: form.kode_invoice.trim(),
                    id_customer: form.id_customer,
                    id_ekspedisi: form.id_ekspedisi || null,
                    ppn: form.ppn === '' ? null : form.ppn,
                    tanggal: form.tanggal,
                    status_pembayaran: form.status_pembayaran,
                    termin: form.status_pembayaran === 'Hutang' ? '30 Hari' : form.termin,
                    items: form.items.map((item) => ({
                        id_produk: item.id_produk,
                        qty: item.qty,
                    })),
                },
            });

            setModalOpen(false);
            setEditingId(null);
            setFlash({ type: 'success', message: payload.message });

            if (page !== 1) {
                setPage(1);
            } else {
                loadData();
            }
        } catch (err) {
            if (err instanceof ApiError) {
                setErrors(err.errors);
                setFormError(
                    err.errors && Object.keys(err.errors).length > 0
                        ? 'Periksa kembali data yang diisi.'
                        : err.message,
                );
            } else {
                setFormError('Terjadi kesalahan. Silakan coba lagi.');
            }
        } finally {
            setSaving(false);
        }
    };

    const closeDeleteModal = () => {
        if (!deleting) {
            setDeleteTarget(null);
        }
    };

    const handleDelete = async () => {
        if (!deleteTarget || deleting) {
            return;
        }

        setDeleting(true);

        try {
            const payload = await apiRequest(`/invoices/${deleteTarget.id}`, { method: 'DELETE' });
            setDeleteTarget(null);
            setFlash({ type: 'success', message: payload.message });

            if (invoices.length === 1 && page > 1) {
                setPage(page - 1);
            } else {
                loadData();
            }
        } catch (err) {
            setDeleteTarget(null);
            setFlash({ type: 'error', message: err.message });
        } finally {
            setDeleting(false);
        }
    };

    const closeItemDeleteModal = () => {
        if (!deletingItem) {
            setItemDeleteTarget(null);
        }
    };

    const handleDeleteItem = async () => {
        if (!itemDeleteTarget || deletingItem) {
            return;
        }

        setDeletingItem(true);

        try {
            const payload = await apiRequest(
                `/invoices/${itemDeleteTarget.invoiceId}/items/${itemDeleteTarget.item.id}`,
                { method: 'DELETE' },
            );
            setDetail(payload.invoice);
            setItemDeleteTarget(null);
            setFlash({ type: 'success', message: payload.message });
            loadData();
        } catch (err) {
            setItemDeleteTarget(null);
            setFlash({ type: 'error', message: err.message });
        } finally {
            setDeletingItem(false);
        }
    };

    const submitSearch = (event) => {
        event.preventDefault();
        setPage(1);
        setSearch(searchInput.trim());
    };

    return (
        <>
            <Flash flash={flash} onClose={() => setFlash(null)} />

            <div className="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div className="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 className="text-base font-bold text-slate-900">Daftar Order</h2>
                        <p className="mt-0.5 text-xs text-slate-500">Total {meta?.total ?? 0} order</p>
                    </div>

                    <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form onSubmit={submitSearch} className="flex gap-2">
                            <div className="relative">
                                <Icon
                                    name="search"
                                    className="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                                />
                                <input
                                    type="text"
                                    value={searchInput}
                                    onChange={(event) => setSearchInput(event.target.value)}
                                    placeholder="Cari kode atau customer..."
                                    className="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 sm:w-64"
                                />
                            </div>
                            <button
                                type="submit"
                                className="rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-brand-800"
                            >
                                Cari
                            </button>
                        </form>

                        <button
                            type="button"
                            onClick={openCreate}
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 transition hover:from-brand-700 hover:to-brand-800"
                        >
                            <Icon name="plus" className="size-4" strokeWidth={2} />
                            Buat Order
                        </button>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th className="px-6 py-3.5 font-bold">No</th>
                                <th className="px-6 py-3.5 font-bold">Kode Order</th>
                                <th className="px-6 py-3.5 font-bold">Tanggal</th>
                                <th className="px-6 py-3.5 font-bold">Customer</th>
                                <th className="px-6 py-3.5 font-bold">Item</th>
                                <th className="px-6 py-3.5 font-bold">Total Harga</th>
                                <th className="px-6 py-3.5 font-bold">Status</th>
                                <th className="px-6 py-3.5 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {loading ? (
                                <tr>
                                    <td colSpan={8} className="px-6 py-14 text-center text-sm text-slate-500">
                                        Memuat data...
                                    </td>
                                </tr>
                            ) : invoices.length === 0 ? (
                                <tr>
                                    <td colSpan={8} className="px-6 py-14 text-center">
                                        <p className="text-sm font-semibold text-slate-600">Belum ada data order.</p>
                                        <p className="mt-1 text-xs text-slate-400">
                                            Klik tombol &quot;Buat Order&quot; untuk membuat order baru.
                                        </p>
                                    </td>
                                </tr>
                            ) : (
                                invoices.map((invoice, index) => (
                                    <tr key={invoice.id} className="transition hover:bg-brand-50/40">
                                        <td className="px-6 py-4 text-slate-500">{meta.from + index}</td>
                                        <td className="px-6 py-4">
                                            <span className="inline-flex items-center gap-2 font-bold text-slate-900">
                                                <span className="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                                    <Icon name="receipt" className="size-4" />
                                                </span>
                                                {invoice.kode_invoice}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 text-slate-600">{formatDate(invoice.tanggal)}</td>
                                        <td className="px-6 py-4">
                                            <p className="font-semibold text-slate-800">
                                                {invoice.customer?.nama ?? '-'}
                                            </p>
                                            {invoice.customer?.nohp && (
                                                <p className="mt-0.5 text-xs text-slate-500">{invoice.customer.nohp}</p>
                                            )}
                                            {invoice.ekspedisi && (
                                                <p className="mt-1 text-xs text-slate-500">
                                                    Ekspedisi: {invoice.ekspedisi.nama_ekspedisi}
                                                </p>
                                            )}
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                                {invoice.items?.length ?? 0} produk
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 font-bold text-brand-700">
                                            {formatRupiah(invoice.total_harga)}
                                        </td>
                                        <td className="px-6 py-4">
                                            <span
                                                className={`inline-flex rounded-full px-3 py-1 text-xs font-bold ${
                                                    invoice.status_pembayaran === 'Hutang'
                                                        ? 'bg-amber-100 text-amber-700'
                                                        : 'bg-emerald-100 text-emerald-700'
                                                }`}
                                            >
                                                {invoice.status_pembayaran ?? 'Lunas'}
                                            </span>
                                            <p className="mt-1 text-xs text-slate-500">
                                                {invoice.termin ?? '-'}
                                                {invoice.due_date ? ` · Jatuh tempo ${formatDate(invoice.due_date)}` : ''}
                                            </p>
                                        </td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center justify-end gap-2">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(invoice)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700"
                                                    title="Edit"
                                                    aria-label={`Edit ${invoice.kode_invoice}`}
                                                >
                                                    <Icon name="edit" className="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setDetail(invoice)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700"
                                                    title="Detail"
                                                    aria-label={`Detail ${invoice.kode_invoice}`}
                                                >
                                                    <Icon name="eye" className="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setDeleteTarget(invoice)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                                                    title="Hapus"
                                                    aria-label={`Hapus ${invoice.kode_invoice}`}
                                                >
                                                    <Icon name="trash" className="size-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                {meta && meta.last_page > 1 && (
                    <div className="border-t border-slate-100 px-6 py-4">
                        <Pagination meta={meta} onPageChange={setPage} />
                    </div>
                )}
            </div>

            <Modal
                open={modalOpen}
                title={editingId ? 'Edit Order' : 'Buat Order'}
                subtitle={
                    editingId
                        ? 'Ubah data order, customer, produk, dan jumlah pembelian'
                        : 'Pilih customer, produk, dan tentukan jumlah pembelian'
                }
                onClose={closeModal}
                maxWidth="max-w-3xl"
            >
                <form onSubmit={handleSubmit}>
                    {formError && (
                        <div className="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                            {formError}
                        </div>
                    )}

                    <div className="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label htmlFor="kode_invoice" className={labelClass}>
                                Kode Order
                            </label>
                            <input
                                id="kode_invoice"
                                name="kode_invoice"
                                type="text"
                                value={form.kode_invoice}
                                onChange={(event) =>
                                    setForm((prev) => ({ ...prev, kode_invoice: event.target.value }))
                                }
                                maxLength={50}
                                required
                                className={inputClass}
                            />
                            {errors.kode_invoice && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.kode_invoice[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="tanggal" className={labelClass}>
                                Tanggal
                            </label>
                            <input
                                id="tanggal"
                                name="tanggal"
                                type="date"
                                value={form.tanggal}
                                onChange={(event) =>
                                    setForm((prev) => ({ ...prev, tanggal: event.target.value }))
                                }
                                required
                                className={inputClass}
                            />
                            {errors.tanggal && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.tanggal[0]}</p>
                            )}
                        </div>

                        <div className="sm:col-span-2">
                            <label htmlFor="id_customer" className={labelClass}>
                                Pilih Customer
                            </label>
                            <select
                                id="id_customer"
                                name="id_customer"
                                value={form.id_customer}
                                onChange={(event) =>
                                    setForm((prev) => ({ ...prev, id_customer: event.target.value }))
                                }
                                required
                                className={inputClass}
                            >
                                <option value="">Pilih customer</option>
                                {customers.map((customer) => (
                                    <option key={customer.id} value={String(customer.id)}>
                                        {customer.nama} — {customer.nohp}
                                    </option>
                                ))}
                            </select>
                            {errors.id_customer && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.id_customer[0]}</p>
                            )}
                            {!optionsLoading && customers.length === 0 && (
                                <p className="mt-2 text-xs text-amber-600">
                                    Belum ada customer. Tambahkan customer terlebih dahulu.
                                </p>
                            )}
                        </div>

                        <div className="sm:col-span-2">
                            <label htmlFor="id_ekspedisi" className={labelClass}>
                                Pilih Ekspedisi
                            </label>
                            <select
                                id="id_ekspedisi"
                                name="id_ekspedisi"
                                value={form.id_ekspedisi}
                                onChange={(event) =>
                                    setForm((prev) => ({ ...prev, id_ekspedisi: event.target.value }))
                                }
                                className={inputClass}
                            >
                                <option value="">Tanpa ekspedisi</option>
                                {ekspedisis.map((ekspedisi) => (
                                    <option key={ekspedisi.id} value={String(ekspedisi.id)}>
                                        {ekspedisi.nama_ekspedisi} — {ekspedisi.nohp}
                                    </option>
                                ))}
                            </select>
                            {errors.id_ekspedisi && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.id_ekspedisi[0]}</p>
                            )}
                            {!optionsLoading && ekspedisis.length === 0 && (
                                <p className="mt-2 text-xs text-amber-600">
                                    Belum ada ekspedisi. Tambahkan ekspedisi terlebih dahulu.
                                </p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="status_pembayaran" className={labelClass}>
                                Status Pembayaran
                            </label>
                            <select
                                id="status_pembayaran"
                                name="status_pembayaran"
                                value={form.status_pembayaran}
                                onChange={(event) => {
                                    const status = event.target.value;
                                    setForm((prev) => ({
                                        ...prev,
                                        status_pembayaran: status,
                                        termin: status === 'Hutang' ? '30 Hari' : 'Cash',
                                    }));
                                }}
                                required
                                className={inputClass}
                            >
                                <option value="Lunas">Lunas</option>
                                <option value="Hutang">Hutang</option>
                            </select>
                            {errors.status_pembayaran && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.status_pembayaran[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="termin" className={labelClass}>
                                Termin
                            </label>
                            {form.status_pembayaran === 'Hutang' ? (
                                <input
                                    id="termin"
                                    name="termin"
                                    type="text"
                                    value="30 Hari"
                                    readOnly
                                    className={`${inputClass} cursor-not-allowed bg-slate-100 text-slate-600`}
                                />
                            ) : (
                                <select
                                    id="termin"
                                    name="termin"
                                    value={form.termin}
                                    onChange={(event) =>
                                        setForm((prev) => ({ ...prev, termin: event.target.value }))
                                    }
                                    required
                                    className={inputClass}
                                >
                                    <option value="Cash">Cash</option>
                                    <option value="Transfer">Transfer</option>
                                </select>
                            )}
                            {errors.termin && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.termin[0]}</p>
                            )}
                        </div>

                        {form.status_pembayaran === 'Hutang' && (
                            <div className="sm:col-span-2">
                                <label htmlFor="due_date" className={labelClass}>
                                    Due Date
                                </label>
                                <input
                                    id="due_date"
                                    name="due_date"
                                    type="text"
                                    value={formatDate(addDaysString(form.tanggal, 30))}
                                    readOnly
                                    className={`${inputClass} cursor-not-allowed bg-slate-100 text-slate-600`}
                                />
                                <p className="mt-1.5 text-xs text-slate-500">
                                    30 hari setelah tanggal order ({formatDate(form.tanggal)}).
                                </p>
                            </div>
                        )}
                    </div>

                    <div className="mt-7">
                        <div className="flex items-center justify-between gap-4">
                            <div>
                                <h3 className="text-sm font-bold text-slate-900">Produk Dibeli</h3>
                                <p className="mt-0.5 text-xs text-slate-500">
                                    Harga otomatis mengikuti harga jual produk
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={addItem}
                                className="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-xs font-bold text-brand-700 transition hover:bg-brand-100"
                            >
                                <Icon name="plus" className="size-3.5" strokeWidth={2.2} />
                                Tambah Produk
                            </button>
                        </div>

                        <div className="mt-4 space-y-3">
                            {form.items.map((item, index) => {
                                const produk = findProduk(item.id_produk);
                                const subtotal = subtotalFor(item);

                                return (
                                    <div
                                        key={index}
                                        className="rounded-2xl border border-slate-200 bg-slate-50/70 p-4"
                                    >
                                        <div className="grid gap-3 sm:grid-cols-12 sm:items-start">
                                            <div className="sm:col-span-6">
                                                <label
                                                    htmlFor={`item-produk-${index}`}
                                                    className="mb-1.5 block text-xs font-semibold text-slate-600"
                                                >
                                                    Produk
                                                </label>
                                                <select
                                                    id={`item-produk-${index}`}
                                                    value={item.id_produk}
                                                    onChange={(event) =>
                                                        handleItemChange(index, 'id_produk', event.target.value)
                                                    }
                                                    required
                                                    className={inputClass}
                                                >
                                                    <option value="">Pilih produk</option>
                                                    {produks.map((option) => (
                                                        <option key={option.id} value={String(option.id)}>
                                                            {option.nama_produk} — {formatRupiah(option.harga_jual)}
                                                        </option>
                                                    ))}
                                                </select>
                                                {produk && (
                                                    <p className="mt-1.5 text-xs text-slate-500">
                                                        Stok tersedia: {formatNumber(produk.stok)} {produk.satuan}
                                                    </p>
                                                )}
                                                {errors[`items.${index}.id_produk`] && (
                                                    <p className="mt-1.5 text-xs font-medium text-red-600">
                                                        {errors[`items.${index}.id_produk`][0]}
                                                    </p>
                                                )}
                                            </div>

                                            <div className="sm:col-span-2">
                                                <label
                                                    htmlFor={`item-qty-${index}`}
                                                    className="mb-1.5 block text-xs font-semibold text-slate-600"
                                                >
                                                    Qty
                                                </label>
                                                <input
                                                    id={`item-qty-${index}`}
                                                    type="number"
                                                    min="1"
                                                    step="1"
                                                    value={item.qty}
                                                    onChange={(event) =>
                                                        handleItemChange(index, 'qty', event.target.value)
                                                    }
                                                    required
                                                    className={inputClass}
                                                />
                                                {errors[`items.${index}.qty`] && (
                                                    <p className="mt-1.5 text-xs font-medium text-red-600">
                                                        {errors[`items.${index}.qty`][0]}
                                                    </p>
                                                )}
                                            </div>

                                            <div className="sm:col-span-3">
                                                <span className="mb-1.5 block text-xs font-semibold text-slate-600">
                                                    Subtotal
                                                </span>
                                                <div className="flex h-[46px] items-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-800">
                                                    {formatRupiah(subtotal)}
                                                </div>
                                            </div>

                                            <div className="flex sm:col-span-1 sm:justify-end sm:pt-6">
                                                <button
                                                    type="button"
                                                    onClick={() => removeItem(index)}
                                                    disabled={form.items.length <= 1}
                                                    className="inline-flex size-[46px] items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-400 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-40"
                                                    title="Hapus produk"
                                                    aria-label={`Hapus produk ke-${index + 1}`}
                                                >
                                                    <Icon name="trash" className="size-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    </div>

                    <div className="mt-6 max-w-xs">
                        <label htmlFor="ppn" className={labelClass}>
                            PPN (%)
                        </label>
                        <input
                            id="ppn"
                            name="ppn"
                            type="number"
                            min="0"
                            max="100"
                            step="0.01"
                            value={form.ppn}
                            onChange={(event) => setForm((prev) => ({ ...prev, ppn: event.target.value }))}
                            placeholder="0"
                            className={inputClass}
                        />
                        <p className="mt-1.5 text-xs text-slate-500">
                            Kosongkan jika order tidak dikenakan PPN.
                        </p>
                        {errors.ppn && (
                            <p className="mt-1.5 text-xs font-medium text-red-600">{errors.ppn[0]}</p>
                        )}
                    </div>

                    <div className="mt-6 flex flex-col gap-4 rounded-2xl border border-brand-200 bg-gradient-to-r from-brand-50 to-emerald-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-xs font-bold uppercase tracking-[0.14em] text-brand-700">
                                Total Harga
                            </p>
                            <p className="mt-0.5 text-xs text-slate-500">
                                {form.items.length} item produk &middot; tanggal {formatDate(form.tanggal)}
                            </p>
                        </div>
                        <div className="text-right">
                            {ppnPercent > 0 && (
                                <>
                                    <p className="text-xs text-slate-500">
                                        Subtotal: {formatRupiah(subtotalTotal)}
                                    </p>
                                    <p className="text-xs text-slate-500">
                                        PPN ({ppnPercent}%): {formatRupiah(ppnAmount)}
                                    </p>
                                </>
                            )}
                            <p className="text-2xl font-bold tracking-tight text-brand-800">
                                {formatRupiah(grandTotal)}
                            </p>
                        </div>
                    </div>

                    <div className="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            onClick={closeModal}
                            disabled={saving}
                            className="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50 disabled:opacity-60"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={saving || optionsLoading}
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/25 transition hover:from-brand-700 hover:to-brand-800 disabled:opacity-60"
                        >
                            {saving ? 'Menyimpan...' : editingId ? 'Simpan Perubahan' : 'Simpan Order'}
                        </button>
                    </div>
                </form>
            </Modal>

            <Modal
                open={Boolean(detail)}
                title={detail ? `Detail Order ${detail.kode_invoice}` : 'Detail Order'}
                subtitle={detail ? `Tanggal ${formatDate(detail.tanggal)}` : ''}
                onClose={() => setDetail(null)}
                maxWidth="max-w-2xl"
            >
                {detail && (
                    <>
                        <div className="grid gap-4 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:grid-cols-2">
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Customer
                                </p>
                                <p className="mt-1 text-sm font-bold text-slate-900">
                                    {detail.customer?.nama ?? '-'}
                                </p>
                                <p className="mt-0.5 text-xs text-slate-500">
                                    {detail.customer?.nohp ?? '-'} &middot; {detail.customer?.alamat ?? '-'}
                                </p>
                            </div>
                            <div className="sm:text-right">
                                <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Ekspedisi
                                </p>
                                <p className="mt-1 text-sm font-bold text-slate-900">
                                    {detail.ekspedisi?.nama_ekspedisi ?? '-'}
                                </p>
                                {detail.ekspedisi?.nohp && (
                                    <p className="mt-0.5 text-xs text-slate-500">{detail.ekspedisi.nohp}</p>
                                )}
                            </div>
                            <div className="sm:text-right">
                                <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Kode Order
                                </p>
                                <p className="mt-1 text-sm font-bold text-brand-700">{detail.kode_invoice}</p>
                                <p className="mt-0.5 text-xs text-slate-500">{formatDate(detail.tanggal)}</p>
                            </div>
                        </div>

                        <div className="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                                    <tr>
                                        <th className="px-4 py-3 font-bold">Produk</th>
                                        <th className="px-4 py-3 font-bold">Harga</th>
                                        <th className="px-4 py-3 font-bold">Qty</th>
                                        <th className="px-4 py-3 text-right font-bold">Subtotal</th>
                                        <th className="px-4 py-3 text-right font-bold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100">
                                    {(detail.items ?? []).length === 0 ? (
                                        <tr>
                                            <td colSpan={5} className="px-4 py-6 text-center text-sm text-slate-500">
                                                Belum ada item produk.
                                            </td>
                                        </tr>
                                    ) : (
                                        detail.items.map((item) => (
                                            <tr key={item.id}>
                                                <td className="px-4 py-3 font-semibold text-slate-800">
                                                    {item.nama_produk}
                                                </td>
                                                <td className="px-4 py-3 text-slate-600">{formatRupiah(item.harga)}</td>
                                                <td className="px-4 py-3 text-slate-600">{item.qty}</td>
                                                <td className="px-4 py-3 text-right font-bold text-slate-800">
                                                    {formatRupiah(item.total_harga)}
                                                </td>
                                                <td className="px-4 py-3 text-right">
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            setItemDeleteTarget({ invoiceId: detail.id, item })
                                                        }
                                                        className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-400 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                                                        title="Hapus item"
                                                        aria-label={`Hapus ${item.nama_produk}`}
                                                    >
                                                        <Icon name="trash" className="size-4" />
                                                    </button>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>

                        <div className="mt-5 grid gap-4 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:grid-cols-3">
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Status Pembayaran
                                </p>
                                <p className="mt-1 text-sm font-bold text-slate-900">
                                    {detail.status_pembayaran ?? 'Lunas'}
                                </p>
                            </div>
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Termin
                                </p>
                                <p className="mt-1 text-sm font-bold text-slate-900">{detail.termin ?? '-'}</p>
                            </div>
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Due Date
                                </p>
                                <p className="mt-1 text-sm font-bold text-slate-900">
                                    {detail.due_date ? formatDate(detail.due_date) : '-'}
                                </p>
                            </div>
                        </div>

                        <div className="mt-5 space-y-2 rounded-2xl bg-brand-50 px-5 py-4">
                            {detailPpnPercent > 0 && (
                                <>
                                    <div className="flex items-center justify-between text-sm text-slate-600">
                                        <span>Subtotal</span>
                                        <span className="font-semibold">{formatRupiah(detailSubtotal)}</span>
                                    </div>
                                    <div className="flex items-center justify-between text-sm text-slate-600">
                                        <span>PPN ({detailPpnPercent}%)</span>
                                        <span className="font-semibold">{formatRupiah(detailPpnAmount)}</span>
                                    </div>
                                </>
                            )}
                            <div className="flex items-center justify-between">
                                <span className="text-sm font-bold text-brand-800">Total Harga</span>
                                <span className="text-xl font-bold text-brand-800">
                                    {formatRupiah(detail.total_harga)}
                                </span>
                            </div>
                        </div>

                        <div className="mt-6 rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                            <p className="text-xs font-bold uppercase tracking-wider text-slate-500">
                                Cetak Dokumen
                            </p>
                            <div className="mt-3 grid gap-2.5 sm:grid-cols-3">
                                <a
                                    href={`/admin/invoices/${detail.id}/print`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-blue-600/25 transition hover:from-sky-600 hover:to-blue-700"
                                >
                                    <Icon name="printer" className="size-4" />
                                    Cetak Invoice
                                </a>
                                <a
                                    href={`/admin/invoices/${detail.id}/print-surat-jalan`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-emerald-600/25 transition hover:from-emerald-600 hover:to-teal-700"
                                >
                                    <Icon name="truck" className="size-4" />
                                    Cetak Surat Jalan
                                </a>
                                <a
                                    href={`/admin/invoices/${detail.id}/print-kedua`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-amber-600/25 transition hover:from-amber-600 hover:to-orange-700"
                                >
                                    <Icon name="printer" className="size-4" />
                                    Cetak Keduanya
                                </a>
                            </div>
                            <button
                                type="button"
                                onClick={() => setDetail(null)}
                                className="mt-3 inline-flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-100"
                            >
                                Tutup
                            </button>
                        </div>
                    </>
                )}
            </Modal>

            <ConfirmModal
                open={Boolean(itemDeleteTarget)}
                title="Hapus Item?"
                description="Item ini akan dihapus dari order dan total harga dihitung ulang."
                itemName={
                    itemDeleteTarget
                        ? `${itemDeleteTarget.item.nama_produk} — ${itemDeleteTarget.item.qty}`
                        : ''
                }
                loading={deletingItem}
                onCancel={closeItemDeleteModal}
                onConfirm={handleDeleteItem}
            />

            <ConfirmModal
                open={Boolean(deleteTarget)}
                title="Hapus Order?"
                description="Order beserta seluruh item produk di dalamnya akan dihapus permanen dari sistem."
                itemName={deleteTarget ? `${deleteTarget.kode_invoice} — ${deleteTarget.customer?.nama ?? '-'}` : ''}
                loading={deleting}
                onCancel={closeDeleteModal}
                onConfirm={handleDelete}
            />
        </>
    );
}
