<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2 style="display:flex;justify-content:space-between;align-items:center;">
    Pickup Points
    <button id="addBtn">+</button>
</h2>

<table border="1" width="60%">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Pickup Point</th>
            <th>Created On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($points)) : ?>
        <?php foreach ($points as $i => $point) : ?>
            <tr data-id="<?= $point['id'] ?>">
                <td><?= $i + 1 ?></td>
                <td class="point-name"><?= esc($point['point_name']) ?></td>
                <td><?= $point['created_at'] ?? '' ?></td>
                <td>
                    <button class="editBtn">Edit</button>
                    <button class="deleteBtn">Delete</button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td style="text-align: center; color:blue" colspan="4">No pickup points found</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<!-- POPUP (ADD / EDIT) -->
<div id="pointModal" style="
    display:none;
    position:fixed;
    top:30%;
    left:40%;
    background:#fff;
    border:1px solid #000;
    padding:20px;
">
    <h3 id="modalTitle">Add Pickup Point</h3>

    <form id="pointForm">
        <?= csrf_field() ?>
        <input type="hidden" id="point_id" name="id">

        <label>Pickup Point</label><br>
        <input type="text" name="point_name" id="point_name" required>
        <br><br>

        <button type="submit">Save</button>
        <button type="button" id="closeModal">Cancel</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
/* OPEN ADD POPUP */
$('#addBtn').on('click', function () {
    $('#modalTitle').text('Add Pickup Point');
    $('#point_id').val('');
    $('#point_name').val('');
    $('#pointModal').show();
});

/* CLOSE POPUP */
$('#closeModal').on('click', function () {
    $('#pointModal').hide();
});

/* ADD / UPDATE */
$('#pointForm').on('submit', function (e) {
    e.preventDefault();

    var id  = $('#point_id').val();
    var url = id ? '/pickup-points/update/' + id : '/pickup-points/store';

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

    $('#modalTitle').text('Edit Pickup Point');
    $('#point_id').val(row.data('id'));
    $('#point_name').val(row.find('.point-name').text());
    $('#pointModal').show();
});

/* DELETE */
$('.deleteBtn').on('click', function () {
    if (!confirm('Delete this pickup point?')) return;

    var id = $(this).closest('tr').data('id');

    $.ajax({
        url: '/pickup-points/delete/' + id,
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
