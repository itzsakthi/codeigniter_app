<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2 style="display:flex;justify-content:space-between;align-items:center;">
    Route & Pickup Point Merge
    <button id="addBtn">+</button>
</h2>

<table border="1" width="90%">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Route</th>
            <th>Pickup Points</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($merges)) : ?>
        <?php foreach ($merges as $i => $merge) : ?>
            <tr
                data-id="<?= $merge['id'] ?>"
                data-route="<?= $merge['route_id'] ?>"
                data-pickups="<?= $merge['pickup_point_ids'] ?>"
            >
                <td><?= $i + 1 ?></td>
                <td><?= esc($merge['route_name']) ?></td>
                <td><?= esc($merge['pickup_names']) ?></td>
                <td>
                    <button class="editBtn">Edit</button>
                    <button class="deleteBtn">Delete</button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td style="text-align: center; color:blue" colspan="4">No records found</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<!-- POPUP -->
<div id="mergeModal" style="
    display:none;
    position:fixed;
    top:25%;
    left:35%;
    background:#fff;
    border:1px solid #000;
    padding:20px;
    width:400px;
">
    <h3 id="modalTitle">Add Merge</h3>

    <form id="mergeForm">
        <?= csrf_field() ?>
        <input type="hidden" id="merge_id">

        <label>Route</label><br>
        <select name="route_id" id="route_id" required>
            <option value="">Select Route</option>
            <?php foreach ($routes as $route) : ?>
                <option value="<?= $route['id'] ?>">
                    <?= esc($route['route_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Pickup Points</label><br>
        <?php foreach ($points as $point) : ?>
            <label>
                <input type="checkbox" name="pickup_points[]" value="<?= $point['id'] ?>">
                <?= esc($point['point_name']) ?>
            </label><br>
        <?php endforeach; ?>

        <br>

        <button type="submit">Save</button>
        <button type="button" id="closeModal">Cancel</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
/* ADD */
$('#addBtn').on('click', function () {
    $('#modalTitle').text('Add Merge');
    $('#merge_id').val('');
    $('#route_id').val('');
    $('input[name="pickup_points[]"]').prop('checked', false);
    $('#mergeModal').show();
});

/* CLOSE */
$('#closeModal').on('click', function () {
    $('#mergeModal').hide();
});

/* SAVE (ADD / UPDATE) */
$('#mergeForm').on('submit', function (e) {
    e.preventDefault();

    var id  = $('#merge_id').val();
    var url = id
        ? '/route-pickup-merge/update/' + id
        : '/route-pickup-merge/store';

    $.ajax({
        url: url,
        type: 'POST',
        data: $(this).serialize(),
        success: function () {
            location.reload();
        }
    });
});

/* EDIT */
$('.editBtn').on('click', function () {
    var row = $(this).closest('tr');

    $('#modalTitle').text('Edit Merge');
    $('#merge_id').val(row.data('id'));
    $('#route_id').val(row.data('route'));

    var selected = row.data('pickups').toString().split(',');
    $('input[name="pickup_points[]"]').each(function () {
        $(this).prop('checked', selected.includes($(this).val()));
    });

    $('#mergeModal').show();
});

/* DELETE */
$('.deleteBtn').on('click', function () {
    if (!confirm('Delete this mapping?')) return;

    var id = $(this).closest('tr').data('id');

    $.ajax({
        url: '/route-pickup-merge/delete/' + id,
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
