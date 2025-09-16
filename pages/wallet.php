<?php

include '../includes/layout.php';
top('Wallet');
?>

<main>
    <div class="overflow-x-auto w-[80vw] h-[80vh] mx-auto bg-content mt-4 lg:mt-8">
        <table class="table table-xs md:table-md table-pin-rows table-pin-cols" id="wallet-table">
            <thead>
                <tr>
                    <th></th>
                    <td>Coin</td>
                    <td>Price</td>
                    <td>Market Cap</td>
                    <td>Time Bought</td>
                    <th>More info</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td class="flex items-center gap-2">
                        <img src="../assets/img/bitcoin.png" alt="Bitcoin" class="w-6 h-6">
                        Bitcoin
                    </td>
                    <td>$100,000</td>
                    <td>$100,000,000</td>
                    <td>2021-01-01</td>
                    <td>
                        <a href="coin.php?id=1" class="btn btn-ghost btn-accent">More info</a>
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th></th>
                    <td>Coin</td>
                    <td>Price</td>
                    <td>Market Cap</td>
                    <td>Time Bought</td>
                    <th>More info</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</main>
<script id="wallet-template" type="x-tmpl-mustache">
    <tr>
        <td>{{number}}</td>
        <td class="flex items-center gap-2">
            <img src="../assets/img/{{coinId}}.png" alt="{{coinId}}" class="w-6 h-6">
            {{coinName}}
        </td>
        <td>{{coinPrice}}</td>
        <td>{{coinMarketCap}}</td>
        <td>{{timeFormatted}}</td>
        <td>
            <a href="coin.php?id={{id}}" class="btn btn-ghost btn-accent">More info</a>
        </td>
    </tr>
</script>

<?php
bottom();
