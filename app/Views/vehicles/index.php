<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2 style="display:flex;justify-content:space-between;align-items:center;">
    Vehicle
    <button id="addBtn">+</button>
</h2>

<table border="1" width="95%">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Vehicle Name</th>
            <th>Routes</th>
            <th>Driver Name</th>
            <th>Created On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($vehicles)) : ?>
        <?php foreach ($vehicles as $i => $v) : ?>
            <tr
                data-id="<?= $v['id'] ?>"
                data-routes="<?= $v['routes'] ?>"
            >
                <td><?= $i + 1 ?></td>
                <td class="vehicle-name"><?= esc($v['vehicle_name']) ?></td>
                <td><?= esc($v['route_names']) ?></td>
                <td class="driver-name"><?= esc($v['driver_name']) ?></td>
                <td><?= $v['created_at'] ?></td>
                <td>
                    <button class="editBtn">Edit</button>
                    <button class="deleteBtn">Delete</button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr><td style="text-align: center; color:blue" style="text-align: center; color:blue" colspan="6">No vehicles found</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<div id="vehicleModal" class="card" style="
    display:none;
    position:fixed;
    top:25%;
    left:35%;
    background:#fff;
    border:1px solid #000;
    padding:20px;
    width:400px;
">
    <h3 id="modalTitle">Add Vehicle</h3>

    <form id="vehicleForm">
        <?= csrf_field() ?>
        <input type="hidden" id="vehicle_id">

        <label>Vehicle Name</label><br>
        <input type="text" name="vehicle_name" id="vehicle_name" required>
        <br><br>

        <label>Routes</label><br>
        <?php foreach ($routes as $route) : ?>
            <label>
                <input type="checkbox" name="routes[]" value="<?= $route['id'] ?>">
                <?= esc($route['route_name']) ?>
            </label><br>
        <?php endforeach; ?>
        <br>

        <label>Driver Name</label><br>
        <input type="text" name="driver_name" id="driver_name" required>
        <br><br>

        <button type="submit">Save</button>
        <button type="button" id="closeModal">Cancel</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$('#addBtn').on('click', function () {
    $('#modalTitle').text('Add Vehicle');
    $('#vehicleForm')[0].reset();
    $('#vehicle_id').val('');
    $('input[name="routes[]"]').prop('checked', false);
    $('#vehicleModal').show();
});

$('#closeModal').on('click', function () {
    $('#vehicleModal').hide();
});

$('#vehicleForm').on('submit', function (e) {
    e.preventDefault();

    var id  = $('#vehicle_id').val();
    var url = id ? '/vehicles/update/' + id : '/vehicles/store';

    $.ajax({
        url: url,
        type: 'POST',
        data: $(this).serialize(),
        success: function () {
            location.reload();
        }
    });
});

$('.editBtn').on('click', function () {
    var row = $(this).closest('tr');

    $('#modalTitle').text('Edit Vehicle');
    $('#vehicle_id').val(row.data('id'));
    $('#vehicle_name').val(row.find('.vehicle-name').text());
    $('#driver_name').val(row.find('.driver-name').text());

    var selected = row.data('routes').toString().split(',');
    $('input[name="routes[]"]').each(function () {
        $(this).prop('checked', selected.includes($(this).val()));
    });

    $('#vehicleModal').show();
});

$('.deleteBtn').on('click', function () {
    if (!confirm('Delete this vehicle?')) return;

    var id = $(this).closest('tr').data('id');

    $.ajax({
        url: '/vehicles/delete/' + id,
        type: 'POST',
        data: {
            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
        },
        success: function () {
            location.reload();
        }
    });
});
</script>

<?= $this->endSection() ?>
