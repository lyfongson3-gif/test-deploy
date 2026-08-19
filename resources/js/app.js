import "./bootstrap";

import Alpine from "alpinejs";
import Chart from "chart.js/auto";
import ChartDataLabels from "chartjs-plugin-datalabels";

window.Alpine = Alpine;

Alpine.start();

const salesChart = document.getElementById("salesChart");

if (salesChart) {
    new Chart(salesChart, {
        type: "line",

        data: {
            labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],

            datasets: [
                {
                    label: "Sales",
                    data: [1200, 1900, 1500, 2800, 2400, 3200, 3800],

                    tension: 0.4,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 3,
                },
            ],
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false,
                },
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function (value) {
                            return "$" + value.toLocaleString();
                        },
                    },
                },
            },
        },
    });
}

const orderStatusChart = document.getElementById("orderStatusChart");

if (orderStatusChart) {
    new Chart(orderStatusChart, {
        type: "doughnut",

        data: {
            labels: ["Completed", "Pending", "Cancelled", "Refunded"],

            datasets: [
                {
                    data: [68, 18, 9, 5],

                    borderWidth: 0,
                },
            ],
        },

        plugins: [ChartDataLabels],

        options: {
            responsive: true,
            maintainAspectRatio: false,

            cutout: "65%",

            plugins: {
                legend: {
                    position: "bottom",
                },

                datalabels: {
                    formatter: (value) => {
                        return value + "%";
                    },

                    font: {
                        weight: "bold",
                        size: 14,
                    },
                },
            },
        },
    });
}