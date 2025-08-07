import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';

export default function Welcome() {
    const features = [
        {
            icon: '👥',
            title: 'Manajemen Santri',
            description: 'Kelola data santri, NIS, kelas, dan wali santri dengan mudah'
        },
        {
            icon: '📖',
            title: 'Tracking Hafalan',
            description: 'Catat progress hafalan per Juz, Surah, dan ayat secara detail'
        },
        {
            icon: '📊',
            title: 'Laporan Progress',
            description: 'Monitor kemajuan hafalan dengan grafik dan statistik lengkap'
        },
        {
            icon: '👨‍🏫',
            title: 'Multi Role Access',
            description: 'Akses berbeda untuk Admin, Guru, Santri, dan Wali Santri'
        },
        {
            icon: '⏰',
            title: 'Jadwal Setoran',
            description: 'Atur jadwal setoran harian/mingguan dengan reminder otomatis'
        },
        {
            icon: '🔄',
            title: 'Murojaah Tracking',
            description: 'Lacak riwayat murojaah (pengulangan) untuk setiap hafalan'
        },
        {
            icon: '🎯',
            title: 'Sistem Penilaian',
            description: 'Penilaian 1-100 dengan kategori Sangat Baik, Cukup, Perlu Perbaikan'
        },
        {
            icon: '📱',
            title: 'Mobile Friendly',
            description: 'Interface responsif, mudah digunakan di HP dan tablet'
        }
    ];

    const stats = [
        { label: 'Juz Al-Quran', value: '30', color: 'bg-green-100 text-green-700' },
        { label: 'Surah', value: '114', color: 'bg-blue-100 text-blue-700' },
        { label: 'Santri Aktif', value: '500+', color: 'bg-purple-100 text-purple-700' },
        { label: 'Ustadz/Ustadzah', value: '50+', color: 'bg-orange-100 text-orange-700' }
    ];

    return (
        <>
            <Head title="Sistem Manajemen Tahfiz Al-Quran" />
            
            <div className="min-h-screen bg-gradient-to-br from-green-50 via-blue-50 to-purple-50">
                {/* Header */}
                <header className="bg-white/80 backdrop-blur-sm shadow-sm sticky top-0 z-50">
                    <div className="container mx-auto px-4 py-4">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center space-x-3">
                                <div className="w-10 h-10 bg-gradient-to-br from-green-600 to-blue-600 rounded-lg flex items-center justify-center">
                                    <span className="text-white font-bold text-lg">📖</span>
                                </div>
                                <div>
                                    <h1 className="text-xl font-bold text-gray-900">Tahfiz Manager</h1>
                                    <p className="text-sm text-gray-600">Sistem Manajemen Tahfiz Al-Quran</p>
                                </div>
                            </div>
                            
                            <div className="flex items-center space-x-3">
                                <Link href="/login">
                                    <Button variant="outline" size="sm">
                                        Masuk
                                    </Button>
                                </Link>
                                <Link href="/register">
                                    <Button size="sm" className="bg-gradient-to-r from-green-600 to-blue-600">
                                        Daftar
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                </header>

                {/* Hero Section */}
                <section className="py-20">
                    <div className="container mx-auto px-4 text-center">
                        <div className="max-w-4xl mx-auto">
                            <h2 className="text-5xl font-bold text-gray-900 mb-6">
                                🕌 Sistem Manajemen
                                <span className="block text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">
                                    Tahfiz Al-Quran
                                </span>
                            </h2>
                            
                            <p className="text-xl text-gray-600 mb-8 leading-relaxed">
                                Platform digital lengkap untuk mengelola program tahfiz Al-Quran di pondok pesantren. 
                                Lacak progress hafalan santri dari pendaftaran hingga kelulusan dengan mudah dan efisien.
                            </p>

                            <div className="flex flex-wrap justify-center gap-4 mb-12">
                                {stats.map((stat, index) => (
                                    <Badge key={index} className={`px-4 py-2 text-sm font-medium ${stat.color}`}>
                                        {stat.value} {stat.label}
                                    </Badge>
                                ))}
                            </div>

                            <div className="flex flex-wrap justify-center gap-4">
                                <Link href="/register">
                                    <Button size="lg" className="bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700">
                                        🚀 Mulai Sekarang
                                    </Button>
                                </Link>
                                <Link href="/dashboard">
                                    <Button size="lg" variant="outline">
                                        📊 Lihat Demo
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Features Section */}
                <section className="py-20 bg-white/50">
                    <div className="container mx-auto px-4">
                        <div className="text-center mb-16">
                            <h3 className="text-3xl font-bold text-gray-900 mb-4">
                                ✨ Fitur Lengkap & Terintegrasi
                            </h3>
                            <p className="text-lg text-gray-600 max-w-2xl mx-auto">
                                Semua yang Anda butuhkan untuk mengelola program tahfiz dengan efektif dan efisien
                            </p>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            {features.map((feature, index) => (
                                <Card key={index} className="border-0 shadow-md hover:shadow-lg transition-shadow">
                                    <CardHeader className="pb-3">
                                        <div className="w-12 h-12 bg-gradient-to-br from-green-100 to-blue-100 rounded-lg flex items-center justify-center mb-3">
                                            <span className="text-2xl">{feature.icon}</span>
                                        </div>
                                        <CardTitle className="text-lg">{feature.title}</CardTitle>
                                    </CardHeader>
                                    <CardContent>
                                        <CardDescription className="text-sm leading-relaxed">
                                            {feature.description}
                                        </CardDescription>
                                    </CardContent>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* User Roles Section */}
                <section className="py-20">
                    <div className="container mx-auto px-4">
                        <div className="text-center mb-16">
                            <h3 className="text-3xl font-bold text-gray-900 mb-4">
                                🔐 Akses Multi-Role
                            </h3>
                            <p className="text-lg text-gray-600">
                                Sistem dengan pembagian hak akses yang jelas untuk setiap pengguna
                            </p>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <Card className="border-2 border-red-200 hover:border-red-400 transition-colors">
                                <CardHeader className="text-center">
                                    <div className="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <span className="text-3xl">👑</span>
                                    </div>
                                    <CardTitle className="text-red-700">Admin</CardTitle>
                                </CardHeader>
                                <CardContent className="text-center">
                                    <p className="text-sm text-gray-600">
                                        Akses penuh ke semua fitur, mengelola data santri, guru, dan laporan
                                    </p>
                                </CardContent>
                            </Card>

                            <Card className="border-2 border-blue-200 hover:border-blue-400 transition-colors">
                                <CardHeader className="text-center">
                                    <div className="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <span className="text-3xl">👨‍🏫</span>
                                    </div>
                                    <CardTitle className="text-blue-700">Ustadz/Ustadzah</CardTitle>
                                </CardHeader>
                                <CardContent className="text-center">
                                    <p className="text-sm text-gray-600">
                                        Input hafalan, nilai santri, dan lihat progress santri yang dibimbing
                                    </p>
                                </CardContent>
                            </Card>

                            <Card className="border-2 border-green-200 hover:border-green-400 transition-colors">
                                <CardHeader className="text-center">
                                    <div className="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <span className="text-3xl">👨‍🎓</span>
                                    </div>
                                    <CardTitle className="text-green-700">Santri</CardTitle>
                                </CardHeader>
                                <CardContent className="text-center">
                                    <p className="text-sm text-gray-600">
                                        Lihat progress hafalan pribadi, jadwal setoran, dan riwayat nilai
                                    </p>
                                </CardContent>
                            </Card>

                            <Card className="border-2 border-purple-200 hover:border-purple-400 transition-colors">
                                <CardHeader className="text-center">
                                    <div className="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <span className="text-3xl">👨‍👩‍👧‍👦</span>
                                    </div>
                                    <CardTitle className="text-purple-700">Wali Santri</CardTitle>
                                </CardHeader>
                                <CardContent className="text-center">
                                    <p className="text-sm text-gray-600">
                                        Monitor progress anak, komunikasi dengan guru, lihat laporan
                                    </p>
                                </CardContent>
                            </Card>
                        </div>
                    </div>
                </section>

                {/* CTA Section */}
                <section className="py-20 bg-gradient-to-r from-green-600 to-blue-600">
                    <div className="container mx-auto px-4 text-center">
                        <div className="max-w-2xl mx-auto text-white">
                            <h3 className="text-3xl font-bold mb-6">
                                🚀 Siap Memulai Digitalisasi Tahfiz?
                            </h3>
                            <p className="text-lg mb-8 opacity-90">
                                Bergabunglah dengan pondok pesantren modern yang telah menggunakan sistem digital 
                                untuk mengelola program tahfiz Al-Quran dengan lebih efektif.
                            </p>
                            <div className="flex flex-wrap justify-center gap-4">
                                <Link href="/register">
                                    <Button size="lg" variant="secondary" className="bg-white text-green-600 hover:bg-gray-100">
                                        📝 Daftar Gratis
                                    </Button>
                                </Link>
                                <Link href="/login">
                                    <Button size="lg" variant="outline" className="border-white text-white hover:bg-white hover:text-green-600">
                                        🔑 Masuk ke Sistem
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Footer */}
                <footer className="bg-gray-900 text-white py-12">
                    <div className="container mx-auto px-4 text-center">
                        <div className="flex items-center justify-center space-x-3 mb-4">
                            <div className="w-8 h-8 bg-gradient-to-br from-green-600 to-blue-600 rounded-lg flex items-center justify-center">
                                <span className="text-white font-bold">📖</span>
                            </div>
                            <span className="text-xl font-bold">Tahfiz Manager</span>
                        </div>
                        <p className="text-gray-400 mb-6">
                            Sistem Manajemen Tahfiz Al-Quran untuk Pondok Pesantren Modern
                        </p>
                        <div className="flex justify-center space-x-6 text-sm text-gray-400">
                            <span>© 2024 Tahfiz Manager</span>
                            <span>•</span>
                            <span>Made with ❤️ for Islamic Education</span>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}