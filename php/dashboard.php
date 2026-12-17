<?php
require_once __DIR__ . '/auth.php';
if (!session_admin()) { header('Location: login.php'); exit; }
$title = 'Dashboard'; require __DIR__ . '/header.php';
$types = ['model_year'=>'number','seats'=>'number','daily_rate'=>'number','deposit'=>'number'];
?>
<main class="container-fluid p-4">
  <div class="row g-3 mb-3 d-print-none"><?php foreach (['total'=>['Total cars','bg-black text-white'],'free'=>['Available','text-bg-primary'],'out'=>['Rented','text-bg-warning'],'held'=>['Deposits held (Rs)','bg-secondary-subtle text-secondary-emphasis']] as $id => [$l, $c]): ?>
    <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm <?= $c ?>"><div class="card-body"><div><?= $l ?></div><div class="h2 mb-0" id="<?= $id ?>">0</div></div></div></div><?php endforeach ?></div>
  <div class="d-flex flex-wrap gap-2 mb-3 d-print-none">
    <button class="btn btn-primary" id="add">Add car</button>
    <button class="btn btn-outline-secondary" id="csv">Export CSV</button>
    <button class="btn btn-outline-secondary" id="print">Print</button>
    <select class="form-select w-auto ms-auto" id="filter" aria-label="Filter by status"><option value="">All statuses</option><?php foreach (SELECTS['status'] as $s): ?><option><?= $s ?></option><?php endforeach ?></select>
  </div>
  <div class="table-responsive"><table id="table" class="table table-striped table-hover align-middle w-100">
    <thead class="table-dark"><tr><th>Image</th><?php foreach (LABELS as $l): ?><th><?= $l ?></th><?php endforeach ?><th class="d-print-none">Actions</th></tr></thead></table></div>
</main>

<div class="modal fade" id="edit" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
  <div class="modal-header bg-black text-warning"><h2 class="modal-title h5" id="heading"></h2><button class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div id="error" class="alert alert-danger d-none"></div>
    <form id="form" class="row g-3"><input type="hidden" name="id">
    <?php foreach (FIELDS as $i => $f): ?>
      <div class="<?= $f === 'damages' ? 'col-12' : 'col-md-6' ?>"><label class="form-label" for="<?= $f ?>"><?= LABELS[$i] ?></label>
      <?php if ($f === 'damages'): ?><div><?php foreach (DAMAGES as $x): ?><label class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="damages[]" value="<?= $x ?>"> <?= $x ?></label><?php endforeach ?></div>
      <?php elseif (isset(SELECTS[$f])): ?><select class="form-select" id="<?= $f ?>" name="<?= $f ?>" required><?php foreach (SELECTS[$f] as $s): ?><option><?= $s ?></option><?php endforeach ?></select>
      <?php else: ?><input class="form-control" id="<?= $f ?>" name="<?= $f ?>" type="<?= $types[$f] ?? 'text' ?>" min="0" maxlength="100" required><?php endif ?></div>
    <?php endforeach ?>
      <div class="col-12"><label class="form-label" for="image">Image (JPG, PNG or WebP)</label><input class="form-control" type="file" id="image" accept="image/jpeg,image/png,image/webp">
        <img id="preview" class="img-thumbnail mt-2 d-none" width="240" alt="Preview"></div>
    </form></div>
  <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" id="save" form="form">Save car</button></div>
</div></div></div>

<div class="modal fade" id="view" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header bg-black text-warning"><h2 class="modal-title h5">Car</h2><button class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><img id="large" class="img-fluid rounded d-block mx-auto mb-3" alt="Car"><dl class="row mb-0" id="details"></dl></div>
</div></div></div>
<div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast" id="toast"><div class="toast-body" id="message"></div></div></div>

<script src="../lib/jquery.min.js"></script>
<script src="../lib/bootstrap.bundle.min.js"></script>
<script src="../lib/jquery.dataTables.min.js"></script>
<script src="../lib/dataTables.bootstrap5.min.js"></script>
<script>
const fields = <?= json_encode(FIELDS) ?>, labels = <?= json_encode(LABELS) ?>;
$.ajaxSetup({ headers: { 'X-CSRF-Token': <?= json_encode(csrf()) ?> } });
const editBox = new bootstrap.Modal('#edit'), viewBox = new bootstrap.Modal('#view'), text = $.fn.dataTable.render.text();
let photo = null, resizing = false;
const src = r => `image.php?id=${Number(r.id)}&v=${encodeURIComponent(r.updated_at)}`;
function toast(m, ok) {
  $('#toast').removeClass('text-bg-primary text-bg-danger').addClass(ok ? 'text-bg-primary' : 'text-bg-danger');
  $('#message').text(m); bootstrap.Toast.getOrCreateInstance('#toast').show();
}
const fail = x => x.status === 401 ? location.href = 'login.php' : toast(x.responseJSON?.message || 'Server error.', false);
$.fn.dataTable.ext.errMode = () => toast('Could not load cars.', false);
const table = $('#table').DataTable({
  ajax: 'fetch_cars.php', autoWidth: false, order: [], deferRender: true,
  columns: [
    { data: null, orderable: false, searchable: false, render: r => `<img src="${src(r)}" width="64" height="48" class="rounded object-fit-cover thumb" role="button" alt="View image">` },
    ...fields.map(f => ({ data: f, render: text })),
    { data: null, orderable: false, searchable: false, className: 'd-print-none text-nowrap', render: () =>
      '<button class="btn btn-sm btn-primary show">View</button> <button class="btn btn-sm btn-warning change">Edit</button> <button class="btn btn-sm btn-dark remove">Delete</button>' }]
});
const reload = () => table.ajax.reload(null, false);
table.on('xhr', (e, s, json) => {
  if (!json) return;
  const d = json.data;
  $('#total').text(d.length);
  const rented = d.filter(r => r.status.startsWith('Rented'));
  $('#free').text(d.filter(r => r.status === 'Available').length);
  $('#out').text(rented.length);
  $('#held').text(rented.reduce((n, r) => n + Number(r.deposit), 0).toLocaleString());
});
$('#filter').on('change', function () {
  table.column(fields.indexOf('status') + 1).search(this.value ? `^${this.value}$` : '', true, false).draw();
});
const rowOf = el => table.row($(el).closest('tr')).data();
$('#table').on('click', '.thumb, .show', function () {
  const r = rowOf(this);
  $('#large').attr('src', src(r)); $('#details').empty();
  fields.forEach((f, i) => $('#details').append($('<dt class="col-sm-4">').text(labels[i]), $('<dd class="col-sm-8">').text(r[f])));
  viewBox.show();
});
function openForm(title, r) {
  $('#form')[0].reset(); photo = null; $('#image').val(''); $('#error').addClass('d-none'); $('#heading').text(title);
  $('#form [name=id]').val(r?.id ?? '');
  $('#preview').toggleClass('d-none', !r); if (r) $('#preview').attr('src', src(r));
  if (r) fields.filter(f => f !== 'damages').forEach(f => $(`#form [name=${f}]`).val(r[f]));
  const marked = (r?.damages || '').split(', ');
  $('[name="damages[]"]').each(function () { this.checked = marked.includes(this.value); });
  editBox.show();
}
$('#add').on('click', () => openForm('Add car'));
$('#table').on('click', '.change', function () { $.get('get_car.php', { id: rowOf(this).id }).done(r => openForm('Edit car', r)).fail(fail); });
$('#table').on('click', '.remove', function () {
  if (confirm('Delete this car? This cannot be undone.'))
    $.post('delete_car.php', { id: rowOf(this).id }).done(r => { toast(r.message, true); reload(); }).fail(fail);
});
// Shrink the picture in the browser until it is under 500 KB.
async function shrink(file) {
  const img = await createImageBitmap(file), c = document.createElement('canvas');
  for (let w = Math.min(img.width, 1280); w > 100; w *= 0.8) {
    c.width = w; c.height = w * img.height / img.width;
    const g = c.getContext('2d'); g.fillStyle = 'white'; g.fillRect(0, 0, c.width, c.height); g.drawImage(img, 0, 0, c.width, c.height);
    const blob = await new Promise(done => c.toBlob(done, 'image/jpeg', 0.8));
    if (blob.size <= 500 * 1024) return blob;
  }
  throw new Error('too large');
}
$('#image').on('change', async function () {
  if (!this.files[0]) return;
  resizing = true; photo = null;
  try { photo = await shrink(this.files[0]); $('#preview').attr('src', URL.createObjectURL(photo)).removeClass('d-none'); }
  catch { toast('That image could not be read.', false); this.value = ''; }
  resizing = false;
});
$('#form').on('submit', function (e) {
  e.preventDefault();
  if (resizing) return toast('Still resizing the image. Try again.', false);
  const data = new FormData(this), adding = !this.elements.id.value;
  if (photo) data.append('image', photo, 'car.jpg');
  $('#save').prop('disabled', true);
  $.ajax({ url: adding ? 'add_car.php' : 'update_car.php', method: 'POST', data, processData: false, contentType: false })
    .done(r => { editBox.hide(); toast(r.message, true); reload(); })
    .fail(x => x.status === 401 ? fail(x) : $('#error').text(x.responseJSON?.message || 'Server error.').removeClass('d-none'))
    .always(() => $('#save').prop('disabled', false));
});
$('#csv').on('click', () => {
  const cell = v => { v = String(v); if (/^[=+\-@]/.test(v)) v = "'" + v; return `"${v.replace(/"/g, '""')}"`; };
  const rows = table.rows({ search: 'applied', order: 'applied' }).data().toArray();
  const csv = [labels, ...rows.map(r => fields.map(f => r[f]))].map(r => r.map(cell).join(',')).join('\r\n');
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv' })); a.download = 'cars.csv'; a.click();
});
let pageLength;
window.onbeforeprint = () => { pageLength = table.page.len(); table.page.len(-1).draw(); $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').addClass('d-print-none'); };
window.onafterprint = () => table.page.len(pageLength).draw();
$('#print').on('click', () => window.print());
</script>
</body></html>