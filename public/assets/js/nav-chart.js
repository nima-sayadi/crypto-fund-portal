/*
 * NAV history chart (Highstock) with Jalali (Persian calendar) date labels.
 * Data comes from a <script type="application/json" class="js-nav-chart-data"> block.
 */
(function () {
    'use strict';

    var container = document.querySelector('.js-nav-chart');
    var dataBlock = document.querySelector('.js-nav-chart-data');
    if (!container || !dataBlock || typeof Highcharts === 'undefined') {
        return;
    }

    var data = JSON.parse(dataBlock.textContent);

    Highcharts.setOptions({
        lang: { thousandsSep: ',', rangeSelectorZoom: 'بزرگ نمایی' },
        time: { useUTC: true }
    });

    // Render Highcharts date tokens in the Jalali calendar.
    function jalali(format) {
        return function (timestamp) {
            return new persianDate(timestamp).format(format);
        };
    }
    Highcharts.dateFormats = {
        a: jalali('dddd'), A: jalali('dddd'),
        d: jalali('DD'), e: jalali('D'),
        b: jalali('MMMM'), B: jalali('MMMM'),
        m: jalali('MM'), y: jalali('YY'), Y: jalali('YYYY'), W: jalali('ww')
    };

    Highcharts.stockChart(container, {
        chart: { style: { fontWeight: 'bold', fontFamily: 'IRANSans' } },
        title: { text: 'نمودار قیمت هر واحد' },
        credits: { enabled: false },
        exporting: { enabled: false },
        rangeSelector: {
            selected: 3,
            inputEnabled: false,
            buttons: [
                { type: 'month', count: 1, text: 'ماهیانه' },
                { type: 'month', count: 3, text: 'فصلی' },
                { type: 'month', count: 6, text: 'شش ماهه' },
                { type: 'ytd', text: 'امسال' },
                { type: 'year', count: 1, text: 'سالیانه' },
                { type: 'all', text: 'همه' }
            ],
            buttonTheme: {
                fill: '#066EA5', stroke: '#066EA5', width: 60, height: 25,
                style: { color: '#FFFFFF', fontSize: '12px', fontWeight: 'bold' },
                states: {
                    hover: { fill: '#333333', stroke: '#333333' },
                    select: { fill: '#CCCCCC', stroke: '#CCCCCC' }
                }
            }
        },
        xAxis: { labels: { format: '{value:%Y/%m/%d}' } },
        yAxis: {
            title: { text: 'قیمت (تتر)' },
            labels: { format: '{value:,.2f}' }
        },
        tooltip: { xDateFormat: '%A %Y/%m/%d', valueDecimals: 4 },
        series: [{ name: 'قیمت', type: 'area', data: data }]
    });
})();
