<?php

include '../includes/layout.php';
top('Coins');
?>

<main>
    <!-- <button class="btn" onclick="renderModalInfo('dogecoin')">open modal</button> -->
    <div id="modal-container" class="w-[100vw] h-[100vh] z-10 absolute top-0 left-0 backdrop-blur-xl" style="display: none;">

    </div>
    <div class="overflow-x-auto w-[80vw] h-[80vh] mx-auto bg-content mt-4 lg:mt-8">
        <table class="table table-xs md:table-md table-pin-rows table-pin-cols table-zebra" id="coin-table">
            <thead>
                <tr>
                    <th id="timeUntilRefresh"></th>
                    <td>Short</td>
                    <td>Coin</td>
                    <td>Price</td>
                    <td>Market Cap</td>
                    <td>%24hr</td>
                    <td>More info</td>
                    <th></th>
                </tr>
            </thead>
            <tbody>

            </tbody>
            <tfoot>
                <tr>
                    <th id="timeUntilRefresh"></th>
                    <td>Short</td>
                    <td>Coin</td>
                    <td>Price</td>
                    <td>Market Cap</td>
                    <td>%24hr</td>
                    <td>More info</td>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

</main>
<script id="coin-template" type="x-tmpl-mustache">
    <tr>
        <th>{{rank}}</th>
        <td class="flex items-center gap-2">
            <img src="../assets/img/{{id}}.png" 
            alt="{{id}}" class="w-6 h-6">
            {{short}}
        </td>
        <td>{{coin}}</td>
        <td>{{price}}</td>
        <td>{{marketCap}}</td>
        <td>{{change24h}}</td>
        <td><button class="btn" onclick="renderModalInfo('{{id}}')">Details</button></td>
        <th>{{rank}}</th>
    </tr>
</script>
<script id="modal-template" type="x-tmpl-mustache">
    <div class="
            bg-base-200 mx-auto mt-0 md:mt-16 rounded-3xl
            px-8 py-8 w-fit max-w-[100vw] md:max-w-[80vw]
        ">
            <h1 class="text-4xl font-bold">{{rank}} - {{coin}}</h1>
            <div class="flex gap-4 my-8 justify-evenly flex-wrap">
                <div class="bg-base-300 w-64 h-32 p-4 rounded-xl shadow-lg">
                    <h2>
                        <span class="text-2xl font-bold">Price</span>
                    </h2>
                    <span class="text-md">{{short}} to <span class="text-accent font-bold">USD</span>: 1 {{coin}} = <span class="text-accent font-bold">{{price}} | {{change24h}}</span></span>
                </div>
                <div class="bg-base-300 w-64 h-32 p-4 rounded-xl shadow-lg">
                    <h2>
                        <span class="text-2xl font-bold">Market Cap</span>
                    </h2>
                    <span class="text-md"><span class="text-accent font-bold">{{marketCap}}</span></span>
                </div>
                <div class="bg-base-300 w-64 h-32 p-4 rounded-xl shadow-lg">
                    <h2>
                        <span class="text-2xl font-bold">Volume (24Hr)</span>
                    </h2>
                    <span class="text-md"><span class="text-accent font-bold">{{volumeUsd24Hr}}</span></span>
                </div>
                <div class="bg-base-300 w-64 h-32 p-4 rounded-xl shadow-lg">
                    <h2>
                        <span class="text-2xl font-bold">Supply</span>
                    </h2>
                    <span class="text-md"><span class="text-accent font-bold">{{supply}}</span></span>
                </div>
            </div>
            <div class="">
                <canvas id="modalChart" class=""></canvas>
            </div>
            <div class="flex justify-end mt-8 gap-4">
                <button class="btn btn-accent btn-outline" 
                    onclick="addToWallet(
                        '{{id}}', 
                        '{{rank}}', 
                        '{{coin}}', 
                        '{{short}}', 
                        '{{price}}', 
                        '{{marketCap}}'
                    )">
                    Add to wallet
                </button>
                <button class="btn btn-accent btn-outline" onclick="toggleModal('#modal-container', 'off')">Close</button>
            </div>
        </div>
</script>

<script>
</script>

<?php
bottom();
