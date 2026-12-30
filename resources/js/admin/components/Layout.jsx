import { useEffect, useState } from 'react';
import { Link, NavLink, Outlet, useLocation } from 'react-router-dom';
import Icon from './Icon';

const MENUS = [
    { to: '/', label: 'Dashboard', icon: 'dashboard', end: true },
    { to: '/produks', label: 'Produk', icon: 'box' },
    { to: '/kategoris', label: 'Kategori Produk', icon: 'tag' },
    { to: '/ekspedisis', label: 'Ekspedisi', icon: 'truck' },
    { to: '/jabatans', label: 'Jabatan', icon: 'briefcase' },
    { to: '/pegawais', label: 'Pegawai', icon: 'user' },
    { to: '/customers', label: 'Customer', icon: 'users' },
    { to: '/invoices', label: 'Order', icon: 'receipt' },
    { to: '/penggunas', label: 'Pengguna', icon: 'user' },
];

function getPageMeta(pathname) {
    if (pathname.startsWith('/produks')) {
        return { title: 'Produk', subtitle: 'Kelola data master produk' };
    }
    if (pathname.startsWith('/kategoris')) {
        return { title: 'Kategori Produk', subtitle: 'Kelola kategori produk' };
    }
    if (pathname.startsWith('/ekspedisis')) {
        return { title: 'Ekspedisi', subtitle: 'Kelola data ekspedisi pengiriman' };
    }
    if (pathname.startsWith('/jabatans')) {
        return { title: 'Jabatan', subtitle: 'Kelola data master jabatan' };
    }
    if (pathname.startsWith('/pegawais')) {
        return { title: 'Pegawai', subtitle: 'Kelola data pegawai' };
    }
    if (pathname.startsWith('/customers')) {
        return { title: 'Customer', subtitle: 'Kelola data customer' };
    }
    if (pathname.startsWith('/invoices')) {
        return { title: 'Order', subtitle: 'Kelola transaksi penjualan' };
    }
    if (pathname.startsWith('/penggunas')) {
        return { title: 'Pengguna', subtitle: 'Kelola pengguna admin, role, dan hak akses' };
    }
    return { title: 'Dashboard', subtitle: 'Ringkasan data Sinar Utama Niaga Agro' };
}

const ROLE_LABELS = {
    admin: 'Admin',
    super_admin: 'Super Admin',
};

export default function Layout() {
    const location = useLocation();
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const { title, subtitle } = getPageMeta(location.pathname);
    const currentUser = window.__ADMIN_USER__ ?? null;
    const username = currentUser?.username ?? 'Admin';
    const roleLabel = ROLE_LABELS[currentUser?.role] ?? 'Admin';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    useEffect(() => {
        setSidebarOpen(false);
    }, [location.pathname]);

    return (
        <div className="flex min-h-screen bg-slate-50 font-sans text-slate-800">
            {sidebarOpen && (
                <div
                    className="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-sm lg:hidden"
                    onClick={() => setSidebarOpen(false)}
                    aria-hidden="true"
                />
            )}

            <aside
                className={`fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-brand-950 text-brand-100 transition-transform duration-300 lg:translate-x-0 ${
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                }`}
            >
                <div className="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-6">
                    <Link to="/" className="flex items-center gap-3">
                        <span className="inline-flex rounded-xl bg-white p-1.5 shadow-lg shadow-black/20">
                            <img
                                src="/images/logo.png"
                                alt="Logo Sinar Utama Niaga Agro"
                                className="h-9 w-auto object-contain"
                            />
                        </span>
                    </Link>
                    <button
                        type="button"
                        onClick={() => setSidebarOpen(false)}
                        className="inline-flex size-9 items-center justify-center rounded-lg text-brand-200 transition hover:bg-white/10 hover:text-white lg:hidden"
                        aria-label="Tutup menu"
                    >
                        <Icon name="close" className="size-5" />
                    </button>
                </div>

                <div className="flex-1 overflow-y-auto px-4 py-6">
                    <p className="px-3 text-[11px] font-bold uppercase tracking-[0.16em] text-brand-400">
                        Menu Utama
                    </p>

                    <nav className="mt-3 flex flex-col gap-1.5" aria-label="Navigasi admin">
                        {MENUS.map((menu) => (
                            <NavLink
                                key={menu.to}
                                to={menu.to}
                                end={menu.end}
                                className={({ isActive }) =>
                                    `group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition ${
                                        isActive
                                            ? 'bg-gradient-to-r from-brand-600 to-brand-700 text-white shadow-lg shadow-brand-900/30'
                                            : 'text-brand-200/80 hover:bg-white/10 hover:text-white'
                                    }`
                                }
                            >
                                {({ isActive }) => (
                                    <>
                                        <span
                                            className={`flex size-9 items-center justify-center rounded-lg ${
                                                isActive
                                                    ? 'bg-white/15 text-sun-300'
                                                    : 'bg-white/5 text-brand-300 group-hover:text-sun-300'
                                            }`}
                                        >
                                            <Icon name={menu.icon} className="size-5" />
                                        </span>
                                        {menu.label}
                                        {isActive && <span className="ml-auto size-1.5 rounded-full bg-sun-300" />}
                                    </>
                                )}
                            </NavLink>
                        ))}
                    </nav>

                    <div className="mt-8 rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p className="text-sm font-bold text-white">Butuh bantuan?</p>
                        <p className="mt-1 text-xs leading-relaxed text-brand-200/80">
                            Kelola data master produk, kategori, dan customer Sinar Utama Niaga Agro di satu tempat.
                        </p>
                    </div>
                </div>

                <div className="border-t border-white/10 p-4">
                    <a
                        href="/"
                        className="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-brand-200 transition hover:bg-white/10 hover:text-white"
                    >
                        <Icon name="home" className="size-5" />
                        Lihat Website
                    </a>
                </div>
            </aside>

            <div className="flex min-w-0 flex-1 flex-col lg:pl-72">
                <header className="sticky top-0 z-20 flex h-20 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-md sm:px-6 lg:px-8">
                    <div className="flex items-center gap-3">
                        <button
                            type="button"
                            onClick={() => setSidebarOpen(true)}
                            className="inline-flex size-11 items-center justify-center rounded-xl border border-slate-200 text-slate-700 transition hover:bg-slate-50 lg:hidden"
                            aria-label="Buka menu"
                        >
                            <Icon name="menu" className="size-5" strokeWidth={2} />
                        </button>
                        <div>
                            <h1 className="text-lg font-bold tracking-tight text-slate-900 sm:text-xl">{title}</h1>
                            <p className="text-xs font-medium text-slate-500">{subtitle}</p>
                        </div>
                    </div>

                    <div className="flex items-center gap-3">
                        <div className="hidden text-right sm:block">
                            <p className="text-sm font-bold text-slate-900">{username}</p>
                            <p className="text-xs font-medium text-slate-500">{roleLabel}</p>
                        </div>
                        <span className="flex size-10 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700 shadow-sm ring-2 ring-white">
                            {username.charAt(0).toUpperCase()}
                        </span>
                        <form method="POST" action="/admin/logout">
                            <input type="hidden" name="_token" value={csrfToken} />
                            <button
                                type="submit"
                                className="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                title="Keluar"
                                aria-label="Keluar"
                            >
                                <Icon name="logout" className="size-4" />
                                <span className="hidden md:inline">Keluar</span>
                            </button>
                        </form>
                    </div>
                </header>

                <main className="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    <Outlet />
                </main>

                <footer className="border-t border-slate-200/80 px-4 py-5 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
                    &copy; {new Date().getFullYear()} Sinar Utama Niaga Agro — Admin Panel
                </footer>
            </div>
        </div>
    );
}
