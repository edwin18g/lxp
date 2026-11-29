<?php defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * Shared list screen for the Website (CMS) modules.
 * $list = array(
 *   'title', 'subtitle', 'module' (route segment), 'add_label', 'search_placeholder', 'empty',
 *   'tabs'    => array(array(key, label, icon, color), ...),
 *   'columns' => array(array(label, className, orderable), ...),
 *   'order'   => array(colIndex, 'asc'|'desc'),
 *   'noun'    => 'page'
 * )
 */
$module = $list['module'];
?>

<div class="cl-page">

    <div class="cl-head">
        <div>
            <h1><?php echo cms_e($list['title']); ?></h1>
            <p><?php echo cms_e($list['subtitle']); ?></p>
        </div>
        <?php if (!empty($list['add_label'])) { ?>
            <a href="<?php echo site_url('admin/' . $module . '/form'); ?>" class="cl-btn cl-btn-primary cl-btn-lg">
                <i class="material-icons">add</i><span><?php echo cms_e($list['add_label']); ?></span>
            </a>
        <?php } ?>
    </div>

    <div class="cl-card">
        <div class="cl-stats" role="tablist" aria-label="Filter">
            <?php foreach ($list['tabs'] as $i => $tab) { ?>
                <button type="button" class="cl-stat<?php echo $i === 0 ? ' is-active' : ''; ?>" data-filter="<?php echo cms_e($tab[0]); ?>">
                    <span class="cl-stat-icon is-<?php echo cms_e($tab[3]); ?>"><i class="material-icons"><?php echo cms_e($tab[2]); ?></i></span>
                    <span><strong id="cms_stat_<?php echo cms_e($tab[0]); ?>">–</strong><small><?php echo cms_e($tab[1]); ?></small></span>
                </button>
            <?php } ?>
        </div>

        <div class="cl-toolbar">
            <div class="cl-search">
                <i class="material-icons">search</i>
                <input type="text" id="cms_search" placeholder="<?php echo cms_e($list['search_placeholder']); ?>" aria-label="Search">
            </div>
        </div>

        <div class="table-responsive">
            <table id="cms_table" class="table cl-table" style="width:100%">
                <thead>
                    <tr>
                        <?php foreach ($list['columns'] as $col) { ?>
                            <th><?php echo cms_e($col[0]); ?></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function () {
    var filter = <?php echo json_encode($list['tabs'][0][0]); ?>;
    var base = <?php echo json_encode(site_url('admin/' . $module) . '/'); ?>;
    var noun = <?php echo json_encode($list['noun']); ?>;

    function notify(ok, msg) {
        msg = $('<div>').html(msg || '').text() || (ok ? 'Done.' : 'Something went wrong.');
        if (ok && typeof show_success === 'function') return show_success(msg);
        if (!ok && typeof show_danger === 'function') return show_danger(msg);
        alert(msg);
    }
    function post(action, data) {
        data = data || {}; data[csrf_name] = csrf_token;
        return $.ajax({ url: base + action, type: 'POST', data: data, dataType: 'text' }).then(function (txt) {
            try { return JSON.parse(txt); } catch (e) { return { flag: 0, msg: txt }; }
        });
    }

    var cols = <?php echo json_encode(array_map(function ($c) {
        return array('className' => isset($c[1]) ? $c[1] : '', 'orderable' => isset($c[2]) ? (bool) $c[2] : true);
    }, $list['columns'])); ?>;

    try {
        var flash = sessionStorage.getItem('cms_flash');
        if (flash) { sessionStorage.removeItem('cms_flash'); notify(true, flash); }
    } catch (e) {}

    var table = $('#cms_table').DataTable({
        processing: true,
        serverSide: true,
        dom: 'rt<"cl-foot"lip>',
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        autoWidth: false,
        order: [<?php echo json_encode($list['order']); ?>],
        ajax: {
            url: base + 'ajax_list',
            type: 'POST',
            data: function (d) { d[csrf_name] = csrf_token; d.status_filter = filter; },
            dataSrc: function (json) {
                $.each(json.stats || {}, function (k, v) { $('#cms_stat_' + k).text(Number(v).toLocaleString()); });
                return json.data;
            }
        },
        columns: cols,
        language: {
            processing: '<div class="cl-loading"><i class="material-icons">sync</i> Loading…</div>',
            emptyTable: <?php echo json_encode($list['empty']); ?>,
            zeroRecords: 'Nothing matches your search or filter.',
            info: 'Showing _START_–_END_ of _TOTAL_', infoEmpty: 'Nothing to show', infoFiltered: '(filtered from _MAX_)', lengthMenu: 'Show _MENU_',
            paginate: { previous: '<i class="material-icons">chevron_left</i>', next: '<i class="material-icons">chevron_right</i>' }
        },
        initComplete: function () {
            var $wrap = $(this.api().table().container());
            $wrap.find('.cl-foot').insertAfter($wrap.closest('.table-responsive'));
        }
    });

    $('.cl-stat').on('click', function () {
        filter = $(this).data('filter');
        $('.cl-stat').removeClass('is-active'); $(this).addClass('is-active');
        table.draw();
    });

    var timer = null;
    $('#cms_search').on('input', function () {
        var val = $.trim(this.value);
        clearTimeout(timer);
        timer = setTimeout(function () { if (table.search() !== val) table.search(val).draw(); }, 350);
    });

    // Inline status switch
    $(document).on('change', '.js-cms-status', function () {
        var input = this, $sw = $(input).closest('.ul-switch'), on = input.checked;
        $sw.addClass('is-saving').find('.ul-switch-label').text(on ? $(input).data('on') : $(input).data('off'));
        post('status_update', { id: $(input).data('id'), status: on ? 1 : 0 }).done(function (res) {
            notify(res.flag == 1, res.msg);
            if (res.flag != 1) { input.checked = !on; $sw.find('.ul-switch-label').text(!on ? $(input).data('on') : $(input).data('off')); }
            table.ajax.reload(null, false);
        }).fail(function (xhr) {
            input.checked = !on; notify(false, 'Server error (HTTP ' + xhr.status + ').');
        }).always(function () { $sw.removeClass('is-saving'); });
    });

    // Delete
    $(document).on('click', '.js-cms-delete', function () {
        var $btn = $(this);
        if (!confirm('Delete ' + noun + ' "' + $btn.data('name') + '"? This cannot be undone.')) return;
        $btn.prop('disabled', true);
        post('delete', { id: $btn.data('id') }).done(function (res) {
            notify(res.flag == 1, res.msg);
            table.ajax.reload(null, false);
        }).fail(function (xhr) {
            notify(false, 'Server error (HTTP ' + xhr.status + ').');
        }).always(function () { $btn.prop('disabled', false); });
    });
});
</script>
