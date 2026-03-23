<?php 
//search
add_shortcode('sm_search_shortcode', 'sm_search_shortcode_func');
function sm_search_shortcode_func(){

    $page_url = ( !empty(getlabels('result_page_url')) ) ? getlabels('result_page_url') : "/property-search/";
    $label_ref = ( !empty(getlabels('ref')) ) ? getlabels('ref') : "Ref #";
    $label_loc = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
    $label_type = ( !empty(getlabels('property_type')) ) ? getlabels('property_type') : "Property Type";
    $label_bed = ( !empty(getlabels('bed')) ) ? getlabels('bed') : "Bedrooms";
    $label_bath = ( !empty(getlabels('bath')) ) ? getlabels('bath') : "Bathrooms";
    $label_min_price = ( !empty(getlabels('min_price')) ) ? getlabels('min_price') : "Min. Price";
    $label_max_price = ( !empty(getlabels('max_price')) ) ? getlabels('max_price') : "Max. Price";
    $label_price = ( !empty(getlabels('price')) ) ? getlabels('price') : "Price";
    $label_submit = ( !empty(getlabels('submit')) ) ? getlabels('submit') : "Submit";
    $label_reset = ( !empty(getlabels('reset')) ) ? getlabels('reset') : "Reset";
    $parent_location_slug = isset($atts['parent_location']) ? $atts['parent_location'] : '';
    $advanced_search = ( !empty(getlabels('advanced_search')) ) ? getlabels('advanced_search') : "Advanced Search";
    $features_heading = ( !empty(getlabels('features_heading')) ) ? getlabels('features_heading') : "Features";

    $label_13 = ( !empty(getlabels('min_plot')) ) ? getlabels('min_plot') : "Min. Plot";
    $label_14 = ( !empty(getlabels('max_plot')) ) ? getlabels('max_plot') : "Max. Plot";
    $label_15 = ( !empty(getlabels('min_build')) ) ? getlabels('min_build') : "Min. Built";
    $label_16 = ( !empty(getlabels('max_build')) ) ? getlabels('max_build') : "Max. Built";
    $label_17 = ( !empty(getlabels('min_terrace')) ) ? getlabels('min_terrace') : "Min. Terrace";
    $label_18 = ( !empty(getlabels('max_terrace')) ) ? getlabels('max_terrace') : "Max. Terrace";

    $sale_price = ( !empty(getlabels('sale_price')) ) ? getlabels('sale_price') : "50000,100000,125000,150000,175000,200000,225000,250000,275000,300000,350000,400000,450000,500000,550000,600000,650000,700000,800000,900000,1000000,1250000,1500000,1750000,2000000,2500000,3000000,4000000,5000000,6000000,7000000,8000000,9000000,1000000";

    $rent_price = ( !empty(getlabels('rent_price')) ) ? getlabels('rent_price') : "300,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";

    $holiday_price = ( !empty(getlabels('holiday_price')) ) ? getlabels('holiday_price') : "150,250,350,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";

    $atts['thousands'] = ',';
    $atts['format'] = '%s';

    $new_developments = ''; //show count..
    if( isset($new_developments) && !empty(trim($new_developments)) ){
        $new_developments = '<span class="sm">( '.$new_developments.' Available )</span>';
    }
    $include_resale_properties = ''; //show count.. 
    if( isset($include_resale_properties) && !empty(trim($include_resale_properties)) ){
        $include_resale_properties = '<span class="sm">( '.$include_resale_properties.' Available )</span>';
    }
    $all_properties = ''; //show count.. 
    if( isset($all_properties) && !empty(trim($all_properties)) ){
        $all_properties = '<span class="sm">( '.$all_properties.' Available )</span>';
    }

    $c = '<form action="'.$page_url.'" method="get" class="pc_searchform ro_search horizontal_search row col-sm-12 mx-0 py-3" id="details">

        <div class="container">
            <div class="development development_main_div">
                <div class="radio_group">

                    <p><input class="checkbox" type="radio" name="listing_type" value="" id="all_properties" checked>
                    <label for="all_properties"><span class="fr">All Properties</span> '.$all_properties.'</label></p>
                    
                    <p><input class="checkbox" type="radio" name="listing_type" value="development" id="new_developments">
                    <label for="new_developments"><span class="fr">New Developments</span> '.$new_developments.'</label></p>

                    <p><input class="checkbox" type="radio" name="listing_type" value="resale" id="include_resale_properties">
                    <label for="include_resale_properties"><span class="fr">Resales Properties</span> '.$include_resale_properties.'</label></p>

                </div>

                <div class="mat-input">
                    <div class="mat-input-outer">
                        <label for="ref_no">'.$label_ref.'</label>
                        <input type="text" id="ref_no" name="ref_no">
                    </div>
                </div>
            </div>

            <div class="greybar">

                <div class="column areas_input_column">
                    <div class="loc_label_div" style="cursor:pointer;">
                        <label class="col_label">'.$label_loc.'</label>
                        <input type="text" class="areas_input" placeholder="'.$label_loc.'" readonly>
                    </div>
                    <div class="main_checkbox_sec" id="areas">
                        <div class="checkbox_dropdown checkbox_dropdown_areas">

                            <div class="checkbox_dropdown_inner">';

                                $c .= '<input type="search" placeholder="Search here.. " class="loc_searchfield">';

                                $all_loc = getlocations('municipality');
                                $c .= '<select name="search_location_1" id="search_location_1" style="display:none;">
                                    <option value="0">Areas</option>';
                                    foreach( $all_loc as $loc ){
                                        $parentt = $loc['id'];
                                        $c .= '<option value="'.$loc['id'].'">'.$loc['name'].'</option>';
                                        $sub_loc = getlocations( 'city', $parentt );
                                        foreach( $sub_loc as $sloc ){
                                            $c .= '<option value="'.$sloc['id'].'">'.$sloc['name'].'</option>';
                                        }
                                    }
                                $c .= '</select>';

                                foreach( $all_loc as $loc ){

                                    $selected_parent_loc = '';
                                    if(isset($_GET['location']) && is_array($_GET['location']) && in_array($loc['id'],$_GET['location'])) {
                                        $selected_parent_loc = ' checked ';
                                    }

                                    $parentt = $loc['id'];
                                    $sub_loc = getlocations( 'city', $parentt );
                                    $sub_loc_toggle = '';
                                    if( is_array($sub_loc) && count($sub_loc) > 0 ){
                                        $sub_loc_toggle = '<span class="toggle" onclick="jQuery(\'.sub_loc_div_'.$loc['id'].'\').slideToggle();">+</span>';
                                    }

                                    $c .= '<label class="loc_labels checkbox_rw" for="main_'.$loc['id'].'"><input '.$selected_parent_loc.' type="checkbox" label="'.$loc['name'].'" name="location[]" value="'.$loc['id'].'" id="main_'.$loc['id'].'"> <span>'.$loc['name'].'</span> '.$sub_loc_toggle.'</label>';
                                    
                                    $c .= '<div class="sub_loc_div sub_loc_div_'.$loc['id'].'" style="display:none;">';
                                        foreach( $sub_loc as $sloc ){

                                            $selected_child_loc = '';
                                            if(isset($_GET['location']) && is_array($_GET['location']) && in_array($sloc['id'],$_GET['location'])) {
                                                $selected_child_loc = ' checked ';
                                            }

                                            $c .= '<label class="loc_labels checkbox_rw" for="sub_'.$sloc['id'].'"><input '.$selected_child_loc.' type="checkbox" label="'.$sloc['name'].'" name="location[]" value="'.$sloc['id'].'" id="sub_'.$sloc['id'].'"> <span>'.$sloc['name'].'</span></label>';

                                        }
                                    $c .= '</div>';

                                }

                            $c .= '</div>

                            <div class="button">
                                <button type="button" class="clear">Clear</button>
                                <button type="button" class="apply">Apply &raquo;</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="column types_input_column">
                    <div class="type_label_div" style="cursor:pointer;">
                        <label class="col_label">'.$label_type.'</label>
                        <input type="text" class="types_input" placeholder="'.$label_type.'" readonly>
                    </div>
                    <div class="main_checkbox_sec" id="types">
                        <div class="checkbox_dropdown checkbox_dropdown_types">

                            <div class="checkbox_dropdown_inner">';

                                $c .= '<input type="search" placeholder="Search here.. " class="typ_searchfield">';
                                
                                $all_types = gettypes();
                                foreach( $all_types as $typ ){

                                    $selected_parent_typ = '';
                                    if(isset($_GET['type']) && is_array($_GET['type']) && in_array($typ['id'],$_GET['type'])) {
                                        $selected_parent_typ = ' checked ';
                                    }

                                    $parentt = $typ['id'];
                                    $sub_typ = gettypes( $parentt );
                                    $sub_typ_toggle = '';
                                    if( is_array($sub_typ) && count($sub_typ) > 0 ){
                                        $sub_typ_toggle = '<span class="toggle" onclick="jQuery(\'.sub_type_div_'.$typ['id'].'\').slideToggle();">+</span>';
                                    }

                                    $c .= '<label class="checkbox_rw typ_labels" for="tmain_'.$typ['id'].'"><input '.$selected_parent_typ.' type="checkbox" label="'.$typ['name'].'" name="type[]" value="'.$typ['id'].'" id="tmain_'.$typ['id'].'"> <span>'.$typ['name'].'</span> '.$sub_typ_toggle.'</label>';
                                    
                                    $c .= '<div class="sub_loc_div sub_type_div sub_type_div_'.$typ['id'].'" style="display:none;">';
                                        foreach( $sub_typ as $styp ){

                                            $selected_child_typ = '';
                                            if(isset($_GET['type']) && is_array($_GET['type']) && in_array($styp['id'],$_GET['type'])) {
                                                $selected_child_typ = ' checked ';
                                            }

                                            $c .= '<label class="checkbox_rw typ_labels" for="tsub_'.$styp['id'].'"><input '.$selected_child_typ.' type="checkbox" label="'.$styp['name'].'" name="type[]" value="'.$styp['id'].'" id="tsub_'.$styp['id'].'"> <span>'.$styp['name'].'</span></label>';

                                        }
                                    $c .= '</div>';

                                }

                            $c .= '</div>

                            <div class="button">
                                <button type="button" class="clear">Clear</button>
                                <button type="button" class="apply">Apply &raquo;</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="column price_input_column">
                    <div class="price_label_div" style="cursor:pointer;">
                        <label class="col_label">'.$label_min_price.' - '.$label_max_price.'</label>
                        <span class="txt_span"><span class="minprice_lbl">'.$label_min_price.'</span> - <span class="maxprice_lbl">'.$label_max_price.'</span></span>
                    </div>
                    <div class="main_checkbox_sec" id="prices">
                        <div class="checkbox_dropdown checkbox_dropdown_prices">

                            <div class="checkbox_dropdown_inner pryc_dv_inr" label_1="'.$label_min_price.'" label_2="'.$label_max_price.'">';

                                $c .= '<div class="prycs_lst">';

                                    $c .= '<div class="min_pricelist_maindv">
                                        <h5>'.$label_min_price.'</h5>';

                                        $max_price = $sale_price;
                                        if( !empty(trim($max_price)) ){

                                            $max_price_exp = explode(",", $max_price);
                                            $x= 1;
                                            $length = count($max_price_exp);

                                            foreach( $max_price_exp as $maxpryc ){

                                                $v = number_format($maxpryc, 0, '',$atts['thousands']);
                                                if($x === $length){
                                                    $v = $v.'+'; 
                                                } else{
                                                    $v = $v;
                                                }

                                                $c .= '<label class="min_pricelist_label" for="price_min_'.$maxpryc.'">
                                                    <input type="radio" name="list_price_min" class="list_price_min" value="'.$maxpryc.'" id="price_min_'.$maxpryc.'">
                                                    <span>'.sprintf($atts['format'],$v).'</span>
                                                </label>';

                                                $x++;
                                            }

                                        }
                                        
                                    $c .= '</div>';

                                    $c .= '<div class="max_pricelist_maindv">
                                        <h5>'.$label_max_price.'</h5>';

                                        $max_price = $sale_price;
                                        if( !empty(trim($max_price)) ){

                                            $max_price_exp = explode(",", $max_price);
                                            $x= 1;
                                            $length = count($max_price_exp);

                                            foreach( $max_price_exp as $maxpryc ){

                                                $v = number_format($maxpryc, 0, '',$atts['thousands']);
                                                if($x === $length){
                                                    $v = $v.'+'; 
                                                } else{
                                                    $v = $v;
                                                }

                                                $c .= '<label class="max_pricelist_label" for="price_max_'.$maxpryc.'">
                                                    <input type="radio" name="list_price_max" class="list_price_max" value="'.$maxpryc.'" id="price_max_'.$maxpryc.'">
                                                    <span>'.sprintf($atts['format'],$v).'</span>
                                                </label>';

                                                $x++;
                                            }

                                        }
                                        
                                    $c .= '</div>';

                                $c .= '</div>';

                            $c .= '</div>

                        </div>
                    </div>
                </div>

                <div class="column bed_bath_input_column">
                    <div class="bed_bath_label_div" style="cursor:pointer;">
                        <label class="col_label">'. $label_bed .' / '. $label_bath .'</label>
                        <span class="txt_span"><span class="bedroom_labl">'. $label_bed .'</span> / <span class="bathroom_labl">'. $label_bath .'</span></span>
                    </div>
                    <div class="main_checkbox_sec" id="bed_bath">
                        <div class="checkbox_dropdown checkbox_dropdown_bed_bath">

                            <div class="checkbox_dropdown_inner bedbaths_dv_inr" label_1="'.$label_bed.'" label_2="'.$label_bath.'">';

                                $c .= '<div class="bedrooms">
                                    <h5>'.$label_bed.'</h5>
                                    <div class="bedlist_maindv">';

                                    $bedrooms = array('1|1+','2|2+','3|3+','4|4+','5|5+','6|6+','7|7+','8|8+','9|9+','10|10+');
                                    if( is_array($bedrooms) && count($bedrooms) > 0 ){

                                        foreach( $bedrooms as $minbedroom ){
                                            $minbedroom_exp = explode("|", $minbedroom);

                                            $c .= '<label class="bedlist_label" for="bed_'.$minbedroom_exp[0].'">
                                                <input type="radio" name="bedrooms_min" class="bedlist" value="'.$minbedroom_exp[0].'" id="bed_'.$minbedroom_exp[0].'">
                                                <span>'.$minbedroom_exp[1].'</span>
                                            </label>';

                                        }

                                    }

                                    $c .= '</div>
                                </div>
                                <div class="bathrooms">
                                    <h5>'.$label_bath.'</h5>
                                    <div class="bathlist_maindv">';

                                    $bathrooms = array('1|1+','2|2+','3|3+','4|4+','5|5+','6|6+','7|7+','8|8+','9|9+','10|10+');
                                    if( is_array($bathrooms) && count($bathrooms) > 0 ){

                                        foreach( $bathrooms as $minbathroom ){
                                            $minbathroom_exp = explode("|", $minbathroom);

                                            $c .= '<label class="bathlist_label" for="bath_'.$minbathroom_exp[0].'">
                                                <input type="radio" name="bathrooms_min" class="bathlist" value="'.$minbathroom_exp[0].'" id="bath_'.$minbathroom_exp[0].'">
                                                <span>'.$minbathroom_exp[1].'</span>
                                            </label>';
                                            
                                        }

                                    }

                                    $c .= '</div>
                                </div>';

                            $c .= '</div>

                        </div>
                    </div>
                </div>

                <div class="submit desktop_submit">
                    <button class="submit_btn_search" type="submit" title="'.$label_submit.'">&nbsp;</button>
                </div> 

                <div class="advanced_search_div">

                    <div class="column">
                        <label class="col_label">'.$label_15.'</label>
                        <input type="text" id="build_size_min" name="build_size_min" value="" placeholder="'.$label_15.'">
                    </div>

                    <div class="column">
                        <label class="col_label">'.$label_17.'</label>
                        <input type="text" id="terrace_size_min" name="terrace_size_min" value="" placeholder="'.$label_17.'">
                    </div>

                    <div class="column">
                        <label class="col_label">'.$label_13.'</label>
                        <input type="text" id="plot_size_min" name="plot_size_min" value="" placeholder="'.$label_13.'">
                    </div>

                    <div class="column features_input_column">
                        <div class="feature_label_div" style="cursor:pointer;">
                            <label class="col_label">'.$features_heading.'</label>
                            <input type="text" class="features_input" placeholder="'.$features_heading.'" readonly>
                        </div>
                        <div class="main_checkbox_sec" id="features">
                            <div class="checkbox_dropdown checkbox_dropdown_features">

                                <div class="checkbox_dropdown_inner">';

                                    $c .= '<input type="search" placeholder="Search here.. " class="ftr_searchfield">';

                                    $all_features = getfeatures();

                                    foreach( $all_features as $mfeature ){

                                        $selected_parent = '';
                                        if(isset($_GET['features']) && is_array($_GET['features']) && in_array($mfeature['id'],$_GET['features'])) {
                                            $selected_parent = ' checked ';
                                        }

                                        $parentt = $mfeature['id'];
                                        $sub_feature = getfeatures( $parentt );
                                        $sub_ftr_toggle = '';
                                        if( isset($sub_feature['value_ids']) && count($sub_feature['value_ids'])>0 ){
                                            $sub_ftr_toggle = '<span class="toggle" onclick="jQuery(\'.sub_cfeature_div_'.$mfeature['id'].'\').slideToggle();">+</span>';
                                        }

                                        $c .= '<label class="ftr_labels checkbox_rw" for="fmain_'.$mfeature['id'].'"><input type="checkbox" '.$selected_parent.' label="'.$mfeature['name'].'" name="features[]" id="fmain_'.$mfeature['id'].'" value="'.$mfeature['id'].'"> <span>'.$mfeature['name'].'</span> '.$sub_ftr_toggle.'</label>';

                                        $c .= '<div class="sub_loc_div sub_cfeature_div sub_cfeature_div_'.$mfeature['id'].'" style="display:none;">';
                                            foreach( $sub_feature['value_ids'] as $sfeature ){

                                                $selected_child = '';
                                                if(isset($_GET['features']) && is_array($_GET['features']) && in_array($sfeature['id'], $_GET['features'])) {
                                                    $selected_child = ' checked ';
                                                }

                                                $c .= '<label class="ftr_labels checkbox_rw" for="fsub_'.$sfeature['id'].'"><input '.$selected_child.' type="checkbox" label="'.$sfeature['name'].'" name="features[]" value="'.$sfeature['id'].'" id="fsub_'.$sfeature['id'].'"> <span>'.$sfeature['name'].'</span></label>';

                                            }
                                        $c .= '</div>';

                                    }

                                $c .= '</div>

                                <div class="button">
                                    <button type="button" class="clear">Clear</button>
                                    <button type="button" class="apply">Apply &raquo;</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="submit mobile_submit">
                    <button class="submit_btn_search" type="submit" title="'.$label_submit.'">&nbsp;</button>
                </div> 

            </div>
            <div class="cleardata">
                <button type="reset">'.$label_reset.'</button>
                 &nbsp; 
                <button type="button" onclick="jQuery(\'.advanced_search_div\').toggleClass(\'advanced_search_div_flex\')">'.$advanced_search.'</button>
            </div>
        </div>


    </form>';

    return $c;

}


//map
add_shortcode('sm_map_shortcode', 'sm_map_shortcode_func');
function sm_map_shortcode_func(){

    $page_url = ( !empty(getlabels('result_page_url')) ) ? getlabels('result_page_url') : "/property-search/";
    $search_link = $page_url;

    $location_slug = "location[]";

    $pos = array('122__Estepona', '109__Benahavís', '308__Nueva Andalucía', '241__Puerto Banús', '247__Golden Mile', '30__Marbella', '102__Mijas', '36__Fuengirola', '118__Benalmadena');
    $i = '1';
    foreach($pos as $position_name){

        $position_name_exp = explode("__", $position_name);
        $pos_id[$i] = $position_name_exp[0];
        $pos_name[$i] = $position_name_exp[1];

        if( isset($pos_id[$i]) && !empty($pos_id[$i]) ){

            //
            $abbc[$i] = array(
                "resale"=>"ref_no=&location%5B%5D=".$pos_id[$i]."&search_location_1=".$pos_id[$i]."&bedrooms_min=&bathrooms_min=&list_price_min=&list_price_max=&listing_type=resale&perpage=",
                "development"=>"ref_no=&location%5B%5D=".$pos_id[$i]."&search_location_1=".$pos_id[$i]."&bedrooms_min=&bathrooms_min=&list_price_min=&list_price_max=&listing_type=development&perpage=",
            );
            $countss[$i] = [];
            foreach($abbc[$i] as $kkkasd => $abbb){
                parse_str($abbb, $_GET);
                $resultss[$i] = new InmoLinkResults();
                $argss[$i] = $resultss[$i]->parseGetParams();
                $argss[$i] = array_filter($argss[$i]);
                $resultss[$i]->fetch_properties($argss[$i]);
                $countss[$i][$kkkasd]['count'] = $resultss[$i]->count;
            }

            if( isset($countss[$i]['resale']['count']) && !empty(trim($countss[$i]['resale']['count'])) ){
                $resale_count[$i] = $countss[$i]['resale']['count'];
            } else {
                $resale_count[$i] = 0;
            }

            if( isset($countss[$i]['development']['count']) && !empty(trim($countss[$i]['development']['count'])) ){
                $development_count[$i] = $countss[$i]['development']['count'];
            } else {
                $development_count[$i] = 0;
            }
            //

        }
        
        $i++;

    }

    $c = '<div class="map_main_div">
        <div class="map-container">
            <img decoding="async" class="w-100" src="'.PC_PLUGINLINK.'/css/MAPA.svg" alt="">';

            if( isset($pos_id[1]) && !empty($pos_id[1]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[1].'" id="estepona-node" class="node node-big">
                    <span><span><span></span></span></span>
                    <label>'.$pos_name[1].'</label>
                </a>';
            }
                
            if( isset($pos_id[2]) && !empty($pos_id[2]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[2].'" id="benahavis-node" class="node node-big">
                    <label>'.$pos_name[2].'</label>
                    <span><span><span></span></span></span>
                </a>';
            }

            if( isset($pos_id[3]) && !empty($pos_id[3]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[3].'" id="nuevaandalucia-node" class="node node-small">
                    <label>'.$pos_name[3].'</label>
                    <span><span><span></span></span></span>
                </a>';
            }

            if( isset($pos_id[4]) && !empty($pos_id[4]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[4].'" id="puertobanus-node" class="node node-small">
                    <label>'.$pos_name[4].'</label>
                    <span><span><span></span></span></span>
                </a>';
            }

            if( isset($pos_id[5]) && !empty($pos_id[5]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[5].'" id="goldenmile-node" class="node node-small">
                    <label>'.$pos_name[5].'</label>
                    <span><span><span></span></span></span>
                </a>';
            }

            if( isset($pos_id[6]) && !empty($pos_id[6]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[6].'" id="marbella-node" class="node node-big">
                    <span><span><span></span></span></span>
                    <label>'.$pos_name[6].'</label>
                </a>';
            }

            if( isset($pos_id[7]) && !empty($pos_id[7]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[7].'" id="mijas-node" class="node node-big">
                    <span><span><span></span></span></span>
                    <label>'.$pos_name[7].'</label>
                </a>';
            }

            if( isset($pos_id[8]) && !empty($pos_id[8]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[8].'" id="fuengirola-node" class="node node-big">
                    <span><span><span></span></span></span>
                    <label>'.$pos_name[8].'</label>
                </a>';
            }

            if( isset($pos_id[9]) && !empty($pos_id[9]) ){
                $c .= '<a href="'.$search_link.'?'.$location_slug.'='.$pos_id[9].'" id="benalmadena-node" class="node node-big">
                    <span><span><span></span></span></span>
                    <label>'.$pos_name[9].'</label>
                </a>';
            }

        $c .= '</div>

        <div class="map_locations_div" style="flex-wrap:unset;">';

            if( isset($pos_id[1]) && !empty($pos_id[1]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[1].'">'.$pos_name[1].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[1].'&listing_type=development">New Developments ('.$development_count[1].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[1].'&listing_type=resale">Resale Properties ('.$resale_count[1].')</a></li>
                    </ul>
                </div>';
            }

            if( isset($pos_id[2]) && !empty($pos_id[2]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[2].'">'.$pos_name[2].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[2].'&listing_type=development">New Developments ('.$development_count[2].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[2].'&listing_type=resale">Resale Properties ('.$resale_count[2].')</a></li>
                    </ul>
                </div>';
            }

            if( isset($pos_id[3]) && !empty($pos_id[3]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[3].'">'.$pos_name[3].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[3].'&listing_type=development">New Developments ('.$development_count[3].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[3].'&listing_type=resale">Resale Properties ('.$resale_count[3].')</a></li>
                    </ul>
                </div>';
            }

            if( isset($pos_id[4]) && !empty($pos_id[4]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[4].'">'.$pos_name[4].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[4].'&listing_type=development">New Developments ('.$development_count[4].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[4].'&listing_type=resale">Resale Properties ('.$resale_count[4].')</a></li>
                    </ul>
                </div>';
            }

            if( isset($pos_id[5]) && !empty($pos_id[5]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[5].'">'.$pos_name[5].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[5].'&listing_type=development">New Developments ('.$development_count[5].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[5].'&listing_type=resale">Resale Properties ('.$resale_count[5].')</a></li>
                    </ul>
                </div>';
            }

            if( isset($pos_id[6]) && !empty($pos_id[6]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[6].'">'.$pos_name[6].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[6].'&listing_type=development">New Developments ('.$development_count[6].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[6].'&listing_type=resale">Resale Properties ('.$resale_count[6].')</a></li>
                    </ul>
                </div>';
            }

            /*if( isset($pos_id[7]) && !empty($pos_id[7]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[7].'">'.$pos_name[7].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[7].'&listing_type=development">New Developments ('.$development_count[7].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[7].'&listing_type=resale">Resale Properties ('.$resale_count[7].')</a></li>
                    </ul>
                </div>';
            }

            if( isset($pos_id[8]) && !empty($pos_id[8]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[8].'">'.$pos_name[8].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[8].'&listing_type=development">New Developments ('.$development_count[8].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[8].'&listing_type=resale">Resale Properties ('.$resale_count[8].')</a></li>
                    </ul>
                </div>';
            }

            if( isset($pos_id[9]) && !empty($pos_id[9]) ){
                $c .= '<div class="loc_col">
                    <ul>
                        <li class="head"><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[9].'">'.$pos_name[9].'</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[9].'&listing_type=development">New Developments ('.$development_count[9].')</a></li>
                        <li><a href="'.$search_link.'?'.$location_slug.'='.$pos_id[9].'&listing_type=resale">Resale Properties ('.$resale_count[9].')</a></li>
                    </ul>
                </div>';
            }*/

        $c .= '</div>
    </div>';

    return $c;

}