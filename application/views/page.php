<?php defined('BASEPATH') OR exit('No direct script access allowed');
$has_img = !empty($row) && !empty($row->image) && is_file(FCPATH . 'upload/pages/images/' . $row->image);
$updated = !empty($row->date_updated) ? strtotime($row->date_updated) : 0;
?>
<style>
.cp-hero { background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 55%, #ecfeff 100%); border-bottom: 1px solid #e5e7eb; padding: 48px 0 40px; }
.cp-wrap { max-width: 880px; margin: 0 auto; padding: 0 20px; }
.cp-crumb { display: flex; align-items: center; gap: 6px; margin: 0 0 14px; padding: 0; list-style: none; font-size: 13px; color: #6b7280; }
.cp-crumb a { color: #4f46e5; text-decoration: none; }
.cp-crumb a:hover { text-decoration: underline; }
.cp-hero h1 { margin: 0; font-size: clamp(28px, 4vw, 40px); line-height: 1.15; color: #111827; }
.cp-updated { margin: 12px 0 0; font-size: 13.5px; color: #6b7280; display: flex; align-items: center; gap: 6px; }
.cp-body { padding: 36px 0 64px; background: #f9fafb; }
.cp-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(17, 24, 39, 0.04); }
.cp-cover { display: block; width: 100%; max-height: 420px; object-fit: cover; }
.cp-content { padding: 36px 44px 40px; font-size: 16px; line-height: 1.75; color: #374151; overflow-wrap: anywhere; }
.cp-content > :first-child { margin-top: 0; }
.cp-content > :last-child { margin-bottom: 0; }
.cp-content h1, .cp-content h2, .cp-content h3, .cp-content h4 { color: #111827; line-height: 1.3; margin: 1.6em 0 0.6em; }
.cp-content h1 { font-size: 28px; } .cp-content h2 { font-size: 24px; } .cp-content h3 { font-size: 20px; } .cp-content h4 { font-size: 17px; }
.cp-content p { margin: 0 0 1.1em; }
.cp-content ul, .cp-content ol { margin: 0 0 1.1em; padding-left: 1.4em; }
.cp-content li { margin-bottom: 0.4em; }
.cp-content a { color: #4f46e5; text-decoration: underline; text-underline-offset: 2px; }
.cp-content img { max-width: 100%; height: auto; border-radius: 10px; }
.cp-content blockquote { margin: 1.4em 0; padding: 12px 20px; border-left: 4px solid #818cf8; background: #f5f3ff; border-radius: 0 10px 10px 0; color: #4b5563; }
.cp-content table { width: 100%; border-collapse: collapse; margin: 0 0 1.2em; display: block; overflow-x: auto; }
.cp-content th, .cp-content td { border: 1px solid #e5e7eb; padding: 8px 12px; text-align: left; }
.cp-content iframe, .cp-content video { max-width: 100%; }
.cp-empty { color: #9ca3af; font-style: italic; }
.cp-404 { text-align: center; padding: 80px 20px; }
.cp-404 h1 { font-size: 44px; margin: 0 0 10px; color: #111827; }
.cp-404 p { color: #6b7280; margin: 0 0 24px; }
.cp-404 a { display: inline-block; padding: 11px 24px; border-radius: 10px; background: #4f46e5; color: #fff; font-weight: 600; text-decoration: none; }
@media (max-width: 600px) {
    .cp-hero { padding: 32px 0 28px; }
    .cp-body { padding: 20px 0 40px; }
    .cp-wrap { padding: 0 16px; }
    .cp-content { padding: 24px 20px 28px; font-size: 15.5px; }
}
</style>

<?php if (!empty($row)) { ?>
    <section class="cp-hero">
        <div class="cp-wrap">
            <ol class="cp-crumb" aria-label="Breadcrumb">
                <li><a href="<?php echo site_url(); ?>">Home</a></li>
                <li aria-hidden="true">›</li>
                <li aria-current="page"><?php echo htmlspecialchars($row->title); ?></li>
            </ol>
            <h1><?php echo htmlspecialchars($row->title); ?></h1>
            <?php if ($updated > 0) { ?>
                <p class="cp-updated"><i class="fa fa-clock-o"></i> Last updated <?php echo date('j F Y', $updated); ?></p>
            <?php } ?>
        </div>
    </section>

    <section class="cp-body">
        <div class="cp-wrap">
            <article class="cp-card">
                <?php if ($has_img) { ?>
                    <img class="cp-cover" src="<?php echo base_url('upload/pages/images/' . $row->image); ?>" alt="" onerror="this.remove()">
                <?php } ?>
                <div class="cp-content">
                    <?php echo trim(strip_tags((string) $row->content)) !== '' || stripos((string) $row->content, '<img') !== FALSE
                        ? $row->content
                        : '<p class="cp-empty">This page has no content yet.</p>'; ?>
                </div>
            </article>
        </div>
    </section>
<?php } else { ?>
    <section class="cp-body">
        <div class="cp-404">
            <h1>Oops,</h1>
            <p><?php echo lang('action_404'); ?></p>
            <a href="<?php echo site_url(); ?>"><?php echo lang('action_home'); ?></a>
        </div>
    </section>
<?php } ?>
