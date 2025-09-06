@extends('part.navbar')
@section('content')

<figure class="highcharts-figure">
    <div id="container" style="margin-top: 10%;"></div>
</figure>

<script type="text/javascript">
    var riwayat_pinjam = <?php echo json_encode($riwayat_pinjam) ?>;
    console.log(riwayat_pinjam);

    Highcharts.chart('container', {
        title: {
            text: 'Grafik Peminjaman Buku'
        },
        subtitle: {
            text: 'Pengadilan Militer Tinggi 3 Surabaya'
        },
        xAxis: {
            categories: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
                'October', 'November', 'December'
            ]
        },
        yAxis: {
            title: {
                text: 'Banyaknya Peminjaman Buku'
            }
        },
        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'middle'
        },
        plotOptions: {
            series: {
                allowPointSelect: true
            }
        },
        series: [{
            name: 'buku',
            data: riwayat_pinjam
        }],
        responsive: {
            rules: [{
                condition: {
                    maxWidth: 500
                },
                chartOptions: {
                    legend: {
                        layout: 'horizontal',
                        align: 'center',
                        verticalAlign: 'bottom'
                    }
                }
            }]
        }
    });
</script>


@endsection