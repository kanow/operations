function getDatasetElements(chartId, selector)
{
    return document.querySelectorAll('.' + CSS.escape(chartId) + '.dataset ' + selector);
}
function generateLabelsFromTable(chartId)
{
    var labels = [];
    getDatasetElements(chartId, '.chart-label').forEach(function(label) {
        labels.push(label.textContent);
    });
    return labels;
}
function generateDataSetsFromTable(chartId)
{
    var datasets = [];
    getDatasetElements(chartId, '.data-row').forEach(function(row) {
        var labelElement = row.querySelector('.data-row-label');
        var data = [];
        row.querySelectorAll('.data-row-data').forEach(function(col) {
            data.push(col.textContent);
        });
        datasets.push({
            label: labelElement ? labelElement.textContent : '',
            backgroundColor: labelElement ? labelElement.getAttribute('data-color') : null,
            data: data,
            stack: 'group1'
        });
    });
    return datasets;
}

var charts = document.getElementsByClassName("operations-chart");
Object.keys(charts).forEach(function(key) {
    var chartId = charts[key].id;

    var ctx = document.getElementById(chartId).getContext('2d');
    var myChart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'bar',
        data: {
            labels : generateLabelsFromTable(chartId),
            datasets : generateDataSetsFromTable(chartId)
        },
        // Configuration options go here
        options: {
            events: ['mousemove'],
            legend: {
                position: 'bottom',
                labels: {
                }
            },
            tooltips: {
                backgroundColor:'rgba(255,0,0,0.8)'
            },
            scales: {
                yAxes: [{
                    ticks: {
                        // suggestedMax: 20,
                    }
                }]
            }
        }
    });
});
