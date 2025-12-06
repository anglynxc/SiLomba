<!-- resources/views/admin/dashboard/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalUsers'] }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-green-600">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>{{ round(($stats['totalUsers'] / max($userGrowth['data'][0] ?? 1, 1)) * 100 - 100, 1) }}% growth</span>
            </div>
        </div>

        <!-- User Baru Hari Ini -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <i class="fas fa-user-plus text-indigo-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">User Baru Hari Ini</p>
                    <h3 class="text-2xl font-bold">{{ $stats['todayUsers'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ array_sum($userGrowth['data'] ?? []) }} user baru dalam 30 hari
            </div>
        </div>

        <!-- Total Mitra -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-handshake text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Mitra</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalMitra'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ round(($stats['totalMitra'] / max($stats['totalUsers'], 1)) * 100, 1) }}% dari total users
            </div>
        </div>

        <!-- Total Competitions -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-trophy text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Lomba</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalCompetitions'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ $competitionStatus['approved'] }} approved, {{ $competitionStatus['pending'] }} pending
            </div>
        </div>

        <!-- Total Registrations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-clipboard-list text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Pendaftaran</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalRegistrations'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ array_sum($registrationStats['data'] ?? []) }} pendaftaran 7 hari terakhir
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Registration Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Pendaftaran 7 Hari Terakhir</h3>
            <div class="h-64">
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

        <!-- Competition Status Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Status Lomba</h3>
            <div class="h-64">
                <canvas id="competitionStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- User Growth Chart (PER HARI) -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">User Baru per Hari (30 Hari Terakhir)</h3>
        <div class="mb-4 flex items-center text-sm text-gray-600">
            <i class="fas fa-info-circle mr-2"></i>
            <span>Menampilkan jumlah user yang mendaftar setiap harinya</span>
        </div>
        <div class="h-64">
            <canvas id="userGrowthChart"></canvas>
        </div>
        <div class="mt-4 grid grid-cols-2 md:grid-cols-5 gap-2 text-sm">
            <div class="text-center p-2 bg-gray-50 rounded">
                <p class="font-semibold">{{ max($userGrowth['data'] ?? [0]) }}</p>
                <p class="text-gray-500 text-xs">Tertinggi</p>
            </div>
            <div class="text-center p-2 bg-gray-50 rounded">
                <p class="font-semibold">{{ array_sum($userGrowth['data'] ?? [0]) / max(count($userGrowth['data'] ?? [0]), 1) | round(1) }}</p>
                <p class="text-gray-500 text-xs">Rata-rata/hari</p>
            </div>
            <div class="text-center p-2 bg-gray-50 rounded">
                <p class="font-semibold">{{ array_sum(array_slice($userGrowth['data'] ?? [0], -7)) }}</p>
                <p class="text-gray-500 text-xs">7 hari terakhir</p>
            </div>
            <div class="text-center p-2 bg-gray-50 rounded">
                <p class="font-semibold">{{ $userGrowth['data'][count($userGrowth['data'] ?? []) - 1] ?? 0 }}</p>
                <p class="text-gray-500 text-xs">Kemarin</p>
            </div>
            <div class="text-center p-2 bg-gray-50 rounded">
                <p class="font-semibold">{{ $stats['todayUsers'] ?? 0 }}</p>
                <p class="text-gray-500 text-xs">Hari ini</p>
            </div>
        </div>
    </div>

    <!-- Recent Mitra Requests Section -->
    @if(isset($recentMitraRequests) && $recentMitraRequests->count() > 0)
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold">Permintaan Mitra Terbaru</h3>
            <a href="{{ route('admin.users.index', ['mitra_request' => 'pending']) }}" 
               class="text-blue-600 hover:text-blue-700 text-sm font-semibold">
                Lihat Semua →
            </a>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($recentMitraRequests as $request)
                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-200">
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <img src="{{ $request->user->avatar_url }}" 
                                 alt="{{ $request->user->name }}" 
                                 class="w-10 h-10 rounded-full object-cover border border-gray-200"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($request->user->name) }}&background=6b7280&color=fff&size=100'">
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $request->user->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $request->organization_name }}</p>
                            <p class="text-xs text-gray-500">{{ $request->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <form action="{{ route('admin.users.upgrade-mitra', $request->user->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition duration-200"
                                    onclick="return confirm('Approve {{ $request->user->name }} sebagai mitra?')">
                                Approve
                            </button>
                        </form>
                        <form action="{{ route('admin.users.downgrade-user', $request->user->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-200"
                                    onclick="return confirm('Tolak permintaan mitra dari {{ $request->user->name }}?')">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Competitions -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Lomba Terbaru</h3>
            </div>
            <div class="p-6">
                @foreach($recentCompetitions as $competition)
                <div class="flex items-center justify-between py-3 border-b last:border-b-0 hover:bg-gray-50 transition duration-150">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                            @if($competition->poster)
                                <img src="{{ $competition->poster }}" 
                                     alt="{{ $competition->title }}" 
                                     class="w-full h-full object-cover"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/40?text=No+Poster'">
                            @else
                                <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <i class="fas fa-trophy text-white text-sm"></i>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-semibold text-sm truncate">{{ $competition->title }}</h4>
                            <p class="text-xs text-gray-500 truncate">Oleh: {{ $competition->mitra->name ?? 'Unknown' }}</p>
                        </div>
                    </div>
                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded whitespace-nowrap
                        {{ $competition->status == 'approved' ? 'bg-green-100 text-green-800 border border-green-200' : 
                           ($competition->status == 'pending' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : 
                           ($competition->status == 'active' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 
                           'bg-red-100 text-red-800 border border-red-200')) }}">
                        {{ ucfirst($competition->status) }}
                    </span>
                </div>
                @endforeach
                
                @if($recentCompetitions->isEmpty())
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-trophy text-3xl mb-3 opacity-50"></i>
                    <p class="font-medium">Belum ada lomba</p>
                    <p class="text-sm mt-1">Tidak ada lomba yang ditemukan</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">User Terbaru</h3>
            </div>
            <div class="p-6">
                @foreach($recentUsers as $user)
                <div class="flex items-center justify-between py-3 border-b last:border-b-0 hover:bg-gray-50 transition duration-150">
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <img src="{{ $user->avatar_url }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-10 h-10 rounded-full object-cover border border-gray-200"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6b7280&color=fff&size=100'">
                            @if($user->is_verified)
                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-semibold text-sm truncate">{{ $user->name }}</h4>
                            <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                            <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded whitespace-nowrap
                        {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 
                           ($user->role == 'mitra' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 
                           'bg-gray-100 text-gray-800 border border-gray-200') }}">
                        <i class="fas 
                            {{ $user->role == 'admin' ? 'fa-crown' : 
                               ($user->role == 'mitra' ? 'fa-user-tie' : 'fa-user') }} mr-1"></i>
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                @endforeach
                
                @if($recentUsers->isEmpty())
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-users text-3xl mb-3 opacity-50"></i>
                    <p class="font-medium">Belum ada user</p>
                    <p class="text-sm mt-1">Tidak ada user yang ditemukan</p>
                </div>
                @endif
            </div>
        </div>
    </div>


<!-- Chart.js sudah include di layout -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Registration Chart
    const registrationCtx = document.getElementById('registrationChart');
    if (registrationCtx) {
        new Chart(registrationCtx, {
            type: 'line',
            data: {
                labels: @json($registrationStats['labels'] ?? []),
                datasets: [{
                    label: 'Pendaftaran',
                    data: @json($registrationStats['data'] ?? []),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Pendaftaran: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                if (value % 1 === 0) {
                                    return value;
                                }
                            }
                        },
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Competition Status Chart
    const competitionCtx = document.getElementById('competitionStatusChart');
    if (competitionCtx) {
        new Chart(competitionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected', 'Draft', 'Active', 'Completed'],
                datasets: [{
                    data: [
                        {{ $competitionStatus['approved'] ?? 0 }},
                        {{ $competitionStatus['pending'] ?? 0 }},
                        {{ $competitionStatus['rejected'] ?? 0 }},
                        {{ $competitionStatus['draft'] ?? 0 }},
                        {{ $competitionStatus['active'] ?? 0 }},
                        {{ $competitionStatus['completed'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#10b981', // green
                        '#f59e0b', // yellow
                        '#ef4444', // red
                        '#6b7280', // gray
                        '#3b82f6', // blue
                        '#8b5cf6'  // purple
                    ],
                    borderWidth: 1,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    }

    // User Growth Chart (PER HARI)
    const userGrowthCtx = document.getElementById('userGrowthChart');
    if (userGrowthCtx) {
        new Chart(userGrowthCtx, {
            type: 'bar',
            data: {
                labels: @json($userGrowth['labels'] ?? []),
                datasets: [{
                    label: 'User Baru',
                    data: @json($userGrowth['data'] ?? []),
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.7)',
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `User baru: ${context.raw} orang`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah User',
                            font: {
                                size: 12
                            }
                        },
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                if (value % 1 === 0) {
                                    return value;
                                }
                            }
                        },
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Tanggal',
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection