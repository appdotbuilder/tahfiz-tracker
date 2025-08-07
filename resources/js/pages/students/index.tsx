import React from 'react';
import AppLayout from '@/components/app-layout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Head, Link } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';

interface Teacher {
    id: number;
    name: string;
}

interface SubmissionSchedule {
    id: number;
    frequency: string;
    total_target_juz: number;
}

interface Student {
    id: number;
    name: string;
    nis: string;
    enrollment_date: string;
    class: string;
    guardian_name: string;
    guardian_phone?: string;
    status: string;
    assigned_teacher?: Teacher;
    submission_schedule?: SubmissionSchedule;
}

interface StudentsData {
    data: Student[];
    links: { url: string | null; label: string; active: boolean }[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

interface Props {
    students: StudentsData;
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Data Santri', href: '/students' },
];

export default function StudentsIndex({ students }: Props) {
    const getStatusBadge = (status: string) => {
        switch (status) {
            case 'active':
                return <Badge className="bg-green-100 text-green-700">Aktif</Badge>;
            case 'inactive':
                return <Badge className="bg-gray-100 text-gray-700">Tidak Aktif</Badge>;
            case 'graduated':
                return <Badge className="bg-blue-100 text-blue-700">Lulus</Badge>;
            default:
                return <Badge variant="secondary">{status}</Badge>;
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Data Santri" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900">👥 Data Santri</h1>
                        <p className="text-gray-600">Kelola data santri tahfiz Al-Quran</p>
                    </div>
                    
                    <Link href="/students/create">
                        <Button className="bg-green-600 hover:bg-green-700">
                            ➕ Tambah Santri
                        </Button>
                    </Link>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Total Santri</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-green-600">{students.meta.total}</div>
                            <p className="text-xs text-gray-500">Santri terdaftar</p>
                        </CardContent>
                    </Card>
                    
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Santri Aktif</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-blue-600">
                                {students.data.filter(s => s.status === 'active').length}
                            </div>
                            <p className="text-xs text-gray-500">Sedang belajar</p>
                        </CardContent>
                    </Card>
                    
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Santri Lulus</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-purple-600">
                                {students.data.filter(s => s.status === 'graduated').length}
                            </div>
                            <p className="text-xs text-gray-500">Telah menyelesaikan</p>
                        </CardContent>
                    </Card>
                </div>

                {/* Students Table */}
                <Card>
                    <CardHeader>
                        <CardTitle>📋 Daftar Santri</CardTitle>
                    </CardHeader>
                    <CardContent>
                        {students.data.length > 0 ? (
                            <div className="space-y-4">
                                {students.data.map((student) => (
                                    <div key={student.id} className="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                        <div className="flex items-start justify-between">
                                            <div className="flex-1">
                                                <div className="flex items-center space-x-3 mb-2">
                                                    <h3 className="font-semibold text-gray-900">{student.name}</h3>
                                                    {getStatusBadge(student.status)}
                                                </div>
                                                
                                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 text-sm text-gray-600">
                                                    <div>
                                                        <span className="font-medium">NIS:</span> {student.nis}
                                                    </div>
                                                    <div>
                                                        <span className="font-medium">Kelas:</span> {student.class}
                                                    </div>
                                                    <div>
                                                        <span className="font-medium">Wali:</span> {student.guardian_name}
                                                    </div>
                                                    <div>
                                                        <span className="font-medium">Ustadz:</span> {student.assigned_teacher?.name || '-'}
                                                    </div>
                                                </div>
                                                
                                                {student.submission_schedule && (
                                                    <div className="mt-2 text-sm text-gray-500">
                                                        Target: {student.submission_schedule.total_target_juz} Juz • 
                                                        Jadwal: {student.submission_schedule.frequency === 'daily' ? 'Harian' : 'Mingguan'}
                                                    </div>
                                                )}
                                            </div>
                                            
                                            <div className="flex items-center space-x-2">
                                                <Link href={`/students/${student.id}`}>
                                                    <Button variant="outline" size="sm">
                                                        👁️ Lihat
                                                    </Button>
                                                </Link>
                                                <Link href={`/memorizations/create?student_id=${student.id}`}>
                                                    <Button size="sm" className="bg-blue-600 hover:bg-blue-700">
                                                        📖 Input Hafalan
                                                    </Button>
                                                </Link>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <div className="text-center py-12">
                                <div className="text-6xl mb-4">👥</div>
                                <h3 className="text-lg font-semibold text-gray-900 mb-2">Belum Ada Data Santri</h3>
                                <p className="text-gray-600 mb-4">Mulai dengan menambahkan data santri pertama</p>
                                <Link href="/students/create">
                                    <Button>
                                        ➕ Tambah Santri Pertama
                                    </Button>
                                </Link>
                            </div>
                        )}
                        
                        {/* Pagination would go here */}
                        {students.meta.last_page > 1 && (
                            <div className="mt-6 flex justify-center">
                                <p className="text-sm text-gray-600">
                                    Halaman {students.meta.current_page} dari {students.meta.last_page}
                                </p>
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}