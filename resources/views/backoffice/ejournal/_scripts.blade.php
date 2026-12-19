<script>
(function() {
  if (window.__ejBackofficeHelpersLoaded) return;
  window.__ejBackofficeHelpersLoaded = true;

  // Dynamic Indexing Links Repeater
  function refreshRepeaterEmpty(container) {
    var rows = container.querySelectorAll('[data-indexing-row]');
    var empty = container.querySelector('[data-indexing-empty]');
    if (empty) {
      empty.style.display = rows.length === 0 ? '' : 'none';
    }
  }

  document.addEventListener('click', function(e) {
    var addBtn = e.target.closest('[data-add-indexing-row]');
    if (addBtn) {
      var container = addBtn.closest('[data-indexing-repeater]');
      if (!container) return;
      var tpl = container.querySelector('template[data-indexing-template]');
      var rowsWrap = container.querySelector('[data-indexing-rows]');
      if (!tpl || !rowsWrap) return;
      var nextIndex = parseInt(container.getAttribute('data-next-index') || '0', 10);
      var html = tpl.innerHTML.replace(/__INDEX__/g, String(nextIndex));
      container.setAttribute('data-next-index', String(nextIndex + 1));
      rowsWrap.insertAdjacentHTML('beforeend', html);
      refreshRepeaterEmpty(container);
      return;
    }

    var removeBtn = e.target.closest('[data-remove-indexing-row]');
    if (removeBtn) {
      var row = removeBtn.closest('[data-indexing-row]');
      var parent = removeBtn.closest('[data-indexing-repeater]');
      if (row) row.remove();
      if (parent) refreshRepeaterEmpty(parent);
    }
  });

  // Bulk Select & Bulk Delete helper
  function updateBulkBar(scope) {
    var checkboxes = document.querySelectorAll('.ej-bulk-check[data-bulk-scope="' + scope + '"]');
    var checked = Array.from(checkboxes).filter(function(cb) { return cb.checked; });
    var selectAll = document.querySelector('.ej-bulk-all[data-bulk-scope="' + scope + '"]');
    var bar = document.querySelector('[data-bulk-bar="' + scope + '"]');
    var countEl = bar ? bar.querySelector('[data-bulk-count]') : null;
    var idsWrap = bar ? bar.querySelector('[data-bulk-ids]') : null;

    if (selectAll) {
      selectAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
      selectAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
    }
    if (bar) {
      bar.style.display = checked.length > 0 ? 'flex' : 'none';
    }
    if (countEl) {
      countEl.textContent = checked.length;
    }
    if (idsWrap) {
      idsWrap.innerHTML = '';
      checked.forEach(function(cb) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = cb.value;
        idsWrap.appendChild(input);
      });
    }
  }

  document.addEventListener('change', function(e) {
    if (e.target.matches('.ej-bulk-all')) {
      var scope = e.target.getAttribute('data-bulk-scope');
      var checked = e.target.checked;
      document.querySelectorAll('.ej-bulk-check[data-bulk-scope="' + scope + '"]').forEach(function(cb) {
        if (cb.closest('tr') && cb.closest('tr').style.display === 'none') return;
        cb.checked = checked;
      });
      updateBulkBar(scope);
    } else if (e.target.matches('.ej-bulk-check')) {
      updateBulkBar(e.target.getAttribute('data-bulk-scope'));
    }
  });
})();
</script>
