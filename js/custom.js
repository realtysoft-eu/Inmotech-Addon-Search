jQuery(function(){

    jQuery('.mat-input-outer input').click(function() {
        jQuery(this).parent('div').find('label').addClass('focus');
    });

    jQuery('.mat-input-outer input').on("blur", function() {
        if( jQuery(this).val() == '' ){
            jQuery(this).parent('div').find('label').removeClass('focus');
        }
    });

    jQuery('.loc_label_div').click(function() {
        jQuery('.checkbox_dropdown_types, .checkbox_dropdown_bed_bath, .checkbox_dropdown_prices, .checkbox_dropdown_features').hide();
        jQuery('.checkbox_dropdown_areas').slideToggle();
    });

    jQuery('.type_label_div').click(function() {
        jQuery('.checkbox_dropdown_areas, .checkbox_dropdown_bed_bath, .checkbox_dropdown_prices, .checkbox_dropdown_features').hide();
        jQuery('.checkbox_dropdown_types').slideToggle();
    });

    jQuery('.price_label_div').click(function() {
        jQuery('.checkbox_dropdown_areas, .checkbox_dropdown_types, .checkbox_dropdown_bed_bath, .checkbox_dropdown_features').hide();
        jQuery('.checkbox_dropdown_prices').slideToggle();
    });

    jQuery('.bed_bath_label_div').click(function() {
        jQuery('.checkbox_dropdown_areas, .checkbox_dropdown_types, .checkbox_dropdown_prices, .checkbox_dropdown_features').hide();
        jQuery('.checkbox_dropdown_bed_bath').slideToggle();
    });

    jQuery('.feature_label_div').click(function() {
        jQuery('.checkbox_dropdown_areas, .checkbox_dropdown_types, .checkbox_dropdown_bed_bath, .checkbox_dropdown_prices').hide();
        jQuery('.checkbox_dropdown_features').slideToggle();
    });

    jQuery(document).on("click touchstart", 'html, body', function(e) {
        var container = jQuery(".loc_label_div, .type_label_div, .price_label_div, .bed_bath_label_div, .feature_label_div");
        var containerr = jQuery(".checkbox_dropdown");
        if (!container.is(e.target) && container.has(e.target).length === 0 && !containerr.is(e.target) && containerr.has(e.target).length === 0) {
            jQuery(".checkbox_dropdown").hide();
        }
    });

    jQuery('.loc_searchfield').on('keyup', function(){
        if( jQuery(this).val() != "" ){
            jQuery('.sub_loc_div').show();
        } else {
            jQuery('.sub_loc_div').hide();
        }
        var txt_input = jQuery(this).val().toLowerCase();
        jQuery('.loc_labels').each(function(){
            var dvv = jQuery(this);
            var rowlabel = dvv.find('span').text().toLowerCase();
            if( rowlabel.includes(txt_input) ){
                dvv.css('display', 'flex');
            } else {
                dvv.css('display', 'none');
            }
        });
    });

    jQuery('.typ_searchfield').on('keyup', function(){
        if( jQuery(this).val() != "" ){
            jQuery('.sub_loc_div').show();
        } else {
            jQuery('.sub_loc_div').hide();
        }
        var txt_input = jQuery(this).val().toLowerCase();
        jQuery('.typ_labels').each(function(){
            var dvv = jQuery(this);
            var rowlabel = dvv.find('span').text().toLowerCase();
            if( rowlabel.includes(txt_input) ){
                dvv.css('display', 'flex');
            } else {
                dvv.css('display', 'none');
            }
        });
    });

    jQuery('.ftr_searchfield').on('keyup', function(){
        if( jQuery(this).val() != "" ){
            jQuery('.sub_loc_div').show();
        } else {
            jQuery('.sub_loc_div').hide();
        }
        var txt_input = jQuery(this).val().toLowerCase();
        jQuery('.ftr_labels').each(function(){
            var dvv = jQuery(this);
            var rowlabel = dvv.find('span').text().toLowerCase();
            if( rowlabel.includes(txt_input) ){
                dvv.css('display', 'flex');
            } else {
                dvv.css('display', 'none');
            }
        });
    });

    jQuery('.clear').click(function(){
        jQuery(this).parent('div').parent('div').find('.checkbox_dropdown_inner input').prop('checked', false);
        check_boxes();
    });

    jQuery('[type="reset"]').click(function(){
        //price
        var minprice_label = jQuery('.pryc_dv_inr').attr('label_1');
        var maxprice_label = jQuery('.pryc_dv_inr').attr('label_2');
        jQuery('.minprice_lbl').text( minprice_label );
        jQuery('.maxprice_lbl').text( maxprice_label );

        //bedrooms
        var label_5 = jQuery('.bedbaths_dv_inr').attr('label_1');
        jQuery('.bedroom_labl').text(label_5);

        //bathrooms
        var label_6 = jQuery('.bedbaths_dv_inr').attr('label_2');
        jQuery('.bathroom_labl').text(label_6);
    });

    jQuery('.apply').click(function(){
        jQuery(this).parent('div').parent('div').slideUp();
    });

    jQuery('#areas input').change(function(){
        var loc_len = jQuery('#areas input:checked').length;
        if( loc_len == 0 ){
            jQuery('.areas_input').val( jQuery('.areas_input').attr('placeholder') );
        }
        if( loc_len == 1 ){
            jQuery('.areas_input').val( jQuery('#areas input:checked').attr('label') );
        }
        if( loc_len > 1 ){
            jQuery('.areas_input').val(loc_len+' selected');
        } 
    });

    jQuery('#types input').change(function(){
        var typ_len = jQuery('#types input:checked').length;
        if( typ_len == 0 ){
            jQuery('.types_input').val( jQuery('.types_input').attr('placeholder') );
        }
        if( typ_len == 1 ){
            jQuery('.types_input').val( jQuery('#types input:checked').attr('label') );
        }
        if( typ_len > 1 ){
            jQuery('.types_input').val(typ_len+' selected');
        } 
    });

    jQuery('#features input').change(function(){
        var features_len = jQuery('#features input:checked').length;
        if( features_len == 0 ){
            jQuery('.features_input').val( jQuery('.features_input').attr('placeholder') );
        }
        if( features_len == 1 ){
            jQuery('.features_input').val( jQuery('#features input:checked').attr('label') );
        }
        if( features_len > 1 ){
            jQuery('.features_input').val(features_len+' selected');
        } 
    });

    jQuery('.pryc_dv_inr input').on('change', function(){

        var minprice_label = jQuery('.pryc_dv_inr').attr('label_1');
        var maxprice_label = jQuery('.pryc_dv_inr').attr('label_2');

        var minprice_len = jQuery('.pryc_dv_inr .list_price_min:checked').length;
        if(minprice_len > 0){
            var minprice = jQuery('.pryc_dv_inr .list_price_min:checked ~ span').text();
            jQuery('.minprice_lbl').text( minprice );
        } else {
            var minprice = "0";
            jQuery('.minprice_lbl').text( minprice_label );
        }

        var maxprice_len = jQuery('.pryc_dv_inr .list_price_max:checked').length;
        if(maxprice_len > 0){
            var maxprice = jQuery('.pryc_dv_inr .list_price_max:checked ~ span').text();
            jQuery('.maxprice_lbl').text( maxprice );
        } else {
            var maxprice = "0";
            jQuery('.maxprice_lbl').text( maxprice_label );
        }

    });

    jQuery('.bedrooms input').on('change', function(){
        var label_5 = jQuery('.bedbaths_dv_inr').attr('label_1');
        var loc_len = jQuery('.bedrooms input:checked').length;
        if( loc_len == 0 ){
            jQuery('.bedroom_labl').text(label_5);
        }
        if( loc_len == 1 ){
            jQuery('.bedroom_labl').text( jQuery('.bedrooms input:checked ~ span').text() );
        }
        if( loc_len > 1 ){
            jQuery('.bedroom_labl').text(loc_len+' selected');
        } 
    });

    jQuery('.bathrooms input').on('change', function(){
        var label_6 = jQuery('.bedbaths_dv_inr').attr('label_2');
        var loc_len = jQuery('.bathrooms input:checked').length;
        if( loc_len == 0 ){
            jQuery('.bathroom_labl').text(label_6);
        }
        if( loc_len == 1 ){
            jQuery('.bathroom_labl').text( jQuery('.bathrooms input:checked ~ span').text() );
        }
        if( loc_len > 1 ){
            jQuery('.bathroom_labl').text(loc_len+' selected');
        } 
    });

});

function check_boxes(){

    //location
    var loc_len = jQuery('#areas input:checked').length;
    if( loc_len == 0 ){
        jQuery('.areas_input').val( jQuery('.areas_input').attr('placeholder') );
    }
    if( loc_len == 1 ){
        jQuery('.areas_input').val( jQuery('#areas input:checked').attr('label') );
    }
    if( loc_len > 1 ){
        jQuery('.areas_input').val(loc_len+' selected');
    } 

    //property type
    var typ_len = jQuery('#types input:checked').length;
    if( typ_len == 0 ){
        jQuery('.types_input').val( jQuery('.types_input').attr('placeholder') );
    }
    if( typ_len == 1 ){
        jQuery('.types_input').val( jQuery('#types input:checked').attr('label') );
    }
    if( typ_len > 1 ){
        jQuery('.types_input').val(typ_len+' selected');
    } 

    //features
    var features_len = jQuery('#features input:checked').length;
    if( features_len == 0 ){
        jQuery('.features_input').val( jQuery('.features_input').attr('placeholder') );
    }
    if( features_len == 1 ){
        jQuery('.features_input').val( jQuery('#features input:checked').attr('label') );
    }
    if( features_len > 1 ){
        jQuery('.features_input').val(features_len+' selected');
    }

}