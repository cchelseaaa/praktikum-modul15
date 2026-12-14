@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4 mb-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="border rounded-3 p-3 bg-white h-100">
                    <h5>Jumlah Karyawan per Posisi</h5>
                    <canvas id="employeeChart"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="border rounded-3 p-3 bg-white h-100">
                    <h5>Jumlah Karyawan per Kelompok Umur</h5>
                    <div class="mx-auto" style="position: relative; height: 250px; width: 250px;">
                        <canvas id="ageChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        new Chart(document.getElementById('employeeChart'), {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($counts),
                }],
            },
        });

        new Chart(document.getElementById('ageChart'), {
            type: 'doughnut',
            data: {
                labels: @json($ageLabels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($ageCounts),
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)'
                    ],
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
            },
        });
    </script>
@endpush
