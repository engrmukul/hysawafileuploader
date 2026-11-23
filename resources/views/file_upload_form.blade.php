@extends('layouts.app')

@section('content')
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <form action="{{ route('file-upload.upload') }}" method="POST" enctype="multipart/form-data" id="myForm">
            @csrf
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="user_id"></label>
                        <input type="hidden" name="user_id" id="user_id" class="form-control" value="{{ $userId }}">
                        <label for="upload_type">Upload Type</label>
                        <select name="upload_type" id="upload_type" class="form-control" required>
                            <option value="">Select Upload Type</option>
                            <option value="institute" {{ (old('upload_type', $uploadType ?? '') == 'institute') ? 'selected' : '' }}>Institute</option>
                            <option value="infrastructure" {{ (old('upload_type', $uploadType ?? '') == 'infrastructure') ? 'selected' : '' }}>Infrastructure</option>
                            <option value="inspection" {{ (old('upload_type', $uploadType ?? '') == 'inspection') ? 'selected' : '' }}>Sanitary Inspection</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="district">District</label>
                        <select name="district" id="district" class="form-control" required>
                            <option value="">Select District</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" {{ (old('district', $institutionDetails->distid ?? '') == $district->id) ? 'selected' : '' }}>
                                    {{ $district->distname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="upazila">Upazila</label>
                        <select name="upazila" id="upazila" class="form-control" required>
                            <option value="">Select Upazila</option>
                            @foreach($upazilas as $upazila)
                                <option value="{{ $upazila->id }}" {{ (old('upazila', $institutionDetails->upid ?? '') == $upazila->id) ? 'selected' : '' }}>
                                    {{ $upazila->upname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="union">Union</label>
                        <select name="union" id="union" class="form-control" required>
                            <option value="">Select Union</option>
                            @foreach($unions as $union)
                                <option value="{{ $union->id }}" {{ (old('union', $institutionDetails->unid ?? '') == $union->id) ? 'selected' : '' }}>
                                    {{ $union->unname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="institution_type">Institution Type</label>
                        <select name="institution_type" id="institution_type" class="form-control" required>
                            <option value="">Select Type</option>
                            @foreach($institutionTypes as $type)
                                <option value="{{ $type->sch_type_edu }}" {{ (old('institution_type', $institutionDetails->sch_type_edu ?? '') == $type->sch_type_edu) ? 'selected' : '' }}>
                                    {{ $type->sch_type_edu }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="institution_name">Institution Name</label>
                        <select name="institution_id" id="institution_name" class="form-control" required>
                            <option value="">Select Institution</option>
                            @foreach($institutions as $institution)
                                <option value="{{ $institution->id }}"
                                    data-sch-name-en="{{ $institution->sch_name_en }}"
                                    data-lat="{{ $institution->lat }}"
                                    data-lon="{{ $institution->lon }}"
                                    {{ (old('institution_id', $institutionDetails->id ?? '') == $institution->id) ? 'selected' : '' }}>
                                    {{ $institution->sch_name_en }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="form-group" id="institution_name_1_group">
                        <label for="institution_name">Institution English Name (For Edit)</label>
                        <input type="text" name="institution_name" id="institution_name_1" value="{{ old('institution_name', $institutionDetails->sch_name_en ?? '') }}" class="form-control">
                    </div>
                    <!-- <div class="form-group" id="institution_name_1_bn_group">
                        <label for="institution_name_1_bn">Institution Bangla Name</label>
                        <input type="text" name="institution_name_1_bn" id="institution_name_1_bn" class="form-control" required>
                    </div> -->
                    <div class="form-group" id="institution_latitude_group">
                        <label for="institution_latitude">Latitude</label>
                        <input type="text" name="institution_latitude" id="institution_latitude" value="{{ old('institution_latitude', $institutionDetails->lat ?? '') }}" class="form-control">
                    </div>
                    <div class="form-group" id="institution_longitude_group">
                        <label for="institution_longitude">Longitude</label>
                        <input type="text" name="institution_longitude" id="institution_longitude" value="{{ old('institution_longitude', $institutionDetails->lon ?? '') }}" class="form-control">
                    </div>
                    <div class="form-group" id="infrastructure_group">
                        <label for="infrastructure_name">Infrastructure Name</label>
                        <select name="infrastructure_id" id="infrastructure_name" class="form-control">
                            <option value="">Select Infrastructure</option>
                            @foreach($infrastructures as $infrastructure)
                                <option value="{{ $infrastructure->id }}" {{ (old('infrastructure_id', $waterId ?? '') == $infrastructure->water_id) ? 'selected' : '' }}>
                                    {{ $infrastructure->water_id }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" id="inspaction_date_section">
                        <label for="inspaction_date">Inspaction Date</label>
                        <select name="inspection_date" id="inspaction_date" class="form-control">
                            <option value="">Select Date</option>
                            @if(!empty($sanv2->inspection_date))
                                <option value="{{ $sanv2->inspection_date }}" {{ (old('inspection_date', $sanv2->inspection_date) == $sanv2->inspection_date) ? 'selected' : '' }}>
                                    {{ $sanv2->inspection_date }}
                                </option>
                            @endif
                        </select>
                    </div>


                    <div class="form-group">
                        <label for="files">Files</label>
                        <input type="file" name="files[]" id="files" class="form-control" accept="image/*" multiple onchange="validateImageLimit(this)">
                        <div id="new-image-preview-label" class="mt-2" style="display:none;font-size:12px;font-weight:bold;">Newly Selected Images</div>
                        <div id="file-preview" class="mt-2 row"></div>

                        @if(isset($institutionDetails) && !empty($institutionDetails))
                            <div id="previous-image-preview-label" class="mt-2" style="font-size:12px;font-weight:bold;">Previous Images</div>
                            <div id="previous-image-preview" class="mt-2 row">
                                <div class="preview-img-wrapper">
                                    @php
                                        $dist = $institutionDetails->dist_id ?? $institutionDetails->distid ?? null;
                                        $uploadTypeValue = old('upload_type', $uploadType ?? '');
                                    @endphp

                                    @if(!empty($sanv2))
                                        @foreach (['image1', 'image2', 'image3'] as $slot)
                                            @if(!empty($sanv2->$slot))
                                                <div class="preview-img-wrapper">
                                                    <img src="{{ 'http://www.hysawa.com/mis/public/' . ltrim($sanv2->$slot, '/') }}"
                                                        class="preview-img"
                                                        style="width:100px;height:100px;object-fit:cover;">
                                                    <button type="button" class="remove-img-btn delete-image-btn" data-url="/delete-inspection-image"
                                                        data-inspection-id="{{ $sanv2->id }}" data-slot="{{ $slot }}" title="Delete image">&times;</button>
                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        @foreach ($allImages as $img)
                                            @php
                                                $filename = $img->image ?? null;
                                                if (!$filename) {
                                                    continue;
                                                }

                                                $filename = ltrim($filename, '/');

                                                if ($dist == 6) {
                                                    // Path for district 6
                                                    $folderName = ($uploadTypeValue === 'institute')
                                                        ? 'SafePani_School_Baseline_Photo'
                                                        : 'SafePani_Waterpoints_Photo';

                                                    $imgPath = "http://www.hysawa.com/mis/public/sp_assets/{$folderName}/{$filename}";
                                                } else {
                                                    // Path for other districts
                                                    $folder = ($uploadTypeValue === 'institute')
                                                        ? 'sp_satkhira_inst'
                                                        : 'sp_satkhira_infras';

                                                    $imgPath = Storage::disk('mis_uploads')->url("{$folder}/{$filename}");
                                                }
                                            @endphp

                                            @php
                                                $isCurrentImage = isset($img->is_current_image) && $img->is_current_image == 1;
                                                $isActive = !isset($img->status) || $img->status !== 'inactive';
                                            @endphp
                                            <div class="preview-img-wrapper">
                                                <img src="{{ $imgPath }}" class="preview-img"
                                                    style="width:100px;height:100px;object-fit:cover;">
                                                <button type="button" class="remove-img-btn delete-image-btn" data-image-id="{{ $img->id }}" title="Delete image">&times;</button>
                                                <div class="current-image-radio">
                                                    <input type="radio" name="current_image" class="current-image-selector"
                                                        data-image-id="{{ $img->id }}"
                                                        {{ $isCurrentImage ? 'checked' : '' }}
                                                        {{ !$isActive ? 'disabled' : '' }}>
                                                    <label>Current Image</label>
                                                </div>
                                                <div class="image-status-toggle">
                                                    <label class="switch">
                                                        <input type="checkbox" class="image-status-selector"
                                                            data-image-id="{{ $img->id }}"
                                                            {{ $isActive ? 'checked' : '' }}
                                                            {{ $isCurrentImage ? 'disabled' : '' }}>
                                                        <span class="slider"></span>
                                                    </label>
                                                    <span class="image-status-label">{{ $isActive ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @else
                            <div id="previous-image-preview" class="mt-2 row">
                                <span class="text-muted">No previous image found.</span>
                            </div>
                        @endif
                    </div>

                </div>

                <style>
                    .preview-img {
                        max-width: 100px;
                        max-height: 100px;
                        margin: 5px;
                        position: relative;
                    }

                    .remove-img-btn {
                        position: absolute;
                        top: 0;
                        right: 0;
                        background: rgba(255, 0, 0, 0.7);
                        color: #fff;
                        border: none;
                        border-radius: 50%;
                        width: 24px;
                        height: 24px;
                        cursor: pointer;
                        z-index: 2;
                    }

                    .preview-img-wrapper {
                        display: inline-block;
                        position: relative;
                    }

                    .current-image-radio {
                        text-align: center;
                        margin-top: 5px;
                    }

                    .current-image-radio input[type="radio"] {
                        cursor: pointer;
                    }

                    .current-image-radio label {
                        font-size: 12px;
                        margin-left: 3px;
                        cursor: pointer;
                    }

                    .image-status-toggle {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin-top: 4px;
                    }

                    .image-status-toggle .switch {
                        position: relative;
                        display: inline-block;
                        width: 34px;
                        height: 18px;
                    }

                    .image-status-toggle .switch input {
                        opacity: 0;
                        width: 0;
                        height: 0;
                    }

                    .image-status-toggle .slider {
                        position: absolute;
                        cursor: pointer;
                        top: 0;
                        left: 0;
                        right: 0;
                        bottom: 0;
                        background-color: #ccc;
                        transition: .2s;
                        border-radius: 18px;
                    }

                    .image-status-toggle .slider:before {
                        position: absolute;
                        content: "";
                        height: 14px;
                        width: 14px;
                        left: 2px;
                        bottom: 2px;
                        background-color: #fff;
                        transition: .2s;
                        border-radius: 50%;
                    }

                    .image-status-toggle input:checked + .slider {
                        background-color: #28a745;
                    }

                    .image-status-toggle input:checked + .slider:before {
                        transform: translateX(16px);
                    }

                    .image-status-toggle input:disabled + .slider {
                        opacity: 0.6;
                        cursor: not-allowed;
                    }

                    .image-status-label {
                        font-size: 12px;
                        margin-left: 5px;
                    }
                </style>
            </div>

            <!-- Submit Button Full Width -->
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>



   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Image preview and delete
            let fileInput = document.getElementById('files');
            let previewDiv = document.getElementById('file-preview');
            let filesArray = [];

            fileInput.addEventListener('change', function (e) {
                filesArray = Array.from(fileInput.files);
                renderPreviews();
            });

            function renderPreviews() {
                previewDiv.innerHTML = '';
                $('#new-image-preview-label').toggle(filesArray.length > 0);
                filesArray.forEach(function (file, idx) {
                    if (file.type.startsWith('image/')) {
                        let reader = new FileReader();
                        reader.onload = function (e) {
                            let wrapper = document.createElement('div');
                            wrapper.className = 'preview-img-wrapper';
                            let img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'preview-img';
                            img.style.width = '100px';
                            img.style.height = '100px';
                            img.style.objectFit = 'cover';
                            let btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'remove-img-btn';
                            btn.innerHTML = '&times;';
                            btn.onclick = function () {
                                filesArray.splice(idx, 1);
                                updateFileList();
                                renderPreviews();
                            };
                            wrapper.appendChild(img);
                            wrapper.appendChild(btn);
                            previewDiv.appendChild(wrapper);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            function updateFileList() {
                // Create a new DataTransfer to update the file input
                let dt = new DataTransfer();
                filesArray.forEach(function (file) {
                    dt.items.add(file);
                });
                fileInput.files = dt.files;
            }
            // Hide infrastructure_name by default
            $('#infrastructure_group').hide();


            //default institution_name_1, institution_latitude, institution_longitude hide
            $('#institution_name_1_group').hide();
            // $('#institution_name_1_bn_group').hide();
            $('#institution_latitude_group').hide();
            $('#institution_longitude_group').hide();
            $('#inspaction_date_section').hide();


            var selectedUploadType = '{{ old('upload_type', $uploadType ?? '') }}';

            if (selectedUploadType === 'infrastructure' || selectedUploadType === 'inspection') {

                    if (selectedUploadType === 'inspection') {
                        $('#inspaction_date_section').show();
                    } else {
                        $('#inspaction_date_section').hide();
                    }

                    $('#infrastructure_group').show();
                    $('#institution_name_1_group').hide();
                    // $('#institution_name_1_bn_group').hide();
                    $('#institution_latitude_group').hide();
                    $('#institution_longitude_group').hide();
                    $('#institution_name_1').val('');
                    $('#institution_name_1_bn').val('');
                    $('#institution_latitude').val('');
                    $('#institution_longitude').val('');

                } else {
                    $('#infrastructure_group').hide();
                    $('#infrastructure_name').val('');
                    $('#institution_name_1_group').show();
                    // $('#institution_name_1_bn_group').show();
                    $('#institution_latitude_group').show();
                    $('#institution_longitude_group').show();
                    $('#inspaction_date_section').hide();
                }



            // Show/hide infrastructure_name based on upload_type
            $('#upload_type').on('change', function () {


                if ($(this).val() === 'infrastructure' || $(this).val() === 'inspection') {

                    if ($(this).val() === 'inspection') {
                        $('#inspaction_date_section').show();
                    } else {
                        $('#inspaction_date_section').hide();
                    }

                    $('#infrastructure_group').show();
                    $('#institution_name_1_group').hide();
                    // $('#institution_name_1_bn_group').hide();
                    $('#institution_latitude_group').hide();
                    $('#institution_longitude_group').hide();
                    $('#institution_name_1').val('');
                    $('#institution_name_1_bn').val('');
                    $('#institution_latitude').val('');
                    $('#institution_longitude').val('');

                } else {
                    $('#infrastructure_group').hide();
                    $('#infrastructure_name').val('');
                    $('#institution_name_1_group').show();
                    // $('#institution_name_1_bn_group').show();
                    $('#institution_latitude_group').show();
                    $('#institution_longitude_group').show();
                    $('#inspaction_date_section').hide();

                    // Re-populate institution name/lat/lon for the already-selected institution
                    var currentInstitutionId = $('#institution_name').val();
                    if (currentInstitutionId) {
                        var $selectedOption = $('#institution_name option:selected');
                        var selectedInstitution = allInstitutions.find(function (institution) {
                            return institution.id == currentInstitutionId;
                        });

                        if (selectedInstitution) {
                            $('#institution_name_1').val(selectedInstitution.sch_name_en);
                            $('#institution_latitude').val(selectedInstitution.lat);
                            $('#institution_longitude').val(selectedInstitution.lon);
                            renderInstitutionImages(currentInstitutionId, $('#previous-image-preview'));
                        } else if ($selectedOption.length && $selectedOption.data('sch-name-en') !== undefined) {
                            // Fall back to the data attributes rendered on the option itself,
                            // which are always present regardless of AJAX/array timing.
                            $('#institution_name_1').val($selectedOption.data('sch-name-en'));
                            $('#institution_latitude').val($selectedOption.data('lat'));
                            $('#institution_longitude').val($selectedOption.data('lon'));
                            renderInstitutionImages(currentInstitutionId, $('#previous-image-preview'));
                        } else {
                            $('#institution_name').trigger('change');
                        }
                    }
                }
            });


            //IF $(this).val() === 'infrastructure' then image 1 image, $(this).val() === 'inspection' upto 3 image,  $('#files').attr('accept', 'image/*');
            $('#upload_type').on('change', function () {
                if ($(this).val() === 'inspection') {
                    $('#files').attr('accept', 'image/*');
                    $('#files').attr('multiple', true);
                    $('#files').off('change.maxImages').on('change.maxImages', function () {
                        if (this.files.length > 3) {
                            alert('You can upload a maximum of 3 images for inspection.');
                            this.value = '';
                        }
                    });
                } else {
                    $('#files').attr('accept', 'image/*');
                    $('#files').attr('multiple', false);
                }
            });

            $('#district').on('change', function () {
                var districtId = $(this).val();
                var $upazila = $('#upazila');
                $upazila.empty();
                $upazila.append('<option value="">Loading...</option>');
                if (districtId) {
                    $.ajax({
                        url: '/get-upazilas/' + districtId,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $upazila.empty();
                            $upazila.append('<option value="">Select Upazila</option>');
                            $.each(data, function (i, upazila) {
                                $upazila.append('<option value="' + upazila.id + '">' + upazila.upname + '</option>');
                            });
                        },
                        error: function () {
                            $upazila.empty();
                            $upazila.append('<option value="">Select Upazila</option>');
                        }
                    });
                } else {
                    $upazila.empty();
                    $upazila.append('<option value="">Select Upazila</option>');
                }
            });



            //onclick #upazila get unions
            $('#upazila').on('change', function () {
                var upazilaId = $(this).val();
                var $union = $('#union');
                $union.empty();
                $union.append('<option value="">Loading...</option>');
                if (upazilaId) {
                    $.ajax({
                        url: '/get-unions/' + upazilaId,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $union.empty();
                            $union.append('<option value="">Select Union</option>');
                            $.each(data, function (i, union) {
                                $union.append('<option value="' + union.id + '">' + union.unname + '</option>');
                            });
                        },
                        error: function () {
                            $union.empty();
                            $union.append('<option value="">Select Union</option>');
                        }
                    });
                } else {
                    $union.empty();
                    $union.append('<option value="">Select Union</option>');
                }
            });


            //onclick #union get institutions
            $('#union').on('change', function () {
            });


            let allInstitutions = @json($institutions ?? []);

            // Fetch and render the previous institute (INS) images for the given institution,
            // with the same current-image radio / active-inactive toggle markup as the initial page load.
            function renderInstitutionImages(institutionId, $prevImg) {
                if (!institutionId) {
                    $prevImg.html('<span class="text-muted">No previous image found.</span>');
                    return;
                }

                $.ajax({
                    url: '/get-institution-images/' + institutionId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (images) {
                        if (!images.length) {
                            $prevImg.html('<span class="text-muted">No previous image found.</span>');
                            return;
                        }

                        $prevImg.empty();
                        $.each(images, function (i, image) {
                            var isCurrentImage = image.is_current_image == 1;
                            var isActive = image.status !== 'inactive';
                            var wrapper = $('<div class="preview-img-wrapper"></div>');
                            wrapper.append('<img src="' + image.url + '" class="preview-img" style="width:100px;height:100px;object-fit:cover;">');
                            wrapper.append('<button type="button" class="remove-img-btn delete-image-btn" data-image-id="' + image.id + '" title="Delete image">&times;</button>');
                            wrapper.append(
                                '<div class="current-image-radio">' +
                                    '<input type="radio" name="current_image" class="current-image-selector" data-image-id="' + image.id + '"' +
                                        (isCurrentImage ? ' checked' : '') +
                                        (!isActive ? ' disabled' : '') + '>' +
                                    '<label>Current Image</label>' +
                                '</div>'
                            );
                            wrapper.append(
                                '<div class="image-status-toggle">' +
                                    '<label class="switch">' +
                                        '<input type="checkbox" class="image-status-selector" data-image-id="' + image.id + '"' +
                                            (isActive ? ' checked' : '') +
                                            (isCurrentImage ? ' disabled' : '') + '>' +
                                        '<span class="slider"></span>' +
                                    '</label>' +
                                    '<span class="image-status-label">' + (isActive ? 'Active' : 'Inactive') + '</span>' +
                                '</div>'
                            );
                            $prevImg.append(wrapper);
                        });
                    },
                    error: function () {
                        $prevImg.html('<span class="text-danger">Error loading previous image.</span>');
                    }
                });
            }
            // onclick #institution_type get institutions
            $('#institution_type').on('change', function () {
                var unionId = $('#union').val();
                var userId = $('#user_id').val(); // Assuming you have a hidden input with user ID
                var institutionType = $(this).val();
                var $institution = $('#institution_name');
                $institution.empty();
                $institution.append('<option value="">Loading...</option>');
                if (unionId && institutionType) {
                    $.ajax({
                        url: '/get-institutions/' + unionId + '/' + institutionType + '/' + userId,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            allInstitutions = data;
                            $institution.empty();
                            $institution.append('<option value="">Select Institution</option>');
                            $.each(data, function (i, institution) {
                                $institution.append(
                                    '<option value="' + institution.id + '"' +
                                        ' data-sch-name-en="' + (institution.sch_name_en || '') + '"' +
                                        ' data-lat="' + (institution.lat || '') + '"' +
                                        ' data-lon="' + (institution.lon || '') + '">' +
                                        institution.sch_name_en +
                                    '</option>'
                                );
                            });
                        },
                        error: function () {
                            $institution.empty();
                            $institution.append('<option value="">Select Institution</option>');
                        }
                    });
                } else {
                    $institution.empty();
                    $institution.append('<option value="">Select Institution</option>');
                }
            });



            // When institution is selected, fetch infrastructures
            $('#institution_name').on('change', function () {
                var institutionId = $(this).val();
                var $infrastructure = $('#infrastructure_name');
                var $prevImg = $('#previous-image-preview');
                $infrastructure.empty();
                $infrastructure.append('<option value="">Loading...</option>');
                $prevImg.empty();
                if (institutionId) {
                    $.ajax({
                        url: '/get-infrastructures/' + institutionId,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $infrastructure.empty();
                            $infrastructure.append('<option value="">Select Infrastructure</option>');
                            $.each(data, function (i, infrastructure) {
                                $infrastructure.append('<option value="' + infrastructure.id + '">' + infrastructure.water_id + '</option>');
                            });

                            //find selected institution
                            var selectedInstitution = allInstitutions.find(function (institution) {
                                return institution.id == institutionId;
                            });

                            console.log(selectedInstitution);

                            if (selectedInstitution) {
                                $('#institution_name_1').val(selectedInstitution.sch_name_en);
                                $('#institution_latitude').val(selectedInstitution.lat);
                                $('#institution_longitude').val(selectedInstitution.lon);
                            }

                            // Show previous institute images (with current/active-inactive controls)
                            renderInstitutionImages(institutionId, $prevImg);
                        },
                        error: function () {
                            $infrastructure.empty();
                            $infrastructure.append('<option value="">Select Infrastructure</option>');
                            $prevImg.html('<span class="text-danger">Error loading previous image.</span>');
                        }
                    });
                } else {
                    $infrastructure.empty();
                    $infrastructure.append('<option value="">Select Infrastructure</option>');
                    $prevImg.empty();
                }
            });


            //onclick #infrastructure_name get date
            $('#infrastructure_name').on('change', function () {
                var $prevImg = $('#previous-image-preview');
                var infrastructure_Id = $(this).val();
                var selectedInfrastructureImage = $(this).find("option:selected").text()+'.jpg';
                var $inspaction_date = $('#inspaction_date');
                $inspaction_date.empty();
                $inspaction_date.append('<option value="">Loading...</option>');
                 //$prevImg.empty();
                if (infrastructure_Id) {
                    $.ajax({
                        url: '/get-inspaction-dates/' + infrastructure_Id,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $inspaction_date.empty();
                            $inspaction_date.append('<option value="">Select Inspaction Date</option>');
                            $.each(data.inspection_dates, function (i, inspactionInfo) {
                                $inspaction_date.append('<option value="' + inspactionInfo.inspection_date + '">' + inspactionInfo.inspection_date + '</option>');
                            });


                            //data.all_images array render all images in #previous-image-preview
                            var uploadType = $('#upload_type').val();
                            if (data.all_images.length && uploadType == 'infrastructure') {
                                $prevImg.empty();
                                $.each(data.all_images, function (i, image) {
                                     var imgUrl = image.url;
                                     var isCurrentImage = image.is_current_image == 1;
                                     var isActive = image.status !== 'inactive';
                                     var wrapper = $('<div class="preview-img-wrapper"></div>');
                                     wrapper.append('<img src="' + imgUrl + '" class="preview-img" style="width:100px;height:100px;object-fit:cover;">');
                                     wrapper.append('<button type="button" class="remove-img-btn delete-image-btn" data-image-id="' + image.id + '" title="Delete image">&times;</button>');
                                     wrapper.append(
                                         '<div class="current-image-radio">' +
                                             '<input type="radio" name="current_image" class="current-image-selector" data-image-id="' + image.id + '"' +
                                                 (isCurrentImage ? ' checked' : '') +
                                                 (!isActive ? ' disabled' : '') + '>' +
                                             '<label>Current Image</label>' +
                                         '</div>'
                                     );
                                     wrapper.append(
                                         '<div class="image-status-toggle">' +
                                             '<label class="switch">' +
                                                 '<input type="checkbox" class="image-status-selector" data-image-id="' + image.id + '"' +
                                                     (isActive ? ' checked' : '') +
                                                     (isCurrentImage ? ' disabled' : '') + '>' +
                                                 '<span class="slider"></span>' +
                                             '</label>' +
                                             '<span class="image-status-label">' + (isActive ? 'Active' : 'Inactive') + '</span>' +
                                         '</div>'
                                     );
                                     $prevImg.append(wrapper);
                                 });
                             } else {
                                $prevImg.html('<span class="text-muted">No previous image found.</span>');
                             }

                        },
                        error: function () {
                            $inspaction_date.empty();
                            $inspaction_date.append('<option value="">Select Inspaction Date</option>');
                        }
                    });
                } else {
                    $inspaction_date.empty();
                    $inspaction_date.append('<option value="">Select Inspaction Date</option>');
                }
            });




            //onchange inspaction_date get inspaction images and preview in #previous-image-preview
            $('#inspaction_date').on('change', function () {
                var $prevImg = $('#previous-image-preview');
                var inspaction_date = $(this).val();
                var infrastructure_id = $('#infrastructure_name').val();
                if (inspaction_date) {
                    $.ajax({
                        url: '/get-inspaction-images/' + infrastructure_id + '/' + inspaction_date,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $prevImg.empty();
                            $.each(['image1', 'image2', 'image3'], function (i, slot) {
                                var image = data[slot];

                                if (!image || image.trim() === '') {
                                    return; // continue to next iteration
                                }

                                var imgUrl = ("{{ Storage::disk('mis_uploads')->url('/') }}" + image).replace('upload/upload', 'upload');
                                var wrapper = $('<div class="preview-img-wrapper"></div>');
                                wrapper.append('<img src="' + imgUrl + '" class="preview-img" style="width:100px;height:100px;object-fit:cover;">');
                                wrapper.append('<button type="button" class="remove-img-btn delete-image-btn" data-url="/delete-inspection-image" data-inspection-id="' + data.id + '" data-slot="' + slot + '" title="Delete image">&times;</button>');
                                $prevImg.append(wrapper);
                            });
                            if (!$prevImg.find('img').length) {
                                $prevImg.html('<span class="text-muted">No previous image found.</span>');
                            }
                        },
                        error: function () {
                            $prevImg.html('<span class="text-danger">Error loading images.</span>');
                        }
                    });
                } else {
                    $prevImg.empty();
                }
            });

            //onclick upload call upload method with all input data
            $('#uploadBtn').on('click', function () {
                var formData = new FormData();
                var files = $('#files')[0].files;
                for (var i = 0; i < files.length; i++) {
                    formData.append('files[]', files[i]);
                }
                $.ajax({
                    url: '/upload',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        alert(response.message);
                    },
                    error: function (xhr, status, error) {
                        alert('Error uploading files.');
                    }
                });
            });

            // Handle current image radio button change
            $(document).on('change', '.current-image-selector', function () {
                var imageId = $(this).data('image-id');
                var $radio = $(this);

                $.ajax({
                    url: '/update-current-image',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        image_id: imageId
                    },
                    success: function (response) {
                        if (response.success) {
                            // Show success message
                            showNotification('Current image status updated successfully.', 'success');
                            // Re-enable the toggle on the previously-current image(s), then lock the new current image
                            $radio.closest('#previous-image-preview').find('.image-status-selector').prop('disabled', false);
                            $radio.closest('.preview-img-wrapper').find('.image-status-selector').prop('disabled', true);
                        } else {
                            showNotification(response.message || 'Failed to update current image status.', 'danger');
                            $radio.prop('checked', false);
                        }
                    },
                    error: function (xhr, status, error) {
                        showNotification('Error updating current image.', 'danger');
                        $radio.prop('checked', false);
                    }
                });
            });

            // Handle active/inactive image status toggle
            $(document).on('change', '.image-status-selector', function () {
                var $toggle = $(this);
                var imageId = $toggle.data('image-id');
                var newStatus = $toggle.is(':checked') ? 'active' : 'inactive';
                var $wrapper = $toggle.closest('.preview-img-wrapper');
                var $label = $wrapper.find('.image-status-label');
                var $currentRadio = $wrapper.find('.current-image-selector');

                if (newStatus === 'inactive' && $currentRadio.is(':checked')) {
                    showNotification('The current image cannot be made inactive.', 'danger');
                    $toggle.prop('checked', true);
                    return;
                }

                $.ajax({
                    url: '/update-image-status',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        image_id: imageId,
                        status: newStatus
                    },
                    success: function (response) {
                        if (response.success) {
                            showNotification('Image status updated successfully.', 'success');
                            $label.text(newStatus === 'active' ? 'Active' : 'Inactive');
                            $currentRadio.prop('disabled', newStatus === 'inactive');
                        } else {
                            showNotification(response.message || 'Failed to update image status.', 'danger');
                            $toggle.prop('checked', !$toggle.is(':checked'));
                        }
                    },
                    error: function (xhr) {
                        var message = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error updating image status.';
                        showNotification(message, 'danger');
                        $toggle.prop('checked', !$toggle.is(':checked'));
                    }
                });
            });

            // Handle deleting an individual previous image
            $(document).on('click', '.delete-image-btn', function () {
                var $btn = $(this);
                var $wrapper = $btn.closest('.preview-img-wrapper');

                if ($wrapper.find('.current-image-selector').is(':checked')) {
                    showNotification('The current image cannot be deleted.', 'danger');
                    return;
                }

                if (!confirm('Are you sure you want to delete this image?')) {
                    return;
                }

                $.ajax({
                    url: $btn.data('url') || '/delete-image',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        image_id: $btn.data('image-id'),
                        inspection_id: $btn.data('inspection-id'),
                        slot: $btn.data('slot')
                    },
                    success: function (response) {
                        if (response.success) {
                            showNotification('Image deleted successfully.', 'success');
                            var $prevImg = $wrapper.closest('#previous-image-preview');
                            $wrapper.remove();
                            if (!$prevImg.find('img').length) {
                                $prevImg.html('<span class="text-muted">No previous image found.</span>');
                            }
                        } else {
                            showNotification(response.message || 'Failed to delete image.', 'danger');
                        }
                    },
                    error: function (xhr) {
                        var message = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error deleting image.';
                        showNotification(message, 'danger');
                    }
                });
            });

            // Function to show notification
            function showNotification(message, type) {
                // Remove existing notification if any
                $('.ajax-notification').remove();

                var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show ajax-notification" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">' +
                    message +
                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                    '<span aria-hidden="true">&times;</span>' +
                    '</button>' +
                    '</div>';

                $('body').append(alertHtml);

                // Auto-hide after 3 seconds
                setTimeout(function() {
                    $('.ajax-notification').fadeOut(function() {
                        $(this).remove();
                    });
                }, 3000);
            }

        });



        function validateImageLimit(input) {
            let maxLimit = 3;
            let uploadType = document.getElementById('upload_type').value;

            if (uploadType === 'institute' || uploadType === 'infrastructure') {
                maxLimit = 1;
            } else if (uploadType === 'inspection') {
                // Previous inspection images are kept, so only the empty slots are available
                maxLimit -= document.querySelectorAll('#previous-image-preview [data-slot]').length;
            }

            if (input.files.length > maxLimit) {
                alert(maxLimit > 0
                    ? `You can upload a maximum of ${maxLimit} image${maxLimit > 1 ? 's' : ''}.`
                    : 'This inspection already has 3 images. Remove one before uploading.');
                input.value = '';
            }
        }
    </script>


@endsection
