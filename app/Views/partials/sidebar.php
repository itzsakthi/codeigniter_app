<?php
$current = service('uri')->getSegment(1);
?>

<div class="sidebar">
    <div class="menu-title">Transport Panel</div>

    <div class="menu">
        <a href="/dashboard" class="<?= $current == 'dashboard' ? 'active' : '' ?>">Dashboard</a>

        <a href="/routes" class="<?= $current == 'routes' ? 'active' : '' ?>">Route</a>

        <a href="/pickup-points" class="<?= $current == 'pickup-points' ? 'active' : '' ?>">Pickup Point</a>

        <a href="/route-pickup-merge" class="<?= $current == 'route-pickup-merge' ? 'active' : '' ?>">
            Route & Pickup Merge
        </a>

        <a href="/vehicles" class="<?= $current == 'vehicles' ? 'active' : '' ?>">Vehicle</a>

        <a href="/reports" class="<?= $current == 'reports' ? 'active' : '' ?>">Report</a>
    </div>
</div>
