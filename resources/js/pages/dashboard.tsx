import React from 'react';
import AppLayout from '@/components/app-layout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Progress } from '@/components/ui/progress';
import { Head, Link } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';

interface DashboardStats {
    total_students?: number;
    total_teachers?: number;
    total_memorizations?: number;
    total_murojaah?: number;
    average_score?: number;
    assigned_students?: number;
    pending_evaluations?: number;
    total_children?: number;
    average_progress?: number;
    progress_percentage?: number;
}

interface RecentActivity {
    id: number;
    student?: {
        id: number;
        name: string;
        nis: string;
    };
    surah?: {
        id: number;
        number: number;
        name_latin: string;
    };
    examiner?: {
        id: number;
        name: string;
    };
    submission_date: string;
    score: number;
    grade: string;
    is_murojaah: boolean;
}

interface StudentProgress {
    id: number;
    name: string;
    nis: string;
    class: string;
    progress_percentage: number;
    total_memorizations: number;
    average_score: number;
}

interface ChildProgress {
    id: number;
    name: string;
    nis: string;
    class: string;
    assigned_teacher?: { id: number; name: string; phone: string };
    progress_percentage: number;
    total_memorizations: number;
    average_score: number;
}

interface MonthlyProgress {
    month: string;
    total: number;
    avg_score: number;
}

interface StudentRecord {
    id: number;
    name: string;
    nis: string;
    class: string;
    submission_schedule?: {
        total_target_juz: number;
    };
}

interface Props {
    stats: DashboardStats;
    recentActivity: RecentActivity[];
    studentsProgress?: StudentProgress[];
    childrenProgress?: ChildProgress[];
    monthlyProgress?: MonthlyProgress[];
    student?: StudentRecord;
    message?: string;
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard({ 
    stats = {}, 
    recentActivity = [], 
    studentsProgress = [],
    childrenProgress = [],
    student,
    message 
}: Props) {
    const user = ((window as { Laravel?: { user: { role: string } } }).Laravel?.user) || { role: 'student' };

    const getGradeBadge = (grade: string) => {
        switch (grade) {
            case 'sangat_baik':
                return <Badge className="bg-green-100 text-green-700">Sangat Baik</Badge>;
            case 'cukup':
                return <Badge className="bg-yellow-100 text-yellow-700">Cukup</Badge>;
            case 'perlu_perbaikan':
                return <Badge className="bg-red-100 text-red-700">Perlu Perbaikan</Badge>;
            default:
                return <Badge variant="secondary">{grade}</Badge>;
        }
    };

    if (message) {
        return (
            <AppLayout breadcrumbs={breadcrumbs}>
                <Head title="Dashboard" />
                <div className="p-6">
                    <Card className="border-orange-200">
                        <CardHeader>
                            <CardTitle className="text-orange-700">⚠️ Perhatian</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p className="text-gray-700">{message}</p>
                        </CardContent>
                    </Card>
                </div>
            </AppLayout>
        );
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            
            <div className="p-6 space-y-6">
                {/* Welcome Header */}
                <div className="bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg p-6">
                    <h1 className="text-2xl font-bold mb-2">
                        🕌 Assalamu'alaikum, Selamat Datang!
                    </h1>
                    <p className="opacity-90">
                        {user.role === 'admin' && 'Kelola sistem tahfiz dengan mudah dan efisien'}
                        {user.role === 'teacher' && 'Pantau progress santri yang Anda bimbing'}
                        {user.role === 'student' && 'Lihat progress hafalan Al-Quran Anda'}
                        {user.role === 'guardian' && 'Monitor perkembangan hafalan putra/putri Anda'}
                    </p>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {user.role === 'admin' && (
                        <>
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Total Santri</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-green-600">{stats.total_students || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Santri aktif</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Total Ustadz</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-blue-600">{stats.total_teachers || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Pengajar aktif</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Total Hafalan</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-purple-600">{stats.total_memorizations || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Hafalan tersimpan</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Rata-rata Nilai</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-orange-600">{Math.round(stats.average_score || 0)}</div>
                                    <p className="text-xs text-gray-500 mt-1">Dari skala 100</p>
                                </CardContent>
                            </Card>
                        </>
                    )}

                    {user.role === 'teacher' && (
                        <>
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Santri Bimbingan</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-green-600">{stats.assigned_students || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Santri aktif</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Hafalan Dinilai</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-blue-600">{stats.total_memorizations || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Total penilaian</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Rata-rata Nilai</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-purple-600">{Math.round(stats.average_score || 0)}</div>
                                    <p className="text-xs text-gray-500 mt-1">Nilai santri</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Pending Evaluasi</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-orange-600">{stats.pending_evaluations || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Menunggu penilaian</p>
                                </CardContent>
                            </Card>
                        </>
                    )}

                    {user.role === 'student' && student && (
                        <>
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Total Hafalan</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-green-600">{stats.total_memorizations || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Hafalan baru</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Total Murojaah</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-blue-600">{stats.total_murojaah || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Pengulangan</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Rata-rata Nilai</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-purple-600">{Math.round(stats.average_score || 0)}</div>
                                    <p className="text-xs text-gray-500 mt-1">Nilai hafalan</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Progress</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-orange-600">{Math.round(stats.progress_percentage || 0)}%</div>
                                    <Progress value={stats.progress_percentage || 0} className="mt-2" />
                                </CardContent>
                            </Card>
                        </>
                    )}

                    {user.role === 'guardian' && (
                        <>
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Jumlah Anak</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-green-600">{stats.total_children || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Santri terdaftar</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Total Hafalan</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-blue-600">{stats.total_memorizations || 0}</div>
                                    <p className="text-xs text-gray-500 mt-1">Semua anak</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <CardTitle className="text-sm font-medium text-gray-600">Rata-rata Progress</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold text-purple-600">{Math.round(stats.average_progress || 0)}%</div>
                                    <p className="text-xs text-gray-500 mt-1">Progress hafalan</p>
                                </CardContent>
                            </Card>
                            
                            <Card>
                                <CardHeader className="pb-2">
                                    <div className="flex items-center justify-between">
                                        <CardTitle className="text-sm font-medium text-gray-600">Quick Actions</CardTitle>
                                    </div>
                                </CardHeader>
                                <CardContent>
                                    <Link href="/students">
                                        <Button size="sm" className="w-full">
                                            📊 Lihat Detail
                                        </Button>
                                    </Link>
                                </CardContent>
                            </Card>
                        </>
                    )}
                </div>

                {/* Main Content Grid */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {/* Recent Activity */}
                    <Card>
                        <CardHeader>
                            <CardTitle>📚 Aktivitas Terbaru</CardTitle>
                            <CardDescription>
                                {user.role === 'admin' && 'Hafalan yang baru saja dinilai'}
                                {user.role === 'teacher' && 'Hafalan santri bimbingan Anda'}
                                {user.role === 'student' && 'Riwayat hafalan Anda'}
                                {user.role === 'guardian' && 'Aktivitas hafalan anak'}
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            {recentActivity.length > 0 ? (
                                recentActivity.slice(0, 5).map((activity) => (
                                    <div key={activity.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div className="flex-1">
                                            <p className="font-medium text-sm">
                                                {activity.is_murojaah ? '🔄' : '📖'} {activity.surah?.name_latin}
                                                {activity.student && ` - ${activity.student.name}`}
                                            </p>
                                            <p className="text-xs text-gray-500">
                                                {new Date(activity.submission_date).toLocaleDateString('id-ID')}
                                                {activity.examiner && ` • ${activity.examiner.name}`}
                                            </p>
                                        </div>
                                        <div className="flex items-center space-x-2">
                                            <span className="text-sm font-medium">{activity.score}</span>
                                            {getGradeBadge(activity.grade)}
                                        </div>
                                    </div>
                                ))
                            ) : (
                                <p className="text-gray-500 text-center py-4">Belum ada aktivitas</p>
                            )}
                            
                            {recentActivity.length > 0 && (
                                <div className="pt-2">
                                    <Link href="/memorizations">
                                        <Button variant="outline" size="sm" className="w-full">
                                            Lihat Semua Hafalan
                                        </Button>
                                    </Link>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    {/* Teacher's Students Progress */}
                    {user.role === 'teacher' && studentsProgress && studentsProgress.length > 0 && (
                        <Card>
                            <CardHeader>
                                <CardTitle>👨‍🎓 Progress Santri</CardTitle>
                                <CardDescription>Kemajuan hafalan santri bimbingan Anda</CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {studentsProgress.slice(0, 5).map((studentProg) => (
                                    <div key={studentProg.id} className="p-3 bg-gray-50 rounded-lg">
                                        <div className="flex items-center justify-between mb-2">
                                            <div>
                                                <p className="font-medium text-sm">{studentProg.name}</p>
                                                <p className="text-xs text-gray-500">{studentProg.nis} • {studentProg.class}</p>
                                            </div>
                                            <span className="text-sm font-medium">{Math.round(studentProg.progress_percentage)}%</span>
                                        </div>
                                        <Progress value={studentProg.progress_percentage} className="mb-2" />
                                        <div className="flex justify-between text-xs text-gray-500">
                                            <span>{studentProg.total_memorizations} hafalan</span>
                                            <span>Nilai rata-rata: {Math.round(studentProg.average_score)}</span>
                                        </div>
                                    </div>
                                ))}
                                
                                <div className="pt-2">
                                    <Link href="/students">
                                        <Button variant="outline" size="sm" className="w-full">
                                            Lihat Semua Santri
                                        </Button>
                                    </Link>
                                </div>
                            </CardContent>
                        </Card>
                    )}

                    {/* Guardian's Children Progress */}
                    {user.role === 'guardian' && childrenProgress && childrenProgress.length > 0 && (
                        <Card>
                            <CardHeader>
                                <CardTitle>👨‍👩‍👧‍👦 Progress Anak</CardTitle>
                                <CardDescription>Kemajuan hafalan putra/putri Anda</CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {childrenProgress.map((child) => (
                                    <div key={child.id} className="p-3 bg-gray-50 rounded-lg">
                                        <div className="flex items-center justify-between mb-2">
                                            <div>
                                                <p className="font-medium text-sm">{child.name}</p>
                                                <p className="text-xs text-gray-500">
                                                    {child.nis} • {child.class}
                                                    {child.assigned_teacher && ` • Ustadz ${child.assigned_teacher.name}`}
                                                </p>
                                            </div>
                                            <span className="text-sm font-medium">{Math.round(child.progress_percentage)}%</span>
                                        </div>
                                        <Progress value={child.progress_percentage} className="mb-2" />
                                        <div className="flex justify-between text-xs text-gray-500">
                                            <span>{child.total_memorizations} hafalan</span>
                                            <span>Nilai rata-rata: {Math.round(child.average_score)}</span>
                                        </div>
                                    </div>
                                ))}
                            </CardContent>
                        </Card>
                    )}

                    {/* Quick Actions for Admin/Teacher */}
                    {(user.role === 'admin' || user.role === 'teacher') && (
                        <Card>
                            <CardHeader>
                                <CardTitle>⚡ Aksi Cepat</CardTitle>
                                <CardDescription>Fitur yang sering digunakan</CardDescription>
                            </CardHeader>
                            <CardContent className="grid grid-cols-2 gap-3">
                                <Link href="/students/create">
                                    <Button variant="outline" size="sm" className="w-full">
                                        👥 Tambah Santri
                                    </Button>
                                </Link>
                                <Link href="/memorizations/create">
                                    <Button variant="outline" size="sm" className="w-full">
                                        📖 Input Hafalan
                                    </Button>
                                </Link>
                                <Link href="/students">
                                    <Button variant="outline" size="sm" className="w-full">
                                        📊 Data Santri
                                    </Button>
                                </Link>
                                <Link href="/memorizations">
                                    <Button variant="outline" size="sm" className="w-full">
                                        📚 Data Hafalan
                                    </Button>
                                </Link>
                            </CardContent>
                        </Card>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}