// document.addEventListener("DOMContentLoaded", function () {
//   const ctx = document.getElementById("modalChart");

//   // TODO: replace with api data
//   const days = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
//   const prices = [28500, 29000, 28750, 29500, 29200, 30000, 29800];

//   new Chart(ctx, {
//     type: "line", // line chart coolio
//     data: {
//       labels: days,
//       datasets: [
//         {
//           label: "BTC Price (USD)",
//           data: prices,
//           borderColor: "#f471b5",
//           backgroundColor: "#f471b533",
//           tension: 0.3, // smoothing. 0 is harsh and 4-5 is too much
//           fill: true,
//         },
//       ],
//     },
//     options: {
//       responsive: true,
//       plugins: {
//         legend: { display: true, position: "top" },
//         tooltip: { mode: "index", intersect: false },
//       },
//       scales: {
//         y: {
//           beginAtZero: false,
//           ticks: { callback: (value) => "$" + value.toLocaleString() },
//         },
//       },
//     },
//   });
// });
function createChart(data) {
  const ctx = document.getElementById("modalChart");

  // Extract labels and prices from history array
  const labels = data.map(entry => {
    const date = new Date(entry.time);
    return date.toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric' });
  });

  const prices = data.map(entry => parseFloat(entry.priceUsd));

  new Chart(ctx, {
    type: "line",
    data: {
      labels,
      datasets: [
        {
          label: "BTC Price (USD)",
          data: prices,
          borderColor: "#f471b5",
          backgroundColor: "#f471b533",
          tension: 0.3,
          fill: true,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: true, position: "top" },
        tooltip: { mode: "index", intersect: false },
      },
      scales: {
        y: {
          beginAtZero: false,
          ticks: {
            callback: (value) => "$" + value.toLocaleString()
          }
        },
      },
    },
  });
}


