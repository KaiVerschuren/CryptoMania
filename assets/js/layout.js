const refreshInterval = 30; // seconds
let timeLeft = refreshInterval;

window.adjustFooter = function () {
  console.log("adjustFooter called");

  var bodyHeight = $("body").outerHeight();
  var windowHeight = $(window).height();

  if (bodyHeight <= windowHeight) {
    $(".footer").addClass("fixed-footer");
  } else {
    $(".footer").removeClass("fixed-footer");
  }
};

$(document).ready(function () {
  adjustFooter();
});

$(window).on("resize", adjustFooter);

function renderCoins() {
  const tbody = document.querySelector("#coin-table tbody");

  // Show placeholder
  for (let i = 1; i <= 20; i++) {
    tbody.innerHTML += `
        <tr>
                    <th class="m-4">${i}</th>
                    ${"<td class='m-4'><div class='skeleton h-8'></div></td>".repeat(
                      6
                    )}
                    </td>
                    <th></th>
                </tr>
    `;
  }

  getCoins().then((coins) => {
    const template = document.getElementById("coin-template").innerHTML;
    let html = "";

    coins.forEach((item) => {
      item.shortLower = item.short.toLowerCase(); // add lowercase version
      html += Mustache.render(template, item);
    });

    tbody.innerHTML = html; // replace placeholder with actual data
    timeLeft = refreshInterval;
  });
}

function startCountdown() {
  const timerEl = document.getElementById("timeUntilRefresh");

  setInterval(() => {
    timerEl.textContent = timeLeft + "s";
    if (timeLeft > 0) timeLeft--;
  }, 1000);
}

function runOntimer() {
  renderCoins();
  setInterval(renderCoins, refreshInterval * 1000);
  startCountdown();
}

if (window.location.href.includes("coins.php")) {
  // runOntimer();
  renderCoins();
} else if (window.location.href.includes("wallet.php")) {
  renderWallet();
} else if (window.location.href.includes("coin.php")) {
  const urlParams = new URLSearchParams(window.location.search);
  const coinId = urlParams.get("id");
  renderSingleCoin(coinId);
}

function renderModalInfo(rank) {
  const modalBody = document.querySelector("#modal-container");
  toggleModal("#modal-container", "on");

  // Show skeleton while loading
  modalBody.innerHTML = `
    <div class="
            bg-base-200 mx-auto mt-0 md:mt-16 rounded-3xl
            px-8 py-8 w-fit max-w-[100vw] md:max-w-[80vw]
        ">
            <div class="">
                <div class="skeleton h-12 w-[60ch]"></div>
                <div class="flex gap-4 my-8 justify-evenly flex-wrap">
                    ${"<div class='w-64 h-32 p-4 rounded-xl shadow-lg flex flex-col gap-4'><div class='h-6 w-[10ch] skeleton'></div><div class='h-6 w-[20ch] skeleton'></div></div>".repeat(
                      4
                    )};
                </div>
                <div class="skeleton h-52 w-80%"></div>
            </div>
        </div>
  `;

  const now = Math.floor(Date.now());
  const sevenDaysAgo = now - 7 * 24 * 60 * 60 * 1000;

  getCoinByRank(rank, sevenDaysAgo, now).then((coin) => {
    const template = document.getElementById("modal-template").innerHTML;
    const html = Mustache.render(template, coin);
    modalBody.innerHTML = html;
    createChart(coin.history);
  });
}

function renderWallet() {
  const walletTable = document.querySelector("#wallet-table tbody");
  getWallet().then((wallet) => {
    const template = document.getElementById("wallet-template").innerHTML;
    let html = "";
    wallet.forEach((item) => {
      html += Mustache.render(template, item);
    });
    walletTable.innerHTML = html;
  });
}

function toggleModal(element, state) {
  if (state == "on") {
    $(element).show();
  } else if (state == "off") {
    $(element).hide();
  }
}

function renderSingleCoin(id) {
  const container = document.getElementById("coin-container");
  const template = document.getElementById("coin-template").innerHTML;
    getSingleCoin(id).then((singleCoin) => {
    // console.log(singleCoin);
    // const html = Mustache.render(template, singleCoin);
    // container.innerHTML = html;
  });
}

$(document).ready(function () {
  setTimeout(() => {
    $(".toast").hide();
  }, 3000); // 3 seconds
});
