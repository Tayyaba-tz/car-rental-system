<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
$title = 'Dashboard'; require __DIR__ . '/includes/header.php';
$labels = ['Rental code','Car','Customer','Phone','Email','Start','Return','Daily rate','Deposit','Deposit status','Deduction','Rental status','Damage checklist','Notes'];
$types = ['email'=>'email','phone'=>'tel','start_date'=>'date','return_date'=>'date','daily_rate'=>'number','deposit'=>'number','deduction'=>'number'];
$cars = db()->query('SELECT id, name FROM cars ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
$select = ['car_id'=>$cars, 'deposit_status'=>array_combine(DEPOSIT_STATUS, DEPOSIT_STATUS), 'rental_status'=>array_combine(RENTAL_STATUS, RENTAL_STATUS)];
?>
<main class="container-fluid p-4">
  <h1 class="h3">Dashboard</h1>
  <div class="row g-3 mb-4"><?php foreach (['total'=>'Total rentals','out'=>'Cars out now','held'=>'Deposits held (Rs)'] as $id => $l): ?>
    <div class="col-sm-4 col-lg-3"><div class="card text-bg-primary"><div class="card-body"><div><?= $l ?></div><div class="display-6" id="<?= $id ?>">0</div></div></div></div><?php endforeach ?></div>
  <div class="card" id="rentals"><div class="card-header d-flex justify-content-between align-items-center"><h2 class="h5 mb-0">Manage rentals</h2><button class="btn btn-success" id="add">Add Rental</button></div>
    <div class="card-body"><div class="table-responsive"><table id="table" class="table table-striped table-hover text-nowrap w-100">
      <thead><tr><?php foreach ($labels as $l): ?><th><?= e($l) ?></th><?php endforeach ?><th>Actions</th></tr></thead></table></div></div></div>
</main>
<div class="modal fade" id="modal" tabindex="-1"><div class="modal-dialog modal-lg"><form class="modal-content" id="form">
  <div class="modal-header"><h2 class="modal-title h5" id="heading"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div id="formError" class="alert alert-danger d-none"></div><input type="hidden" name="id"><div class="row g-3">
    <?php foreach (FIELDS as $i => $f): ?>
      <div class="<?= $f === 'damages' || $f === 'notes' ? 'col-12' : 'col-md-6' ?>"><label class="form-label" for="<?= $f ?>"><?= e($labels[$i]) ?></label>
      <?php if ($f === 'damages'): ?><div><?php foreach (DAMAGES as $x): ?><div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="damages[]" value="<?= $x ?>" id="d<?= $x ?>"><label class="form-check-label" for="d<?= $x ?>"><?= $x ?></label></div><?php endforeach ?></div>
      <?php elseif (isset($select[$f])): ?><select class="form-select" id="<?= $f ?>" name="<?= $f ?>" required><option value="">Select</option><?php foreach ($select[$f] as $v => $o): ?><option value="<?= e($v) ?>"><?= e($o) ?></option><?php endforeach ?></select>
      <?php else: ?><input class="form-control" id="<?= $f ?>" name="<?= $f ?>" type="<?= $types[$f] ?? 'text' ?>" min="0" maxlength="255" <?= $f === 'notes' ? '' : 'required' ?>><?php endif ?></div>
    <?php endforeach ?>
  </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" id="save">Save rental</button></div>
</form></div></div>
<div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast" id="toast"><div class="toast-body" id="message"></div></div></div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
const csrf = <?= json_encode($_SESSION['csrf']) ?>, fields = <?= json_encode(FIELDS) ?>;
$.ajaxSetup({ headers: { 'X-CSRF-Token': csrf } });
const modal = new bootstrap.Modal('#modal'), text = $.fn.dataTable.render.text();
function toast(msg, ok) {
  $('#toast').removeClass('text-bg-success text-bg-danger').addClass(ok ? 'text-bg-success' : 'text-bg-danger');
  $('#message').text(msg); bootstrap.Toast.getOrCreateInstance('#toast').show();
}
const fail = x => x.status === 401 ? location.href = 'login.php' : toast(x.responseJSON?.message || 'Server error.', false);
$.fn.dataTable.ext.errMode = () => toast('Could not load rentals.', false);
const table = $('#table').DataTable({
  ajax: 'api/fetch_rentals.php', autoWidth: false, order: [],
  columns: [...fields.map(f => ({ data: f === 'car_id' ? 'car_name' : f, render: text })), { data: 'id', orderable: false, searchable: false,
    render: id => `<button class="btn btn-sm btn-warning edit" data-id="${Number(id)}">Edit</button> <button class="btn btn-sm btn-danger delete" data-id="${Number(id)}">Delete</button>` }]
});
table.on('xhr', (e, s, json) => {
  if (!json) return;
  $('#total').text(json.data.length);
  $('#out').text(json.data.filter(r => r.rental_status === 'Out').length);
  $('#held').text(json.data.filter(r => r.deposit_status === 'Held').reduce((n, r) => n + Number(r.deposit), 0).toLocaleString());
});
function open(title, row = {}) {
  $('#form')[0].reset(); $('#formError').addClass('d-none'); $('#heading').text(title);
  ['id', ...fields].filter(f => f !== 'damages').forEach(f => $(`#form [name=${f}]`).val(row[f] ?? (f === 'deduction' ? 0 : '')));
  const marked = (row.damages || '').split(', ');
  $('[name="damages[]"]').each(function () { this.checked = marked.includes(this.value); });
  modal.show();
}
$('#add').on('click', () => open('Add rental'));
$('#table').on('click', '.edit', function () {
  $.get('api/get_rental.php', { id: $(this).data('id') }).done(r => open('Edit rental', r)).fail(fail);
});
$('#table').on('click', '.delete', function () {
  if (!confirm('Delete this rental? This cannot be undone.')) return;
  $.post('api/delete_rental.php', { id: $(this).data('id') }).done(r => { toast(r.message, true); table.ajax.reload(null, false); }).fail(fail);
});
$('#form').on('submit', function (e) {
  e.preventDefault();
  const url = this.elements.id.value ? 'api/update_rental.php' : 'api/add_rental.php';
  $('#save').prop('disabled', true);
  $.post(url, $(this).serialize())
    .done(r => { modal.hide(); toast(r.message, true); table.ajax.reload(null, false); })
    .fail(x => x.status === 401 ? fail(x) : $('#formError').text(x.responseJSON?.message || 'Server error.').removeClass('d-none'))
    .always(() => $('#save').prop('disabled', false));
});
</script>
</body></html>
