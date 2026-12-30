import { useCallback, useEffect, useState } from 'react';
import { ApiError, apiRequest } from '../api';
import ConfirmModal from '../components/ConfirmModal';
import Flash from '../components/Flash';
import Icon from '../components/Icon';
import Modal from '../components/Modal';
import Pagination from '../components/Pagination';

const EMPTY_FORM = { kode_pegawai: '', nama: '', id_jabatan: '' };

const inputClass =
    'w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20';
const labelClass = 'mb-2 block text-sm font-semibold text-slate-800';

function formatDate(value) {
    if (!value) {
        return '-';
    }

    return new Date(value).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
}

export default function Pegawais() {
    const [pegawais, setPegawais] = useState([]);
    const [meta, setMeta] = useState(null);
    const [loading, setLoading] = useState(true);
    const [page, setPage] = useState(1);
    const [searchInput, setSearchInput] = useState('');
    const [search, setSearch] = useState('');
    const [flash, setFlash] = useState(null);

    const [jabatans, setJabatans] = useState([]);
    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(EMPTY_FORM);
    const [optionsLoading, setOptionsLoading] = useState(false);
    const [errors, setErrors] = useState({});
    const [formError, setFormError] = useState('');
    const [saving, setSaving] = useState(false);

    const [deleteTarget, setDeleteTarget] = useState(null);
    const [deleting, setDeleting] = useState(false);

    const loadData = useCallback(async () => {
        setLoading(true);

        try {
            const payload = await apiRequest('/pegawais', { params: { page, search } });

            setPegawais(payload.pegawais.data);
            setMeta({
                current_page: payload.pegawais.current_page,
                last_page: payload.pegawais.last_page,
                total: payload.pegawais.total,
                from: payload.pegawais.from,
                to: payload.pegawais.to,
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

    const openCreate = async () => {
        setEditing(null);
        setForm(EMPTY_FORM);
        setErrors({});
        setFormError('');
        setModalOpen(true);
        setOptionsLoading(true);

        try {
            const payload = await apiRequest('/pegawais/create');

            setJabatans(payload.jabatans ?? []);
            setForm({
                kode_pegawai: payload.pegawai?.kode_pegawai ?? '',
                nama: '',
                id_jabatan: '',
            });
        } catch (err) {
            setFormError(err.message);
        } finally {
            setOptionsLoading(false);
        }
    };

    const openEdit = async (pegawai) => {
        setEditing(pegawai);
        setForm({
            kode_pegawai: pegawai.kode_pegawai ?? '',
            nama: pegawai.nama ?? '',
            id_jabatan: String(pegawai.id_jabatan ?? ''),
        });
        setErrors({});
        setFormError('');
        setModalOpen(true);
        setOptionsLoading(true);

        try {
            const payload = await apiRequest(`/pegawais/${pegawai.id}/edit`);
            setJabatans(payload.jabatans ?? []);
        } catch (err) {
            setFormError(err.message);
        } finally {
            setOptionsLoading(false);
        }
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
            const payload = await apiRequest(editing ? `/pegawais/${editing.id}` : '/pegawais', {
                method: editing ? 'PUT' : 'POST',
                body: form,
            });

            setModalOpen(false);
            setFlash({ type: 'success', message: payload.message });
            loadData();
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
            const payload = await apiRequest(`/pegawais/${deleteTarget.id}`, { method: 'DELETE' });
            setDeleteTarget(null);
            setFlash({ type: 'success', message: payload.message });

            if (pegawais.length === 1 && page > 1) {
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
                <div className="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 className="text-base font-bold text-slate-900">Daftar Pegawai</h2>
                        <p className="mt-0.5 text-xs text-slate-500">Total {meta?.total ?? 0} pegawai terdaftar</p>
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
                                    placeholder="Cari kode, nama, atau jabatan..."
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
                            Tambah Pegawai
                        </button>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th className="px-6 py-3.5 font-bold">No</th>
                                <th className="px-6 py-3.5 font-bold">Kode</th>
                                <th className="px-6 py-3.5 font-bold">Nama</th>
                                <th className="px-6 py-3.5 font-bold">Jabatan</th>
                                <th className="px-6 py-3.5 font-bold">Terdaftar</th>
                                <th className="px-6 py-3.5 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {loading ? (
                                <tr>
                                    <td colSpan={6} className="px-6 py-14 text-center text-sm text-slate-500">
                                        Memuat data...
                                    </td>
                                </tr>
                            ) : pegawais.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="px-6 py-14 text-center">
                                        <p className="text-sm font-semibold text-slate-600">Belum ada data pegawai.</p>
                                        <p className="mt-1 text-xs text-slate-400">
                                            Klik tombol &quot;Tambah Pegawai&quot; untuk menambahkan pegawai baru.
                                        </p>
                                    </td>
                                </tr>
                            ) : (
                                pegawais.map((pegawai, index) => (
                                    <tr key={pegawai.id} className="transition hover:bg-brand-50/40">
                                        <td className="px-6 py-4 text-slate-500">{meta.from + index}</td>
                                        <td className="px-6 py-4 font-semibold text-slate-600">{pegawai.kode_pegawai}</td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center gap-3">
                                                <span className="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">
                                                    {(pegawai.nama ?? '?').charAt(0).toUpperCase()}
                                                </span>
                                                <span className="font-bold text-slate-900">{pegawai.nama}</span>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                                                {pegawai.jabatan?.jabatan ?? '-'}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 text-slate-600">{formatDate(pegawai.created_at)}</td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center justify-end gap-2">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(pegawai)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700"
                                                    title="Edit"
                                                    aria-label={`Edit ${pegawai.nama}`}
                                                >
                                                    <Icon name="edit" className="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setDeleteTarget(pegawai)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                                                    title="Hapus"
                                                    aria-label={`Hapus ${pegawai.nama}`}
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
                title={editing ? 'Edit Pegawai' : 'Tambah Pegawai'}
                subtitle={editing ? `Perbarui data pegawai ${editing.nama}` : 'Lengkapi data pegawai baru'}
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
                            <label htmlFor="kode_pegawai" className={labelClass}>
                                Kode Pegawai
                            </label>
                            <input
                                id="kode_pegawai"
                                name="kode_pegawai"
                                type="text"
                                value={form.kode_pegawai}
                                onChange={handleChange}
                                maxLength={30}
                                required
                                className={inputClass}
                            />
                            {errors.kode_pegawai && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.kode_pegawai[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="nama" className={labelClass}>
                                Nama Pegawai
                            </label>
                            <input
                                id="nama"
                                name="nama"
                                type="text"
                                value={form.nama}
                                onChange={handleChange}
                                maxLength={50}
                                required
                                autoFocus
                                placeholder="Contoh: Budi Santoso"
                                className={inputClass}
                            />
                            {errors.nama && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.nama[0]}</p>
                            )}
                        </div>

                        <div className="sm:col-span-2">
                            <label htmlFor="id_jabatan" className={labelClass}>
                                Jabatan
                            </label>
                            <select
                                id="id_jabatan"
                                name="id_jabatan"
                                value={form.id_jabatan}
                                onChange={handleChange}
                                required
                                disabled={optionsLoading}
                                className={inputClass}
                            >
                                <option value="">Pilih jabatan</option>
                                {jabatans.map((jabatan) => (
                                    <option key={jabatan.id} value={String(jabatan.id)}>
                                        {jabatan.jabatan}
                                    </option>
                                ))}
                            </select>
                            {errors.id_jabatan && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.id_jabatan[0]}</p>
                            )}
                            {!optionsLoading && jabatans.length === 0 && (
                                <p className="mt-2 text-xs text-amber-600">
                                    Belum ada jabatan. Tambahkan jabatan terlebih dahulu.
                                </p>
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
                            disabled={saving || optionsLoading}
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/25 transition hover:from-brand-700 hover:to-brand-800 disabled:opacity-60"
                        >
                            {saving ? 'Menyimpan...' : editing ? 'Simpan Perubahan' : 'Simpan Pegawai'}
                        </button>
                    </div>
                </form>
            </Modal>

            <ConfirmModal
                open={Boolean(deleteTarget)}
                title="Hapus Pegawai?"
                description="Pegawai yang dihapus tidak dapat dikembalikan. Data pegawai akan dihapus permanen dari sistem."
                itemName={deleteTarget ? `${deleteTarget.kode_pegawai} — ${deleteTarget.nama}` : ''}
                loading={deleting}
                onCancel={closeDeleteModal}
                onConfirm={handleDelete}
            />
        </>
    );
}
