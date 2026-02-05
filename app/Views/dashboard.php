<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Dashboard</h2>

<div style="display:flex;gap:20px;margin-top:20px;">

    <div class="card" style="
        border:1px solid #000;
        padding:20px;
        width:200px;
    ">
        <h3>Vehicles</h3>
        <p style="font-size:24px;"><?= $vehicleCount ?></p>
    </div>

    <div class="card" style="
        border:1px solid #000;
        padding:20px;
        width:200px;
    ">
        <h3>Routes</h3>
        <p style="font-size:24px;"><?= $routeCount ?></p>
    </div>

</div>

<?= $this->endSection() ?>
