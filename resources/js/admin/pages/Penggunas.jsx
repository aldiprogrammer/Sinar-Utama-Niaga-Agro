import { useCallback, useEffect, useState } from 'react';
import { ApiError, apiRequest } from '../api';
import ConfirmModal from '../components/ConfirmModal';
import Flash from '../components/Flash';
import Icon from '../components/Icon';
import Modal from '../components/Modal';
import Pagination from '../components/Pagination';

const DEFAULT_ROLES = {
    admin: 'Admin',
    super_admin: 'Super Admin',
};

const DEFAULT_PERMISSIONS = {
    dashboard: 'Dashboard',
    produks: 'Produk',
    kategoris: 'Kategori Produk',
    ekspedisis: 'Ekspedisi',
    jabatans: 'Jabatan',
    pegawais: 'Pegawai',
    customers: 'Customer',
    invoices: 'Order',
    penggunas: 'Pengguna',
};

const EMPTY_FORM = {
    username: '',
    role: 'admin',
    password: '',
    permissions: [],
};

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

export default function Penggunas() {
    const [users, setUsers] = useState([]);
    const [meta, setMeta] = useState(null);
    const [loading, setLoading] = useState(true);
    const [page, setPage] = useState(1);
    const [searchInput, setSearchInput] = useState('');
    const [search, setSearch] = useState('');
    const [flash, setFlash] = useState(null);

    const [roles, setRoles] = useState(DEFAULT_ROLES);
    const [permissionOptions, setPermissionOptions] = useState(DEFAULT_PERMISSIONS);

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
            const payload = await apiRequest('/penggunas', { params: { page, search } });

            setUsers(payload.users.data);
            setMeta({
                current_page: payload.users.current_page,
                last_page: payload.users.last_page,
                total: payload.users.total,
                from: payload.users.from,
                to: payload.users.to,
            });

            if (payload.roles) {
                setRoles(payload.roles);
            }
            if (payload.permissions) {
                setPermissionOptions(payload.permissions);
            }
        } catch (err) {
            setFlash({ type: 'error', message: err.message });
        } finally {
            setLoading(false);
        }
    }, [page, search]);

    useEffect(() => {
        loadData();
    }, [loadData]);

    const openCreate = () => {
        setEditing(null);
        setForm(EMPTY_FORM);
        setErrors({});
        setFormError('');
        setModalOpen(true);
    };

    const openEdit = async (user) => {
        setEditing(user);
        setForm({
            username: user.username ?? '',
            role: user.role ?? 'admin',
            password: '',
            permissions: Array.isArray(user.permissions) ? user.permissions : [],
        });
        setErrors({});
        setFormError('');
        setModalOpen(true);

        try {
            const payload = await apiRequest(`/penggunas/${user.id}/edit`);

            if (payload.roles) {
                setRoles(payload.roles);
            }
            if (payload.permissions) {
                setPermissionOptions(payload.permissions);
            }
        } catch (err) {
            setFormError(err.message);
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

    const togglePermission = (key) => {
        setForm((prev) => ({
            ...prev,
            permissions: prev.permissions.includes(key)
                ? prev.permissions.filter((permission) => permission !== key)
                : [...prev.permissions, key],
        }));
    };

    const allPermissionsChecked = Object.keys(permissionOptions).every((key) =>
        form.permissions.includes(key),
    );

    const toggleAllPermissions = () => {
        setForm((prev) => ({
            ...prev,
            permissions: allPermissionsChecked ? [] : Object.keys(permissionOptions),
        }));
    };

    const handleSubmit = async (event) => {
        event.preventDefault();
        setSaving(true);
        setErrors({});
        setFormError('');

        try {
            const payload = await apiRequest(editing ? `/penggunas/${editing.id}` : '/penggunas', {
                method: editing ? 'PUT' : 'POST',
                body: {
                    username: form.username.trim(),
                    role: form.role,
                    permissions: form.permissions,
                    password: form.password === '' ? null : form.password,
                },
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
            const payload = await apiRequest(`/penggunas/${deleteTarget.id}`, { method: 'DELETE' });
            setDeleteTarget(null);
            setFlash({ type: 'success', message: payload.message });

            if (users.length === 1 && page > 1) {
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
                        <h2 className="text-base font-bold text-slate-900">Daftar Pengguna</h2>
                        <p className="mt-0.5 text-xs text-slate-500">Total {meta?.total ?? 0} pengguna terdaftar</p>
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
                                    placeholder="Cari username..."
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
                            Tambah Pengguna
                        </button>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th className="px-6 py-3.5 font-bold">No</th>
                                <th className="px-6 py-3.5 font-bold">Username</th>
                                <th className="px-6 py-3.5 font-bold">Role</th>
                                <th className="px-6 py-3.5 font-bold">Hak Akses</th>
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
                            ) : users.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="px-6 py-14 text-center">
                                        <p className="text-sm font-semibold text-slate-600">Belum ada data pengguna.</p>
                                        <p className="mt-1 text-xs text-slate-400">
                                            Klik tombol &quot;Tambah Pengguna&quot; untuk menambahkan pengguna baru.
                                        </p>
                                    </td>
                                </tr>
                            ) : (
                                users.map((user, index) => (
                                    <tr key={user.id} className="transition hover:bg-brand-50/40">
                                        <td className="px-6 py-4 text-slate-500">{meta.from + index}</td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center gap-3">
                                                <span className="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">
                                                    {(user.username ?? '?').charAt(0).toUpperCase()}
                                                </span>
                                                <p className="font-bold text-slate-900">{user.username}</p>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4">
                                            <span
                                                className={`inline-flex rounded-full px-3 py-1 text-xs font-bold ${
                                                    user.role === 'super_admin'
                                                        ? 'bg-purple-100 text-purple-700'
                                                        : 'bg-brand-100 text-brand-700'
                                                }`}
                                            >
                                                {roles[user.role] ?? user.role}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4">
                                            {Array.isArray(user.permissions) && user.permissions.length > 0 ? (
                                                <div className="flex flex-wrap gap-1.5">
                                                    {user.permissions.map((permission) => (
                                                        <span
                                                            key={permission}
                                                            className="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600"
                                                        >
                                                            {permissionOptions[permission] ?? permission}
                                                        </span>
                                                    ))}
                                                </div>
                                            ) : (
                                                <span className="text-xs text-slate-400">Belum ada akses</span>
                                            )}
                                        </td>
                                        <td className="px-6 py-4 text-slate-600">{formatDate(user.created_at)}</td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center justify-end gap-2">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(user)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700"
                                                    title="Edit"
                                                    aria-label={`Edit ${user.username}`}
                                                >
                                                    <Icon name="edit" className="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setDeleteTarget(user)}
                                                    className="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                                                    title="Hapus"
                                                    aria-label={`Hapus ${user.username}`}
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
                title={editing ? 'Edit Pengguna' : 'Tambah Pengguna'}
                subtitle={
                    editing
                        ? `Perbarui data pengguna ${editing.username}`
                        : 'Lengkapi data pengguna dan hak aksesnya'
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
                            <label htmlFor="username" className={labelClass}>
                                Username
                            </label>
                            <input
                                id="username"
                                name="username"
                                type="text"
                                value={form.username}
                                onChange={handleChange}
                                maxLength={100}
                                required
                                autoFocus
                                className={inputClass}
                            />
                            {errors.username && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.username[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="role" className={labelClass}>
                                Role
                            </label>
                            <select
                                id="role"
                                name="role"
                                value={form.role}
                                onChange={handleChange}
                                required
                                className={inputClass}
                            >
                                {Object.entries(roles).map(([value, label]) => (
                                    <option key={value} value={value}>
                                        {label}
                                    </option>
                                ))}
                            </select>
                            {errors.role && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.role[0]}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="password" className={labelClass}>
                                Password
                            </label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                value={form.password}
                                onChange={handleChange}
                                minLength={6}
                                required={!editing}
                                placeholder={editing ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter'}
                                autoComplete="new-password"
                                className={inputClass}
                            />
                            {editing && !errors.password && (
                                <p className="mt-1.5 text-xs text-slate-500">
                                    Biarkan kosong jika tidak ingin mengubah password.
                                </p>
                            )}
                            {errors.password && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.password[0]}</p>
                            )}
                        </div>

                        <div className="sm:col-span-2">
                            <div className="mb-2 flex items-center justify-between gap-4">
                                <span className="text-sm font-semibold text-slate-800">Hak Akses</span>
                                <button
                                    type="button"
                                    onClick={toggleAllPermissions}
                                    className="text-xs font-bold text-brand-700 transition hover:text-brand-800"
                                >
                                    {allPermissionsChecked ? 'Kosongkan Semua' : 'Centang Semua'}
                                </button>
                            </div>
                            <div className="grid gap-2 sm:grid-cols-2">
                                {Object.entries(permissionOptions).map(([key, label]) => (
                                    <label
                                        key={key}
                                        className="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-white has-[:checked]:border-brand-300 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700"
                                    >
                                        <input
                                            type="checkbox"
                                            checked={form.permissions.includes(key)}
                                            onChange={() => togglePermission(key)}
                                            className="size-4 accent-brand-600"
                                        />
                                        {label}
                                    </label>
                                ))}
                            </div>
                            {errors.permissions && (
                                <p className="mt-1.5 text-xs font-medium text-red-600">{errors.permissions[0]}</p>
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
                            {saving ? 'Menyimpan...' : editing ? 'Simpan Perubahan' : 'Simpan Pengguna'}
                        </button>
                    </div>
                </form>
            </Modal>

            <ConfirmModal
                open={Boolean(deleteTarget)}
                title="Hapus Pengguna?"
                description="Pengguna yang dihapus tidak dapat dikembalikan. Data pengguna akan dihapus permanen dari sistem."
                itemName={deleteTarget ? deleteTarget.username : ''}
                loading={deleting}
                onCancel={closeDeleteModal}
                onConfirm={handleDelete}
            />
        </>
    );
}
