<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Report</h2>

<form id="filterForm">
    <?= csrf_field() ?>

    <label>Vehicle</label><br>
    <?php foreach ($vehicles as $v) : ?>
        <label>
            <input type="checkbox" name="vehicles[]" value="<?= $v['id'] ?>">
            <?= esc($v['vehicle_name']) ?>
        </label>
    <?php endforeach; ?>

    <br><br>

    <label>Routes</label><br>
    <?php foreach ($routes as $r) : ?>
        <label>
            <input type="checkbox" name="routes[]" value="<?= $r['id'] ?>">
            <?= esc($r['route_name']) ?>
        </label>
    <?php endforeach; ?>

    <br><br>

    <label>Driver Name</label><br>
    <input type="text" name="driver">

    <br><br>

    <button style="color:white; background-color: green; border-radius:5%; border:none;"  type="submit">Apply Filter</button>
</form>

<hr>

<table border="1" width="100%">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Vehicle Name</th>
            <th>Routes</th>
            <th>Pickup Points</th>
            <th>Driver Name</th>
        </tr>
    </thead>
    <tbody id="reportBody">
        <tr>
            <td style="text-align: center; color:blue" colspan="12">Apply filter to view data</td>
        </tr>
    </tbody>
</table>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$('#filterForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: '/report/filter',
        type: 'POST',
        data: $(this).serialize(),
        success: function (rows) {
            var html = '';

            if (rows.length === 0) {
                html = '<tr><td style="text-align: center; color:blue" colspan="5">No records found</td></tr>';
            } else {
                $.each(rows, function (i, r) {
                    html += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${r.vehicle_name}</td>
                            <td>${r.routes}</td>
                            <td>${r.pickup_points}</td>
                            <td>${r.driver_name}</td>
                        </tr>
                    `;
                });
            }

            $('#reportBody').html(html);
        }
    });
});
</script>

<?= $this->endSection() ?>
