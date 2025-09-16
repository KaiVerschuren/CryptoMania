<?php

include '../includes/layout.php';
top('Coin');
?>

<main>
    <div class="mx-10 my-10 grid grid-cols-5 gap-6" id="coin-container">
        <div class="col-span-3 px-4 py-2 bg-base-300 rounded-2xl shadow-xl">
            <h1 class="text-3xl font-extrabold">Current Coin</h1>
        </div>
        <div class="col-span-2 px-4 py-2 bg-base-300 rounded-2xl shadow-xl">
            <h1 class="text-3xl font-extrabold">Add - Remove</h1>
        </div>
    </div>
</main>
<script id="coin-template" type="x-tmpl-mustache">
    <!-- <h1 class="text-xl">Coin: {{coinShort}}</h1> -->
</script>
<?php
bottom();
