<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('id', 'experienceFrm');
$frm->setFormTagAttribute('class', 'form');
$frm->setFormTagAttribute('onsubmit', 'setupAddress(this); return(false);');
$usrAddresses = $frm->getField('usradd_address');
$usrAddPhone = $frm->getField('usradd_phone');
$usrAddCity = $frm->getField('usradd_city');
$usrAddState = $frm->getField('usradd_state_id');
$usrAddZipcode = $frm->getField('usradd_zipcode');
$usrAddPlaceId = $frm->getField('usradd_place_id');
$usrAddPlaceName = $frm->getField('usradd_place_name');
$usrAddLatitude = $frm->getField('usradd_latitude');
$usrAddLongitude = $frm->getField('usradd_longitude');
$usrAddDefault = $frm->getField('usradd_default');
$usrAddType = $frm->getField('usradd_type');
$resetBtn = $frm->getField('btn_reset');
$submitBtn = $frm->getField('btn_submit');
?>
<div class="facebox-panel">
    <div class="facebox-panel__head">
        <h4><?php echo Label::getLabel('LBL_Address'); ?></h4>
    </div>
    <div class="facebox-panel__body">
        <div class="row">
            <div class="col-md-6">
                <?php echo $frm->getFormTag(); ?>
                <?php echo $frm->getFieldHtml('usradd_id'); ?>
                <?php echo $frm->getFieldHtml('usradd_place_name'); ?>
                <?php echo $frm->getFieldHtml('usradd_place_id'); ?>
                <?php echo $frm->getFieldHtml('usradd_country_id'); ?>
                <?php echo $frm->getFieldHtml('usradd_latitude'); ?>
                <?php echo $frm->getFieldHtml('usradd_longitude'); ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddresses->getCaption(); ?>
                                    <?php if ($usrAddresses->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddresses->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddPhone->getCaption(); ?>
                                    <?php if ($usrAddPhone->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddPhone->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddCity->getCaption(); ?>
                                    <?php if ($usrAddCity->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddCity->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddState->getCaption(); ?>
                                    <?php if ($usrAddState->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddState->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddType->getCaption(); ?>
                                    <?php if ($usrAddType->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddType->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddZipcode->getCaption(); ?>
                                    <?php if ($usrAddZipcode->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddZipcode->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddDefault->getCaption(); ?>
                                    <?php if ($usrAddDefault->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddDefault->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row form-action-sticky">
                    <div class="col-sm-12">
                        <div class="field-set margin-bottom-0">
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $submitBtn->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
                <?php echo $frm->getExternalJS(); ?>
            </div>
            <div class="col-md-6">
                <div class="col-md-12">
                    <div class="field-set">
                        <div class="field-wraper">
                            <div class="field_cover">
                                <input id="google-autocomplete" type="text"  value=""  placeholder="Enter a location" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="map" style="width: 100%;height:100%;"></div>
            </div>
        </div>
    </div>
    <script>
        var lat = <?php echo $usrAddLatitude->value; ?>;
        var lng = <?php echo $usrAddLongitude->value; ?>;
        var name = '<?php echo $usrAddPlaceName->value; ?>';
        var address = '<?php echo $usrAddresses->value; ?>';
        var marker = null;
        var infowindow = null;
        

        function initMap() {
            console.log(lat);
            console.log(lng);
            var latlng = new google.maps.LatLng(lat, lng);
            const input = document.getElementById("google-autocomplete");
            const options = {
                fields: ["formatted_address", "geometry", "name", "place_id", "address_components"],
                strictBounds: false,
            };
            $('#map').html('');
            const map = new google.maps.Map(document.getElementById("map"), {
                center: {
                    lat: lat,
                    lng: lng
                },
                zoom: 20,
                mapTypeControl: true,

            });
            marker = new google.maps.Marker({
                map: map,
                draggable: true,
                position: latlng,
                anchorPoint: new google.maps.Point(0, -29)
            });
            infowindow = new google.maps.InfoWindow({
                content: address,
                ariaLabel: name,
            });

            setMarker(latlng, name, address, map);
            const autocomplete = new google.maps.places.Autocomplete(input, options);
            autocomplete.setTypes(['establishment']);
            // Bind the map's bounds (viewport) property to the autocomplete object,
            // so that the autocomplete requests use the current map bounds for the
            // bounds option in the request.
            autocomplete.bindTo("bounds", map);
            autocomplete.addListener("place_changed", () => {
                const place = autocomplete.getPlace();
                setMarker(place.geometry.location, place.name, place.formatted_address, map);
                console.log(place.address_components);
                if (place.geometry.viewport) {
                    map.fitBounds(place.geometry.viewport);
                } else {
                    map.setCenter(place.geometry.location);
                    map.setZoom(17);
                }
                setFormValues(place);
            });

        }

        function setFormValues(place) {
            var buildingNo = place.address_components[0].long_name;
            var street = place.address_components[1].long_name + ',' + place.address_components[2].long_name;
            var pin = place.address_components[place.address_components.length - 1].long_name;
            var country = place.address_components[place.address_components.length - 2].long_name;
            var state = place.address_components[place.address_components.length - 3].long_name;
            var city = place.address_components[place.address_components.length - 4].long_name;

            document.frmAddressInfo.usradd_place_id.value = place.place_id;
            document.frmAddressInfo.usradd_place_name.value = place.name;
            document.frmAddressInfo.usradd_latitude.value = place.geometry.location.lat();
            document.frmAddressInfo.usradd_longitude.value = place.geometry.location.lng();
            document.frmAddressInfo.usradd_zipcode.value = pin;
            document.frmAddressInfo.usradd_address.value = buildingNo + ',' + street;
            document.frmAddressInfo.usradd_city.value = city;
            $('#google-autocomplete').val(place.formatted_address);
            setInfoWindow(buildingNo + ',' + street, place.name);
        }

        function setMarker(latlng, name, address, map) {
            //marker.setVisible(false);
            marker.setPosition(latlng);
            marker.setVisible(true);
            marker.addListener('dragend', function() {
                geocodePosition(marker.getPosition());
            });
           
        }

        function setInfoWindow(address, name) {
            if(address == ''){
                return true;
            }
            infowindow.setContent(address);
            infowindow.setOptions(name);
            infowindow.close();
            infowindow.open(map, marker);
        }

        function geocodePosition(pos) {
            console.log(pos);
            geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                latLng: pos
            }, function(responses) {
                if (responses && responses.length > 0) {
                    console.log(responses[0].geometry.location.lng());
                    setFormValues(responses[0]);
                } else {
                    console.log('Cannot determine address at this location.');
                }
            });
        }

        window.initMap = initMap;
        $(document).ready(function() {
            window.initMap();
        });
    </script>