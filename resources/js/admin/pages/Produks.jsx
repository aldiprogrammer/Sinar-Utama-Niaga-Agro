import { useCallback, useEffect, useState } from 'react';
import { ApiError, apiRequest, formatRupiah } from '../api';
import ConfirmModal from '../components/ConfirmModal';
import Flash from '../components/Flash';
import Icon from '../components/Icon';
import Modal from '../components/Modal';
import Pagination from '../components/Pagination';

const EMPTY_FORM = {
    kode_produk: '',
    tanggal_masuk: '',
    nama_produk: '',
    satuan: '',
    id_kategori: '',
    stok: '0',
    harga_beli: '0',
    harga_jual: '0',
};

const inputClass =
    'w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20';
const labelClass = 'mb-2 block text-sm font-semibold text-slate-800';

export default function Produks() {
    const [produks, setProduks] = useState([]);
    const [kategoris, setKategoris] = useState([]);
    const [meta, setMeta] = useState(null);
    const [loading, setLoading] = useState(true);
    const [page, setPage] = useState(1);
    const [searchInput, setSearchInput] = useState('');
    const [search, setSearch] = useState('');
    const [kategoriFilter, setKategoriFilter] = useState('');
    const [flash, setFlash] = useState(null);

    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(EMPTY_FORM);
    const [errors, setErrors] = useState({});
    const [formError, setFormError] = useState('');
    const [saving, setSaving] = useState(false);

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const loadData = useCallback(async () => {
        setLoading(true);

        try {
            const payload = await apiRequest('/produks', {
                params: { page, search, kategori: kategoriFilter },
            });

            setProduks(payload.produks.data);
            setKategoris(payload.kategoris);
            setMeta({
                current_page: payload.produks.current_page,
                last_page: payload.produks.last_page,
                total: payload.produks.total,
                from: payload.produks.from,
                to: payload.produks.to,
            });
        } catch (err) {
            setFlash({ type: 'error', message: err.message });
        } finally {
            setLoading(false);
        }
    }, [page, search, kategoriFilter]);

    useEffect(() => {
        loadData();
    }, [loadData]);

    const openCreate = async () => {
        setEditing(null);
        setErrors({});
        setFormError('');
        setForm({
            ...EMPTY_FORM,
            tanggal_masuk: new Date().toISOString().slice(0, 10),
        });

        try {
            const payload = await apiRequest('/produks/create');
            setForm({ ...EMPTY_FORM, ...payload.produk, id_kategori: String(payload.produk.id_kategori ?? '') });

            if (payload.kategoris) {
                setKategoris(payload.kategoris);
            }
        } catch {
            // Form tetap terbuka dengan nilai default jika gagal memuat saran.
        }

        setModalOpen(true);
    };

    const openEdit = (produk) => {
        setEditing(produk);
        setErrors({});
        setFormError('');
        setForm({
            kode_produk: produk.kode_produk ?? '',
            tanggal_masuk: produk.tanggal_masuk ?? '',
            nama_produk: produk.nama_produk ?? '',
            satuan: produk.satuan ?? '',
            id_kategori: String(produk.id_kategori ?? ''),
            stok: String(produk.stok ?? '0'),
            harga_beli: String(produk.harga_beli ?? '0'),
            harga_jual: String(produk.harga_jual ?? '0'),
        });
        setModalOpen(true);
    };

    const closeModal = () => {
        if (!saving) {
            setModalOpen(false);
        }
    };

    const handleChange = (event) => {
        const { name, value } = event.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (event) => {
        event.preventDefault();
        setSaving(true);
        setErrors({});
        setFormError('');

        try {
            const payload = await apiRequest(editing ? `/produks/${editing.id}` : '/produks', {
                method: editing ? 'PUT' : 'POST',
                body: form,
            });

            setModalOpen(false);
            setFlash({ type: 'success', message: payload.message });
            loadData();
        } catch (err) {
            if (err instanceof ApiError) {
                setErrors(err.errors);
                setFormError(err.errors && Object.keys(err.errors).length > 0 ? 'Periksa kembali data yang diisi.' : err.message);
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
            const payload = await apiRequest(`/produks/${deleteTarget.id}`, { method: 'DELETE' });
            setDeleteTarget(null);
            setFlash({ type: 'success', message: payload.message });

            if (produks.length === 1 && page > 1) {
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

    const submitSearch = (event) => {
        event.preventDefault();
        setPage(1);
        setSearch(searchInput.trim());
    };

    return (
        <>
            <Flash flash={flash} onClose={() => setFlash(null)} />

            <div className="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div className="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 className="text-base font-bold text-slate-900">Daftar Produk</h2>
                        <p className="mt-0.5 text-xs text-slate-500">Total {meta?.total ?? 0} produk terdaftar</p>
                    </div>

                    <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form onSubmit={submitSearch} className="flex flex-col gap-2 sm:flex-row">
                            <div className="relative">
                                <Icon
                                    name="search"
                                    className="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                                />
                                <input
                                    type="text"
                                    value={searchInput}
                                    onChange={(event) => setSearchInput(event.target.value)}
                                    placeholder="Cari nama atau kode..."
                                    className="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 sm:w-56"
                                />
                            </div>

                            <select
                                value={kategoriFilter}
                                onChange={(event) => {
                                    setPage(1);
                                    setKategoriFilter(event.target.value);
                                }}
                                className="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20"
                            >
                                <option value="">Semua Kategori</option>
                                {kategoris.map((kategori) => (
                                    <option key={kategori.id} value={kategori.id}>
                                        {kategori.kategori}
                                    </option>
                                ))}
                            </select>

                            <button
                                type="submit"
                                className="rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-brand-800"
                            >
                                Filter
                            </button>
                        </form>

                        <button
                            type="button"
                            onClick={openCreate}
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 transition hover:from-brand-700 hover:to-brand-800"
                        >
                            <Icon name="plus" className="size-4" strokeWidth={2} />
                            Tambah Produk
                        </button>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th className="px-6 py-3.5 font-bold">No</th>
                                <th className="px-6 py-3.5 font-bold">Kode Produk</th>
                                <th className="px-6 py-3.5 font-bold">Nama Produk</th>
                                <th className="px-6 py-3.5 font-bold">Kategori</th>
                                <th className="px-6 py-3.5 font-bold">Satuan</th>
                                <th className="px-6 py-3.5 font-bold">Stok</th>
                                <th className="px-6 py-3.5 font-bold">Harga Beli</th>
                                <th className="px-6 py-3.5 font-bold">Harga Jual</th>
                                <th className="px-6 py-3.5 font-bold">Tanggal Masuk</th>
                                <th className="px-6 py-3.5 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {loading ? (
                                <tr>
                                    <td colSpan={10} className="px-6 py-14 text-center text-sm text-slate-500">
                                        Memuat data...
                                    </td>
                                </tr>
                            ) : produks.length === 0 ? (
                                <tr>
                                    <td colSpan={10} className="px-6 py-14 text-center">
                                        <p className="text-sm font-semibold text-slate-600">Belum ada data produk.</p>
                                        <p className="mt-1 text-xs text-slate-400">
                                            Klik tombol &quot;Tambah Produk&quot; untuk menambahkan produk baru.
                                        </p>
                                    </td>
                                </tr>
                            ) : (
                                produks.map((produk, index) => (
                                    <tr key={produk.id} className="transition hover:bg-brand-50/40">
                                        <td className="px-6 py-4 text-slate-500">{meta.from + index}</td>
                                        <td className="px-6 py-4 font-semibold text-slate-700">{produk.kode_produk}</td>
                                        <td className="px-6 py-4 font-bold text-slate-900">{produk.nama_produk}</td>
                                        <td className="px-6 py-4">
                                            <span className="inline-flex rounded-full border border-brand-200 bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">
                                                {produk.kategori?.kategori ?? '-'}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 text-slate-600">{produk.satuan}</td>
                                        <td className="px-6 py-4">
                                            <span
                                                className={`inline-flex min-w-12 justify-center rounded-full px-2.5 py-1 text-xs font-bold ${
                                                    Number(produk.stok) <= 10
                                                        ? 'bg-red-50 text-red-600'
                                                        : 'bg-brand-50 text-brand-700'
                                                }`}
                                            >
                                                {produk.stok}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 text-slate-600">{formatRupiah(produk.harga_beli)}</td>
                                        <td className="px-6 py-4 font-bold text-brand-700">
                                            {formatRupiah(produk.harga_jual)}
                                        </td>
                                        <td className="px-6 py-4 text-slate-600">{produk.tanggal_masuk}</td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center justify-end gap-2">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(produk)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700"
                                                    title="Edit"
                                                    aria-label={`Edit ${produk.nama_produk}`}
                                                >
                                                    <Icon name="edit" className="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setDeleteTarget(produk)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                                                    title="Hapus"
                                                    aria-label={`Hapus ${produk.nama_produk}`}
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
                title={editing ? 'Edit Produk' : 'Tambah Produk'}
                subtitle={editing ? `Perbarui data produk ${editing.nama_produk}` : 'Lengkapi data produk baru'}
                onClose={closeModal}
            >
                <form onSubmit={handleSubmit}>
                    {formError && (
                        <div className="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                            {formError}
                        </div>
                    )}

                    <div className="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label htmlFor="kode_produk" className={labelClass}>
                                Kode Produk
                            </label>
                            <input
                                id="kode_produk"
                                name="kode_produk"
                                type="text"
                                value={form.kode_produk}
                                onChange={handleChange}
                                maxLength={30}
                                required
                                className={inputClass}
                            />
                            {errors.kode_produk && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.kode_produk[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="tanggal_masuk" className={labelClass}>
                                Tanggal Masuk
                            </label>
                            <input
                                id="tanggal_masuk"
                                name="tanggal_masuk"
                                type="date"
                                value={form.tanggal_masuk}
                                onChange={handleChange}
                                required
                                className={inputClass}
                            />
                            {errors.tanggal_masuk && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.tanggal_masuk[0]}</p>
                            )}
                        </div>

                        <div className="sm:col-span-2">
                            <label htmlFor="nama_produk" className={labelClass}>
                                Nama Produk
                            </label>
                            <input
                                id="nama_produk"
                                name="nama_produk"
                                type="text"
                                value={form.nama_produk}
                                onChange={handleChange}
                                maxLength={50}
                                required
                                className={inputClass}
                            />
                            {errors.nama_produk && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.nama_produk[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="id_kategori" className={labelClass}>
                                Kategori
                            </label>
                            <select
                                id="id_kategori"
                                name="id_kategori"
                                value={form.id_kategori}
                                onChange={handleChange}
                                required
                                className={inputClass}
                            >
                                <option value="">Pilih kategori</option>
                                {kategoris.map((kategori) => (
                                    <option key={kategori.id} value={String(kategori.id)}>
                                        {kategori.kategori}
                                    </option>
                                ))}
                            </select>
                            {errors.id_kategori && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.id_kategori[0]}</p>
                            )}
                            {kategoris.length === 0 && (
                                <p className="mt-2 text-xs text-amber-600">
                                    Belum ada kategori. Tambahkan kategori terlebih dahulu.
                                </p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="satuan" className={labelClass}>
                                Satuan
                            </label>
                            <input
                                id="satuan"
                                name="satuan"
                                type="text"
                                value={form.satuan}
                                onChange={handleChange}
                                maxLength={30}
                                placeholder="Contoh: Botol, Kg, Liter"
                                required
                                className={inputClass}
                            />
                            {errors.satuan && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.satuan[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="stok" className={labelClass}>
                                Stok
                            </label>
                            <input
                                id="stok"
                                name="stok"
                                type="number"
                                min="0"
                                value={form.stok}
                                onChange={handleChange}
                                required
                                className={inputClass}
                            />
                            {errors.stok && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.stok[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="harga_beli" className={labelClass}>
                                Harga Beli (Rp)
                            </label>
                            <input
                                id="harga_beli"
                                name="harga_beli"
                                type="number"
                                min="0"
                                value={form.harga_beli}
                                onChange={handleChange}
                                required
                                className={inputClass}
                            />
                            {errors.harga_beli && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.harga_beli[0]}</p>
                            )}
                        </div>

                        <div className="sm:col-span-2 sm:max-w-xs">
                            <label htmlFor="harga_jual" className={labelClass}>
                                Harga Jual (Rp)
                            </label>
                            <input
                                id="harga_jual"
                                name="harga_jual"
                                type="number"
                                min="0"
                                value={form.harga_jual}
                                onChange={handleChange}
                                required
                                className={inputClass}
                            />
                            {errors.harga_jual && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.harga_jual[0]}</p>
                            )}
                        </div>
                    </div>

                    <div className="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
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
                            disabled={saving}
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/25 transition hover:from-brand-700 hover:to-brand-800 disabled:opacity-60"
                        >
                            {saving ? 'Menyimpan...' : editing ? 'Simpan Perubahan' : 'Simpan Produk'}
                        </button>
                    </div>
                </form>
            </Modal>

            <ConfirmModal
                open={Boolean(deleteTarget)}
                title="Hapus Produk?"
                description="Produk yang dihapus tidak dapat dikembalikan. Data produk akan dihapus permanen dari sistem."
                itemName={deleteTarget ? `${deleteTarget.nama_produk} — ${deleteTarget.kode_produk}` : ''}
                loading={deleting}
                onCancel={closeDeleteModal}
                onConfirm={handleDelete}
            />
        </>
    );
}
