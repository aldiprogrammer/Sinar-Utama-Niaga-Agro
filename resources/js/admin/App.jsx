import { BrowserRouter, Route, Routes } from 'react-router-dom';
import Layout from './components/Layout';
import Customers from './pages/Customers';
import Dashboard from './pages/Dashboard';
import Invoices from './pages/Invoices';
import Kategoris from './pages/Kategoris';
import Produks from './pages/Produks';

export default function App() {
    return (
        <BrowserRouter basename="/admin">
            <Routes>
                <Route element={<Layout />}>
                    <Route index element={<Dashboard />} />
                    <Route path="produks" element={<Produks />} />
                    <Route path="kategoris" element={<Kategoris />} />
                    <Route path="customers" element={<Customers />} />
                    <Route path="invoices" element={<Invoices />} />
                </Route>
            </Routes>
        </BrowserRouter>
    );
}
