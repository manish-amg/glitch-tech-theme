/**
 * Glitch Tech — Admin Settings JS
 * Handles WordPress media library picker for theme options & meta boxes.
 */
(function($) {
    'use strict';

    // =========================================================
    // MEDIA LIBRARY PICKER — Theme Options Page
    // =========================================================
    $(document).on('click', '.gt-media-select', function(e) {
        e.preventDefault();

        var $picker  = $(this).closest('.gt-media-picker');
        var $input   = $picker.find('.gt-media-id');
        var $preview = $picker.find('.gt-media-preview');

        var frame = wp.media({
            title:    'Select or Upload Image',
            button:   { text: 'Use This Image' },
            multiple: false,
            library:  { type: 'image' }
        });

        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $input.val(attachment.id);

            var thumbUrl = attachment.sizes && attachment.sizes.thumbnail
                ? attachment.sizes.thumbnail.url
                : attachment.url;

            $preview.html(
                '<img src="' + thumbUrl + '" style="max-width:200px;height:auto;border-radius:4px;border:1px solid #ddd;margin-bottom:4px;">'
            );

            // Show remove button
            if (!$picker.find('.gt-media-remove').length) {
                $picker.find('.gt-media-select').after(
                    ' <button type="button" class="button gt-media-remove">Remove</button>'
                );
            }
        });

        frame.open();
    });

    $(document).on('click', '.gt-media-remove', function(e) {
        e.preventDefault();
        var $picker = $(this).closest('.gt-media-picker');
        $picker.find('.gt-media-id').val('');
        $picker.find('.gt-media-preview').html('');
        $(this).remove();
    });

    // =========================================================
    // MEDIA LIBRARY PICKER — Meta Boxes (Posts/Pages)
    // =========================================================
    $(document).on('click', '.gt-meta-media-select', function(e) {
        e.preventDefault();

        var $btn     = $(this);
        var $wrap    = $btn.closest('.gt-meta-media-wrap');
        var $input   = $wrap.find('.gt-meta-media-id');
        var $preview = $wrap.find('.gt-meta-media-preview');

        var frame = wp.media({
            title:    'Select or Upload Image',
            button:   { text: 'Use This Image' },
            multiple: false,
            library:  { type: 'image' }
        });

        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $input.val(attachment.id);

            var thumbUrl = attachment.sizes && attachment.sizes.medium
                ? attachment.sizes.medium.url
                : attachment.url;

            $preview.html(
                '<img src="' + thumbUrl + '" style="max-width:240px;height:auto;border-radius:4px;border:1px solid #ddd;margin:8px 0;">'
            );

            $wrap.find('.gt-meta-media-remove').show();
        });

        frame.open();
    });

    $(document).on('click', '.gt-meta-media-remove', function(e) {
        e.preventDefault();
        var $wrap = $(this).closest('.gt-meta-media-wrap');
        $wrap.find('.gt-meta-media-id').val('');
        $wrap.find('.gt-meta-media-preview').html('');
        $(this).hide();
    });

    // =========================================================
    // SEO META BOX — character counters
    // =========================================================
    function updateCounter($input, $counter, max) {
        var len = $input.val().length;
        $counter.text(len + ' / ' + max + ' characters');
        $counter.css('color', len > max ? '#cc2f2f' : (len > max * 0.9 ? '#f0a500' : '#46b450'));
    }

    $('#gt_seo_title').on('input', function() {
        updateCounter($(this), $('#gt_seo_title_count'), 60);
    }).trigger('input');

    $('#gt_seo_description').on('input', function() {
        updateCounter($(this), $('#gt_seo_desc_count'), 160);
    }).trigger('input');

})(jQuery);
