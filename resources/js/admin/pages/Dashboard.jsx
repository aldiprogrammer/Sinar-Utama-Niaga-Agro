import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { apiRequest, formatNumber, formatRupiah } from '../api';
import Icon from '../components/Icon';

const STAT_CARDS = [
    {
        key: 'total_produk',
        label: 'Total Produk',
        gradient: 'from-brand-600 to-brand-700',
        icon: 'box',
        description: (stats) => `${formatNumber(stats.total_stok)} total stok tersedia`,
    },
    {
        key: 'total_kategori',
        label: 'Kategori Produk',
        gradient: 'from-brand-500 to-emerald-600',
        icon: 'tag',
        description: () => 'Kategori aktif terdaftar',
    },
    {
        key: 'total_customer',
        label: 'Customer',
        gradient: 'from-sun-400 to-amber-500',
        icon: 'users',
        iconClass: 'text-brand-950',
        description: () => 'Customer terdaftar',
    },
    {
        key: 'total_invoice',
        label: 'Total Invoice',
        gradient: 'from-brand-800 to-brand-600',
        icon: 'money',
        description: (stats) => `${formatRupiah(stats.nilai_stok)} nilai stok`,
    },
];

export default function Dashboard() {
    const [data, setData] = useState(null);
    const [error, setError] = useState('');

    useEffect(() => {
        let active = true;

        apiRequest('/dashboard')
            .then((payload) => {
                if (active) {
                    setData(payload);
                }
            })
            .catch((err) => {
                if (active) {
                    setError(err.message);
                }
            });

        return () => {
            active = false;
        };
    }, []);

    if (error) {
        return (
            <div className="rounded-3xl border border-red-200 bg-red-50 px-6 py-10 text-center text-sm font-medium text-red-700">
                {error}
            </div>
        );
    }

    if (!data) {
        return (
            <div className="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                {Array.from({ length: 4 }).map((_, index) => (
                    <div key={index} className="h-36 animate-pulse rounded-3xl border border-slate-200/80 bg-white" />
                ))}
            </div>
        );
    }

    const { stats, produk_terbaru: produkTerbaru, produk_stok_rendah: produkStokRendah, customer_terbaru: customerTerbaru } = data;

    return (
        <>
            <div className="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                {STAT_CARDS.map((card) => (
                    <div
                        key={card.key}
                        className="group relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-900/5"
                    >
                        <div className="pointer-events-none absolute -right-8 -top-8 size-28 rounded-full bg-brand-50 transition group-hover:bg-brand-100" />
                        <div className="relative flex items-start justify-between gap-4">
                            <div>
                                <p className="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">
                                    {card.label}
                                </p>
                                <p className="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                                    {formatNumber(stats[card.key])}
                                </p>
                            </div>
                            <span
                                className={`flex size-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br ${card.gradient} ${card.iconClass ?? 'text-white'} shadow-lg shadow-brand-900/15`}
                            >
                                <Icon name={card.icon} className="size-6" />
                            </span>
                        </div>
                        <p className="relative mt-4 text-xs font-medium text-slate-500">
                            {card.description(stats)}
                        </p>
                    </div>
                ))}
            </div>

            <div className="mt-6 grid gap-6 xl:grid-cols-3">
                <div className="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm xl:col-span-2">
                    <div className="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-5">
                        <div>
                            <h2 className="text-base font-bold text-slate-900">Produk Terbaru</h2>
                            <p className="mt-0.5 text-xs text-slate-500">5 produk yang terakhir ditambahkan</p>
                        </div>
                        <Link
                            to="/produks"
                            className="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-brand-50 px-4 py-2 text-xs font-bold text-brand-700 transition hover:bg-brand-100"
                        >
                            Lihat Semua
                        </Link>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th className="px-6 py-3.5 font-bold">Produk</th>
                                    <th className="px-6 py-3.5 font-bold">Kategori</th>
                                    <th className="px-6 py-3.5 font-bold">Stok</th>
                                    <th className="px-6 py-3.5 text-right font-bold">Harga Jual</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {produkTerbaru.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="px-6 py-10 text-center text-sm text-slate-500">
                                            Belum ada data produk.
                                        </td>
                                    </tr>
                                ) : (
                                    produkTerbaru.map((produk) => (
                                        <tr key={produk.id} className="transition hover:bg-brand-50/40">
                                            <td className="px-6 py-4">
                                                <p className="font-bold text-slate-900">{produk.nama_produk}</p>
                                                <p className="mt-0.5 text-xs text-slate-500">
                                                    {produk.kode_produk} &middot; {produk.satuan}
                                                </p>
                                            </td>
                                            <td className="px-6 py-4">
                                                <span className="inline-flex rounded-full border border-brand-200 bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">
                                                    {produk.kategori?.kategori ?? '-'}
                                                </span>
                                            </td>
                                            <td
                                                className={`px-6 py-4 font-semibold ${
                                                    Number(produk.stok) <= 10 ? 'text-red-600' : 'text-slate-700'
                                                }`}
                                            >
                                                {produk.stok}
                                            </td>
                                            <td className="px-6 py-4 text-right font-bold text-brand-700">
                                                {formatRupiah(produk.harga_jual)}
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                <div className="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div className="flex items-center justify-between gap-4">
                        <div>
                            <h2 className="text-base font-bold text-slate-900">Stok Menipis</h2>
                            <p className="mt-0.5 text-xs text-slate-500">Produk dengan stok &le; 10</p>
                        </div>
                        <span className="flex size-10 items-center justify-center rounded-2xl bg-sun-50 text-sun-600">
                            <Icon name="warning" className="size-5" />
                        </span>
                    </div>

                    <ul className="mt-5 space-y-3">
                        {produkStokRendah.length === 0 ? (
                            <li className="rounded-2xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">
                                Semua stok produk aman.
                            </li>
                        ) : (
                            produkStokRendah.map((produk) => (
                                <li
                                    key={produk.id}
                                    className="flex items-center justify-between gap-3 rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-3"
                                >
                                    <div className="min-w-0">
                                        <p className="truncate text-sm font-bold text-slate-900">
                                            {produk.nama_produk}
                                        </p>
                                        <p className="truncate text-xs text-slate-500">{produk.kode_produk}</p>
                                    </div>
                                    <span className="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-600">
                                        {produk.stok} {produk.satuan}
                                    </span>
                                </li>
                            ))
                        )}
                    </ul>

                    <div className="mt-6 border-t border-slate-100 pt-5">
                        <h3 className="text-sm font-bold text-slate-900">Customer Terbaru</h3>
                        <ul className="mt-3 space-y-2.5">
                            {customerTerbaru.length === 0 ? (
                                <li className="text-sm text-slate-500">Belum ada customer.</li>
                            ) : (
                                customerTerbaru.map((customer) => (
                                    <li key={customer.id} className="flex items-center gap-3">
                                        <span className="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">
                                            {customer.nama.charAt(0).toUpperCase()}
                                        </span>
                                        <div className="min-w-0">
                                            <p className="truncate text-sm font-semibold text-slate-800">
                                                {customer.nama}
                                            </p>
                                            <p className="truncate text-xs text-slate-500">
                                                {customer.nohp} &middot; {customer.alamat}
                                            </p>
                                        </div>
                                    </li>
                                ))
                            )}
                        </ul>
                    </div>
                </div>
            </div>
        </>
    );
}
