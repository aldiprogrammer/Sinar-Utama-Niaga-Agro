import { BrowserRouter, Route, Routes } from 'react-router-dom';
import Layout from './components/Layout';
import Customers from './pages/Customers';
import Dashboard from './pages/Dashboard';
import Ekspedisis from './pages/Ekspedisis';
import Invoices from './pages/Invoices';
import Jabatans from './pages/Jabatans';
import Kategoris from './pages/Kategoris';
import Pegawais from './pages/Pegawais';
import Penggunas from './pages/Penggunas';
import Produks from './pages/Produks';

export default function App() {
    return (
        <BrowserRouter basename="/admin">
            <Routes>
                <Route element={<Layout />}>
                    <Route index element={<Dashboard />} />
                    <Route path="produks" element={<Produks />} />
                    <Route path="kategoris" element={<Kategoris />} />
                    <Route path="ekspedisis" element={<Ekspedisis />} />
                    <Route path="jabatans" element={<Jabatans />} />
                    <Route path="pegawais" element={<Pegawais />} />
                    <Route path="customers" element={<Customers />} />
                    <Route path="invoices" element={<Invoices />} />
                    <Route path="penggunas" element={<Penggunas />} />
                </Route>
            </Routes>
        </BrowserRouter>
    );
}
