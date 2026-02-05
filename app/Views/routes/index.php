<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2 style="display:flex;justify-content:space-between;align-items:center;">
    Routes
    <button id="addBtn">+</button>
</h2>

<table border="1" width="60%">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Route</th>
            <th>Created On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="routeBody">
    <?php if (!empty($routes)) : ?>
        <?php foreach ($routes as $i => $route) : ?>
            <tr data-id="<?= $route['id'] ?>">
                <td><?= $i + 1 ?></td>
                <td class="route-name"><?= esc($route['route_name']) ?></td>
                <td><?= $route['created_at'] ?></td>
                <td>
                    <button class="editBtn">Edit</button>
                    <button class="deleteBtn">Delete</button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr><td style="text-align: center; color:blue" colspan="4">No routes found</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<!-- POPUP (ADD / EDIT) -->
<div id="routeModal" style="display:none;position:fixed;top:30%;left:40%;background:#fff;border:1px solid #000;padding:20px;">
    <h3 id="modalTitle">Add Route</h3>

    <form id="routeForm">
        <?= csrf_field() ?>
        <input type="hidden" id="route_id" name="id">

        <label>Route</label><br>
        <input type="text" name="route_name" id="route_name" required>
        <br><br>

        <button type="submit">Save</button>
        <button type="button" id="closeModal">Cancel</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
// OPEN ADD POPUP
$('#addBtn').on('click', function () {
    $('#modalTitle').text('Add Route');
    $('#route_id').val('');
    $('#route_name').val('');
    $('#routeModal').show();
});

// CLOSE POPUP
$('#closeModal').on('click', function () {
    $('#routeModal').hide();
});

// ADD / UPDATE
$('#routeForm').on('submit', function (e) {
    e.preventDefault();

    var id  = $('#route_id').val();
    var url = id ? '/routes/update/' + id : '/routes/store';

    console.log(url);
    
    $.ajax({
        url: url,
        type: 'POST',
        data: $(this).serialize(),
        success: function () {
            location.reload();
        }
    });
});

// EDIT
$('.editBtn').on('click', function () {
    var row = $(this).closest('tr');

    $('#modalTitle').text('Edit Route');
    $('#route_id').val(row.data('id'));
    $('#route_name').val(row.find('.route-name').text());
    $('#routeModal').show();
});

// DELETE
$('.deleteBtn').on('click', function () {
    if (!confirm('Delete this route?')) return;

    var id = $(this).closest('tr').data('id');

    $.ajax({
        url: '/routes/delete/' + id,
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