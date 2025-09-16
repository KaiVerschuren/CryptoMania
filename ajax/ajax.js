function getCoins() {
    return $.get('../ajax/fetchCoins.php');
}

function getCoinByRank(rank, startTimestamp, endTimestamp) {
    return $.get('../ajax/fetchCoinInfo.php', { rank: rank, start: startTimestamp, end: endTimestamp });
}

function addToWallet(coinId, rank, coin, short, price, marketCap) {
    $.post('../ajax/addToWallet.php', {
        coinId: coinId,
        rank: rank,
        coin: coin,
        short: short,
        price: price,
        marketCap: marketCap
    }, function(response) {
        console.log(response);
        window.location.href = '../pages/wallet.php';
    });
}

function getWallet() {
    console.log($.get('../ajax/getWallet.php'));
    return $.get('../ajax/getWallet.php');
}

function getSingleCoin(id) {
    return $.get('../ajax/getSingleCoin.php', { id: id });
}
