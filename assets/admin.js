jQuery(document).ready(function($){

    /* ==============================
       MEDIA LIBRARY
    ==============================*/
    let frame;

    $(document).on('click', '.easysiga-add-images', function(e){
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select Images',
            button: { text: 'Use Images' },
            multiple: true
        });

        frame.on('select', function(){

            let selection = frame.state().get('selection');
            let ids = $('#easysiga_gallery_ids').val();
            let idArray = ids ? ids.split(',') : [];

            selection.each(function(attachment){

                attachment = attachment.toJSON();

                if (!idArray.includes(attachment.id.toString())) {

                    idArray.push(attachment.id.toString());

                    let imageUrl = attachment.url;

                    if (attachment.sizes && attachment.sizes.thumbnail) {
                        imageUrl = attachment.sizes.thumbnail.url;
                    }

                    $('.easysiga-preview').append(
                        `<div class="easysiga-thumb" data-id="${attachment.id}">
                            <img src="${imageUrl}" />
                            <span class="easysiga-remove">×</span>
                        </div>`
                    );
                }

            });

            $('#easysiga_gallery_ids').val(idArray.join(','));

        });

        frame.open();
    });

    /* ==============================
       REMOVE IMAGE
    ==============================*/
    $(document).on('click', '.easysiga-remove', function(){

        let parent = $(this).closest('.easysiga-thumb');
        let removeId = parent.data('id').toString();

        parent.remove();

        let ids = $('#easysiga_gallery_ids').val();
        let idArray = ids ? ids.split(',') : [];

        idArray = idArray.filter(id => id !== removeId);

        $('#easysiga_gallery_ids').val(idArray.join(','));
    });

    /* ==============================
       LAYOUT TOGGLE
    ==============================*/
    function toggleFields(){

        let layout = $('input[name="easysiga_gallery_layout"]:checked').val();

        // Reset active state
        $('.easysiga-layout-option').removeClass('active');

        // Activate selected
        $(`.easysiga-layout-option input[value="${layout}"]`)
            .closest('.easysiga-layout-option')
            .addClass('active');

        // Toggle fields
        if(layout === 'grid'){
            $('#easysiga-column-settings').show();
            $('#easysiga-masonry-settings').hide();
        }
        else if(layout === 'masonry'){
            $('#easysiga-column-settings').hide();
            $('#easysiga-masonry-settings').show();
        }
        else{
            $('#easysiga-column-settings').hide();
            $('#easysiga-masonry-settings').hide();
        }
    }

    toggleFields();

    $(document).on('change','input[name="easysiga_gallery_layout"]',function(){
        toggleFields();
    });

    $(document).on('click','.easysiga-layout-option',function(){
        $(this).find('input').prop('checked', true).trigger('change');
    });

    /* ==============================
       COLOR PICKER
    ==============================*/
    $('.easysiga-color-field').wpColorPicker();

    /* ==============================
       BACKGROUND IMAGE UPLOAD
    ==============================*/
    $(document).on('click', '.easysiga-upload-bg', function(e){
        e.preventDefault();

        let bgFrame = wp.media({
            title: 'Select Background Image',
            button: { text: 'Use Image' },
            multiple: false
        });

        bgFrame.on('select', function(){
            let attachment = bgFrame.state().get('selection').first().toJSON();

            $('#easysiga_bg_image').val(attachment.url);

            $('.easysiga-bg-preview').html(
                `<img src="${attachment.url}" style="max-width:100px;">`
            );
        });

        bgFrame.open();
    });

});