import { Routes, Route } from 'react-router-dom';

// Public Pages
import HomePage from './pages/HomePage';
import LocationsPage from './pages/LocationsPage';
import LocationDetailPage from './pages/LocationDetailPage';
import QuizPage from './pages/QuizPage';
import QuizResultPage from './pages/QuizResultPage';
import QrScanPage from './pages/QrScanPage';

// Admin Pages
import AdminLoginPage from './pages/admin/LoginPage';
import AdminDashboard from './pages/admin/DashboardPage';
import AdminLocations from './pages/admin/LocationsPage';
import AdminLocationForm from './pages/admin/LocationFormPage';
import AdminFeedback from './pages/admin/FeedbackPage';
import AdminQrCode from './pages/admin/QrCodePage';
import AdminQuiz from './pages/admin/QuizPage';

// Guards
import AdminRoute from './components/AdminRoute';

function App() {
    return (
        <Routes>
            {/* Public */}
            <Route path="/" element={<HomePage />} />
            <Route path="/lokasi" element={<LocationsPage />} />
            <Route path="/lokasi/:id" element={<LocationDetailPage />} />
            <Route path="/kuis" element={<QuizPage />} />
            <Route path="/kuis/:locationId" element={<QuizPage />} />
            <Route path="/kuis/hasil" element={<QuizResultPage />} />
            <Route path="/qr/:qr_code" element={<QrScanPage />} />

            {/* Admin */}
            <Route path="/admin/login" element={<AdminLoginPage />} />
            <Route
                path="/admin"
                element={
                    <AdminRoute>
                        <AdminDashboard />
                    </AdminRoute>
                }
            />
            <Route
                path="/admin/lokasi"
                element={
                    <AdminRoute>
                        <AdminLocations />
                    </AdminRoute>
                }
            />
            <Route
                path="/admin/lokasi/tambah"
                element={
                    <AdminRoute>
                        <AdminLocationForm />
                    </AdminRoute>
                }
            />
            <Route
                path="/admin/lokasi/edit/:id"
                element={
                    <AdminRoute>
                        <AdminLocationForm />
                    </AdminRoute>
                }
            />
            <Route
                path="/admin/feedback"
                element={
                    <AdminRoute>
                        <AdminFeedback />
                    </AdminRoute>
                }
            />
            <Route
                path="/admin/qrcode"
                element={
                    <AdminRoute>
                        <AdminQrCode />
                    </AdminRoute>
                }
            />
            <Route
                path="/admin/kuis"
                element={
                    <AdminRoute>
                        <AdminQuiz />
                    </AdminRoute>
                }
            />
        </Routes>
    );
}

export default App;
