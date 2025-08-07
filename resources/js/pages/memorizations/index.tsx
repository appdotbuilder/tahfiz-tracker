import React from 'react';
import AppLayout from '@/components/app-layout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Head, Link } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';

interface Student {
    id: number;
    name: string;
    nis: string;
    class: string;
}

interface Surah {
    id: number;
    number: number;
    name_latin: string;
    name_arabic: string;
}

interface Examiner {
    id: number;
    name: string;
}

interface Memorization {
    id: number;
    student: Student;
    surah: Surah;
    juz: number;
    verse_start: number;
    verse_end: number;
    submission_date: string;
    score: number;
    grade: string;
    examiner: Examiner;
    notes?: string;
    is_murojaah: boolean;
}

interface MemorizationsData {
    data: Memorization[];
    links: { url: string | null; label: string; active: boolean }[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

interface Props {
    memorizations: MemorizationsData;
    students: Student[];
    filters: {
        student_id?: string;
    };
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Data Hafalan', href: '/memorizations' },
];

export default function MemorizationsIndex({ memorizations, students, filters }: Props) {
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

    const getVerseRange = (start: number, end: number) => {
        return start === end ? `Ayat ${start}` : `Ayat ${start}-${end}`;
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Data Hafalan" />
            
            <div className="p-6 space-y-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900">📚 Data Hafalan</h1>
                        <p className="text-gray-600">Riwayat hafalan dan murojaah santri</p>
                    </div>
                    
                    <Link href="/memorizations/create">
                        <Button className="bg-green-600 hover:bg-green-700">
                            ➕ Input Hafalan Baru
                        </Button>
                    </Link>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Total Hafalan</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-green-600">{memorizations.meta.total}</div>
                            <p className="text-xs text-gray-500">Semua hafalan</p>
                        </CardContent>
                    </Card>
                    
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Hafalan Baru</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-blue-600">
                                {memorizations.data.filter(m => !m.is_murojaah).length}
                            </div>
                            <p className="text-xs text-gray-500">Hafalan baru</p>
                        </CardContent>
                    </Card>
                    
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Murojaah</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-purple-600">
                                {memorizations.data.filter(m => m.is_murojaah).length}
                            </div>
                            <p className="text-xs text-gray-500">Pengulangan</p>
                        </CardContent>
                    </Card>
                    
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Rata-rata Nilai</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-orange-600">
                                {memorizations.data.length > 0 
                                    ? Math.round(memorizations.data.reduce((sum, m) => sum + m.score, 0) / memorizations.data.length)
                                    : 0
                                }
                            </div>
                            <p className="text-xs text-gray-500">Dari skala 100</p>
                        </CardContent>
                    </Card>
                </div>

                {/* Filter */}
                {students.length > 0 && (
                    <Card>
                        <CardContent className="pt-6">
                            <div className="flex items-center space-x-4">
                                <span className="text-sm font-medium">Filter:</span>
                                <select 
                                    className="px-3 py-2 border border-gray-300 rounded-md text-sm"
                                    value={filters.student_id || ''}
                                    onChange={(e) => {
                                        const url = new URL(window.location.href);
                                        if (e.target.value) {
                                            url.searchParams.set('student_id', e.target.value);
                                        } else {
                                            url.searchParams.delete('student_id');
                                        }
                                        window.location.href = url.toString();
                                    }}
                                >
                                    <option value="">Semua Santri</option>
                                    {students.map((student) => (
                                        <option key={student.id} value={student.id}>
                                            {student.name} ({student.nis})
                                        </option>
                                    ))}
                                </select>
                                
                                {filters.student_id && (
                                    <Button variant="outline" size="sm" onClick={() => {
                                        const url = new URL(window.location.href);
                                        url.searchParams.delete('student_id');
                                        window.location.href = url.toString();
                                    }}>
                                        ✖️ Hapus Filter
                                    </Button>
                                )}
                            </div>
                        </CardContent>
                    </Card>
                )}

                {/* Memorizations List */}
                <Card>
                    <CardHeader>
                        <CardTitle>📋 Riwayat Hafalan</CardTitle>
                    </CardHeader>
                    <CardContent>
                        {memorizations.data.length > 0 ? (
                            <div className="space-y-4">
                                {memorizations.data.map((memorization) => (
                                    <div key={memorization.id} className="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                        <div className="flex items-start justify-between">
                                            <div className="flex-1">
                                                <div className="flex items-center space-x-3 mb-2">
                                                    <span className="text-xl">
                                                        {memorization.is_murojaah ? '🔄' : '📖'}
                                                    </span>
                                                    <h3 className="font-semibold text-gray-900">
                                                        {memorization.surah.name_latin} ({memorization.surah.name_arabic})
                                                    </h3>
                                                    {memorization.is_murojaah && (
                                                        <Badge className="bg-blue-100 text-blue-700">Murojaah</Badge>
                                                    )}
                                                </div>
                                                
                                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 text-sm text-gray-600 mb-2">
                                                    <div>
                                                        <span className="font-medium">Santri:</span> {memorization.student.name}
                                                    </div>
                                                    <div>
                                                        <span className="font-medium">Juz:</span> {memorization.juz}
                                                    </div>
                                                    <div>
                                                        <span className="font-medium">Ayat:</span> {getVerseRange(memorization.verse_start, memorization.verse_end)}
                                                    </div>
                                                    <div>
                                                        <span className="font-medium">Tanggal:</span> {new Date(memorization.submission_date).toLocaleDateString('id-ID')}
                                                    </div>
                                                </div>
                                                
                                                <div className="flex items-center space-x-4 text-sm">
                                                    <div className="flex items-center space-x-2">
                                                        <span className="font-medium text-gray-600">Nilai:</span>
                                                        <span className="text-lg font-bold">{memorization.score}</span>
                                                        {getGradeBadge(memorization.grade)}
                                                    </div>
                                                    <div>
                                                        <span className="font-medium text-gray-600">Penguji:</span> {memorization.examiner.name}
                                                    </div>
                                                </div>
                                                
                                                {memorization.notes && (
                                                    <div className="mt-2 text-sm text-gray-600 bg-gray-50 rounded p-2">
                                                        <span className="font-medium">Catatan:</span> {memorization.notes}
                                                    </div>
                                                )}
                                            </div>
                                            
                                            <div className="flex items-center space-x-2">
                                                <Link href={`/memorizations/${memorization.id}`}>
                                                    <Button variant="outline" size="sm">
                                                        👁️ Detail
                                                    </Button>
                                                </Link>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <div className="text-center py-12">
                                <div className="text-6xl mb-4">📚</div>
                                <h3 className="text-lg font-semibold text-gray-900 mb-2">Belum Ada Data Hafalan</h3>
                                <p className="text-gray-600 mb-4">Mulai dengan menginput hafalan pertama</p>
                                <Link href="/memorizations/create">
                                    <Button>
                                        ➕ Input Hafalan Pertama
                                    </Button>
                                </Link>
                            </div>
                        )}
                        
                        {/* Pagination */}
                        {memorizations.meta.last_page > 1 && (
                            <div className="mt-6 flex justify-center">
                                <p className="text-sm text-gray-600">
                                    Halaman {memorizations.meta.current_page} dari {memorizations.meta.last_page}
                                </p>
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}