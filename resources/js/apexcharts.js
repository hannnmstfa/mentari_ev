import ApexCharts from "apexcharts";

document.addEventListener("DOMContentLoaded", () => {
    const chartData = JSON.parse(
        document.getElementById("chart-data").getAttribute("data")
    );

    // Apex Doughnut Chart
    const options = {
        chart: {
            height: 300,
            width: 300,
            type: "donut",
            zoom: { enabled: false },
        },
        plotOptions: {
            pie: {
                donut: { size: "76%" },
            },
        },
        series: chartData.series,
        labels: chartData.labels,
        legend: { show: false },
        dataLabels: { enabled: false },
        stroke: { width: 5 },
        grid: {
            padding: {
                top: -12,
                bottom: -11,
                left: -12,
                right: -12,
            },
        },
        states: {
            hover: {
                filter: {
                    type: "none",
                },
            },
        },
        tooltip: {
            enabled: true,
            custom: function (props) {
                const seriesIndex = props.seriesIndex;
                const value = props.w.config.series[seriesIndex];
                return `<div class="bg-gray-800 text-white p-2 rounded">
                            <span>${props.w.config.labels[seriesIndex]}: ${value}</span>
                        </div>`;
            },
        },
        colors: ["#3b82f6", "#22d3ee"],
    };

    const chart = new ApexCharts(
        document.querySelector("#hs-doughnut-chart"),
        options
    );
    chart.render();

    // Display transaction counts below the chart
    const transactionCounts = document.querySelector(".transaction-counts");
    transactionCounts.innerHTML = `
        <div class="flex gap-x-4 mt-3">
            <div class="inline-flex items-center">
                <span class="size-2.5 inline-block bg-blue-600 rounded-sm me-2"></span>
                <span class="text-[13px] text-gray-600">Transaksi Jual: ${chartData.series[0]}</span>
            </div>
            <div class="inline-flex items-center">
                <span class="size-2.5 inline-block bg-cyan-500 rounded-sm me-2"></span>
                <span class="text-[13px] text-gray-600">Transaksi Service: ${chartData.series[1]}</span>
            </div>
        </div>
    `;
});
