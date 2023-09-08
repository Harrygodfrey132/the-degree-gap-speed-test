<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('id', 'experienceFrm');
$frm->setFormTagAttribute('class', 'form');
$frm->setFormTagAttribute('onsubmit', 'setupTeacherQualification(this); return(false);');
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
                                    <?php echo $usrAddLatitude->getCaption(); ?>
                                    <?php if ($usrAddLatitude->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddLatitude->getHtml(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $usrAddLongitude->getCaption(); ?>
                                    <?php if ($usrAddLongitude->requirement->isRequired()) { ?>
                                        <span class="spn_must_field">*</span>
                                    <?php } ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $usrAddLongitude->getHtml(); ?>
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
            <div id="map" class="col-md-6"></div>
        </div>
    </div>
    <script>
        function initMap() {
            $('#map').html('');
            const map = new google.maps.Map(document.getElementById("map"), {
                center: {
                    lat: 40.749933,
                    lng: -73.98633
                },
                zoom: 13,
                mapTypeControl: true,

            });
            const input = document.getElementById("google-autocomplete");
            const options = {
                fields: ["formatted_address", "geometry", "name", "place_id", "address_components"],
                strictBounds: false,
            };

            const autocomplete = new google.maps.places.Autocomplete(input, options);
            // Bind the map's bounds (viewport) property to the autocomplete object,
            // so that the autocomplete requests use the current map bounds for the
            // bounds option in the request.
            autocomplete.bindTo("bounds", map);

            const infowindow = new google.maps.InfoWindow();
            const infowindowContent = document.getElementById("infowindow-content");

            infowindow.setContent(infowindowContent);

            const marker = new google.maps.Marker({
                map,
                anchorPoint: new google.maps.Point(0, -29),
                draggable: true,
                animation: google.maps.Animation.DROP,
            });

            autocomplete.addListener("place_changed", () => {
                infowindow.close();
                marker.setVisible(false);

                const place = autocomplete.getPlace();

                console.log(place);

                if (!place.geometry || !place.geometry.location) {
                    // User entered the name of a Place that was not suggested and
                    // pressed the Enter key, or the Place Details request failed.
                    window.alert("No details available for input: '" + place.name + "'");
                    return;
                }

                var pin = place.address_components[place.address_components.length - 1].long_name;
                var country = place.address_components[place.address_components.length - 2].long_name;
                var state = place.address_components[place.address_components.length - 3].long_name;
                var city = place.address_components[place.address_components.length - 4].long_name;
                console.log(pin);
                console.log(country);
                console.log(state);
                console.log(city);


                // If the place has a geometry, then present it on a map.
                if (place.geometry.viewport) {
                    map.fitBounds(place.geometry.viewport);
                } else {
                    map.setCenter(place.geometry.location);
                    map.setZoom(17);
                }

                marker.setPosition(place.geometry.location);
                marker.setVisible(true);
                infowindowContent.children["place-name"].textContent = place.name;
                infowindowContent.children["place-address"].textContent =
                    place.formatted_address;
                infowindow.open(map, marker);
            });

        }

        window.initMap = initMap;
        $(document).ready(function() {
            window.initMap();
        });
    </script>