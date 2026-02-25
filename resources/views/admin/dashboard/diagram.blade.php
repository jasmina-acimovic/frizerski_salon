@extends('layouts.admin')

@section('main')
    <div id="chart_div" style="width: 80%; height: 400px; margin-top: 40px;"></div>

    <script type="text/javascript">
        // Callback function to draw the chart
        google.charts.load('current', {
            'packages': ['corechart']
        });
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var zaradaPoMesecima = @json($zaradaPoMesecima);

            // Prepare the data in the format required by Google Charts
            var data = new google.visualization.DataTable();
            data.addColumn('string', 'Month');
            data.addColumn('number', 'Zarada');
            data.addColumn({ type: 'string', role: 'tooltip', 'p': { 'html': true } });

            var monthNames = ['Januar', 'Februar', 'Mart', 'April', 'Maj', 'Jun',
                              'Jul', 'Avgust', 'Septembar', 'Oktobar', 'Novembar', 'Decembar'];

            zaradaPoMesecima.forEach(function(zarada) {
                var monthIndex = parseInt(zarada.mesec) - 1;
                var zaradaValue = parseFloat(zarada.ukupna_zarada);
                var formattedZarada = zaradaValue.toLocaleString('sr-SR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                data.addRow([monthNames[monthIndex], zaradaValue, `<div style="padding:5px;">${formattedZarada} RSD</div>`]);
            });

            var options = {
                title: 'Zarada po mesecima',
                hAxis: {
                    title: 'Meseci'
                },
                vAxis: {
                    title: 'Zarada (RSD)',
                    minValue: 0,
                    format: '##.##',
                    viewWindow: {
                        min: 0
                    }
                },
                bar: {
                    groupWidth: '10%'
                },
                legend: {
                    position: "none"
                },
                tooltip: { isHtml: true }, // Enable HTML tooltips

            };

            // Instantiate and draw the chart
            var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'));
            chart.draw(data, options);
        }
    </script>
@endsection
