<?php defined('BASEPATH') OR exit('No direct script access allowed');

$menu_items = array();
if (!empty($main->content) && $main->content !== 'false' && $main->content !== 'null')
    $menu_items = (array) json_decode($main->content, TRUE);

// Render saved items as a nested list (parent_id 0 = top level)
if (!function_exists('cms_menu_render')) {
    function cms_menu_render($items, $parent)
    {
        $html = '';
        foreach ($items as $it) {
            if ((string) (isset($it['parent_id']) ? $it['parent_id'] : '0') !== (string) $parent) continue;
            $type = isset($it['type']) ? $it['type'] : 'link';
            $html .= '<li id="menuItem_' . (int) $it['id'] . '" data-type="' . htmlspecialchars($type, ENT_QUOTES) . '" data-value="' . htmlspecialchars((string) $it['value'], ENT_QUOTES) . '">'
                . '<div class="mn-item">'
                . '<span class="mn-handle" title="Drag to reorder"><i class="material-icons">drag_indicator</i></span>'
                . '<input type="text" class="mn-label" value="' . htmlspecialchars((string) $it['label'], ENT_QUOTES) . '" aria-label="Menu label" placeholder="Label">'
                . '<span class="mn-meta"><span class="mn-type is-' . htmlspecialchars($type, ENT_QUOTES) . '">' . ($type === 'page' ? 'Page' : 'Link') . '</span>'
                . '<span class="mn-value" title="' . htmlspecialchars((string) $it['value'], ENT_QUOTES) . '">' . htmlspecialchars($type === 'page' ? '/cms/' . $it['value'] : (string) $it['value']) . '</span></span>'
                . '<button type="button" class="cl-btn cl-btn-icon ul-danger mn-remove" title="Remove from menu"><i class="material-icons">close</i></button>'
                . '</div>';
            $children = cms_menu_render($items, $it['id']);
            if ($children !== '') $html .= '<ol>' . $children . '</ol>';
            $html .= '</li>';
        }
        return $html;
    }
}
?>
<div class="cl-page cf-page">
    <div class="cf-head">
        <div class="cf-head-text">
            <h1>Menus</h1>
            <p>Links shown as a column in your website footer. Drag items to reorder; drag one to the right to nest it.</p>
        </div>
        <div class="cf-head-actions">
            <a href="<?php echo site_url(); ?>#footer" target="_blank" rel="noopener" class="cl-btn"><i class="material-icons">open_in_new</i><span>View website</span></a>
            <button type="button" class="cl-btn cl-btn-primary" id="mn_save"><i class="material-icons">save</i><span>Save menu</span></button>
        </div>
    </div>

    <div class="cf-grid mn-grid">
        <aside class="cf-side">
            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">article</i> Add pages</div>
                <?php if (empty($pages)) { ?>
                    <p class="cf-help">No pages yet. <a href="<?php echo site_url('admin/pages/form'); ?>">Create a page</a>.</p>
                <?php } else { ?>
                    <div class="mn-pages">
                        <?php foreach ($pages as $page) { ?>
                            <label class="curr-check mn-page">
                                <input type="checkbox" class="js-mn-page" value="<?php echo htmlspecialchars($page->slug, ENT_QUOTES); ?>" data-title="<?php echo htmlspecialchars($page->title, ENT_QUOTES); ?>">
                                <span class="curr-check-box"></span>
                                <span class="mn-page-name"><?php echo htmlspecialchars($page->title); ?></span>
                            </label>
                        <?php } ?>
                    </div>
                    <button type="button" class="cl-btn cf-block" id="mn_add_pages"><i class="material-icons">playlist_add</i><span>Add selected</span></button>
                <?php } ?>
            </div>

            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">link</i> Add a custom link</div>
                <div class="cf-field">
                    <label for="mn_link_text">Label</label>
                    <input type="text" id="mn_link_text" class="form-control" placeholder="e.g. Blog">
                </div>
                <div class="cf-field">
                    <label for="mn_link_url">URL</label>
                    <input type="text" id="mn_link_url" class="form-control" placeholder="https://… or /courses">
                </div>
                <button type="button" class="cl-btn cf-block" id="mn_add_link"><i class="material-icons">add_link</i><span>Add link</span></button>
            </div>
        </aside>

        <div class="cf-main">
            <div class="cf-card">
                <div class="cf-field">
                    <label for="menu-title">Column heading <span class="cf-req">*</span></label>
                    <input type="text" class="form-control" id="menu-title" value="<?php echo htmlspecialchars($main ? $main->title : ''); ?>" placeholder="e.g. Company">
                    <div class="cf-help">Shown above the links in the footer.</div>
                </div>

                <div class="cf-card-title mn-structure-title"><i class="material-icons">account_tree</i> Menu items <span class="mn-count" id="mn_count"></span></div>
                <ol class="nestable mn-list" id="mn_list"><?php echo cms_menu_render($menu_items, 0); ?></ol>
                <div class="mn-empty" id="mn_empty"><i class="material-icons">menu_open</i>No items yet. Add pages or links from the left.</div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(function () {
    var nextId = <?php echo (int) $highestmenu; ?>, dirty = false;

    function notify(ok, msg) {
        msg = $('<div>').html(msg || '').text();
        if (ok && typeof show_success === 'function') return show_success(msg);
        if (!ok && typeof show_danger === 'function') return show_danger(msg);
        alert(msg);
    }
    function esc(s) { return $('<div>').text(s == null ? '' : String(s)).html(); }
    function refresh() {
        var n = $('#mn_list li').length;
        $('#mn_count').text(n ? n : '');
        $('#mn_empty').toggle(n === 0);
    }
    function markDirty() { dirty = true; $('#mn_save').addClass('is-dirty'); }

    function itemHtml(type, label, value) {
        nextId++;
        return '<li id="menuItem_' + nextId + '" data-type="' + esc(type) + '" data-value="' + esc(value) + '"><div class="mn-item">'
            + '<span class="mn-handle" title="Drag to reorder"><i class="material-icons">drag_indicator</i></span>'
            + '<input type="text" class="mn-label" value="' + esc(label) + '" aria-label="Menu label" placeholder="Label">'
            + '<span class="mn-meta"><span class="mn-type is-' + esc(type) + '">' + (type === 'page' ? 'Page' : 'Link') + '</span>'
            + '<span class="mn-value" title="' + esc(value) + '">' + esc(type === 'page' ? '/cms/' + value : value) + '</span></span>'
            + '<button type="button" class="cl-btn cl-btn-icon ul-danger mn-remove" title="Remove from menu"><i class="material-icons">close</i></button>'
            + '</div></li>';
    }

    $('#mn_list').nestedSortable({
        handle: '.mn-handle', items: 'li', toleranceElement: '> div', listType: 'ol',
        placeholder: 'mn-placeholder', forcePlaceholderSize: true, helper: 'clone', opacity: .7,
        revert: 150, tabSize: 28, tolerance: 'pointer', maxLevels: 2, isTree: true, startCollapsed: false,
        relocate: markDirty
    });

    $('#mn_add_pages').on('click', function () {
        var $checked = $('.js-mn-page:checked');
        if (!$checked.length) return notify(false, 'Tick one or more pages first.');
        $checked.each(function () {
            $('#mn_list').append(itemHtml('page', $(this).data('title'), this.value));
            this.checked = false;
        });
        markDirty(); refresh();
    });

    $('#mn_add_link').on('click', function () {
        var label = $.trim($('#mn_link_text').val()), url = $.trim($('#mn_link_url').val());
        if (!label || !url) return notify(false, 'Enter both a label and a URL.');
        $('#mn_list').append(itemHtml('link', label, url));
        $('#mn_link_text, #mn_link_url').val('');
        markDirty(); refresh();
    });

    $(document).on('click', '.mn-remove', function () {
        var $li = $(this).closest('li');
        $li.find('> ol > li').insertAfter($li);   // keep its sub-items
        $li.remove();
        markDirty(); refresh();
    });
    $(document).on('input', '.mn-label, #menu-title', markDirty);

    $('#mn_save').on('click', function () {
        var title = $.trim($('#menu-title').val());
        if (!title) { $('#menu-title').focus(); return notify(false, 'Please enter a column heading.'); }

        var items = [], bad = false;
        $('#mn_list li').each(function () {
            var $li = $(this), $parent = $li.parent().closest('li');
            var label = $.trim($li.find('> .mn-item .mn-label').val());
            if (!label) bad = true;
            items.push({
                id: this.id.replace('menuItem_', ''),
                parent_id: $parent.length ? $parent.attr('id').replace('menuItem_', '') : 0,
                type: $li.data('type'),
                label: label,
                value: String($li.data('value'))
            });
        });
        if (bad) return notify(false, 'Every menu item needs a label.');

        var $btn = $(this).prop('disabled', true);
        var data = { title: title, content: JSON.stringify(items) }; data[csrf_name] = csrf_token;
        $.ajax({ url: <?php echo json_encode(site_url('admin/menus/ajax_save')); ?>, type: 'POST', data: data, dataType: 'text' })
            .done(function (txt) {
                var res; try { res = JSON.parse(txt); } catch (e) { res = { status: 'error', result: txt || 'Unexpected response.' }; }
                var ok = res.status && res.status !== 'error';
                notify(ok, res.result);
                if (ok) { dirty = false; $btn.removeClass('is-dirty'); }
            })
            .fail(function (xhr) { notify(false, 'Could not save (HTTP ' + xhr.status + ').'); })
            .always(function () { $btn.prop('disabled', false); });
    });

    window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
    refresh();
});
</script>
