<main class="max-w-[1600px] mx-auto px-6 py-8 w-full flex-1 flex flex-col gap-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch lg:h-[650px]">
        <div class="lg:col-span-5 flex flex-col gap-6 h-full">
            <?php 
                include "src/views/pages/chart.php"; 
            ?>
        </div>

        <div class="lg:col-span-7 flex flex-col h-full">
            <?php 
                include "src/views/pages/priority.php"; 
            ?>
        </div>

    </div>

    <?php
        include "src/views/pages/edit.php";
    ?>

    <?php
        include "src/views/pages/logs.php";
    ?>
</main>

<?php 
    include 'src/views/pages/form.php'; 
?>