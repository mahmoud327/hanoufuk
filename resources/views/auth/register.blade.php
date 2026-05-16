<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التبويبات</title>

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">


    <style>
        body,
        html {
            overflow-x: hidden;
            width: 100%;
            direction: rtl;
        }

        .container {
            max-width: 100%;
            padding: 15px;
        }

        .row {
            margin-left: 0;
            margin-right: 0;
        }

        .img-thumbnail {
            max-width: 100%;
            height: auto;
        }

        .card {
            max-width: 100%;
        }

        .dropzone {
            max-width: 100%;
            overflow: hidden;
        }

        .table {
            width: 100%;
            overflow-x: auto;
        }

        /* جعل البحث داخل الخريطة */
        #map-container {
            position: relative;
            width: 100%;
            height: 500px;
            max-width: 800px;
            margin: auto;
        }

        #map {
            width: 100%;
            height: 100%;
            border-radius: 10px;
        }

        #searchInput {
            width: 90%;
            padding: 10px;
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            border-radius: 5px;
            border: 1px solid #ccc;
            background: white;
            font-size: 16px;
        }
    </style>
</head>

<body class="bg-pattern">
    <div class="bg-overlay"></div>

    <div class="account-pages my-5 pt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-6 col-md-8">
                    <div class="card">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="card-body p-4">
                            <div class="text-center">
                                <a href="index.php" class="">
                                    <img src="{{ asset('assets/images/logo.png') }}" alt="" height="125"
                                        class="auth-logo logo-dark mx-auto">
                                </a>
                            </div>

                            {{-- <h4 class="font-size-18 text-muted text-center mt-2">انشاء حساب</h4> --}}
                            <p class="text-muted text-center mb-4">انشاء حساب </p>
                            <div class="container mt-5">
                                <!-- أزرار التبويبات -->

                                <form enctype="multipart/form-data" id="salonForm" action="{{ route('register') }}"
                                    method="post">
                                    @csrf

                                    <!-- محتوى التبويبات -->
                                    <div class="tab-content mt-3" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel">
                                            <div class="form-group">
                                                <label class="d-block">نوع التسجيل:</label>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="type_register" id="type_register_salon" value="0">
                                                    <label class="form-check-label" for="type_register_salon">صاحب صالون</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="type_register" id="type_register_service" value="1">
                                                    <label class="form-check-label" for="type_register_service">مقدم منتجات </label>
                                                </div>
                                            </div>


                                            </div>
                                            <br>


                                            <div class="col-md-12">

                                                <div class="row">
                                                    <div class="col-md-6" id="name_en">
                                                        <div class="form-floating mb-3">
                                                            <label for="salonNameEn">name(English) </label>

                                                            <input type="text" class="form-control"
                                                                placeholder="Salon Name (EN)" name="name_en">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6" id="name_ar">
                                                        <div class="form-floating mb-3">
                                                            <label for="salonNameAr">اسم بالعربى  </label>

                                                            <input type="text" class="form-control"
                                                                placeholder="Salon Name (AR)" name="name_ar">
                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>

                                                <div class="mb-4 ">
                                                    <label class="form-label" for="username">اسم المستخدم<span
                                                            class="text-danger">
                                                            * </span></label>
                                                    <input type="text" class="form-control" id="username"
                                                        name="name" placeholder="كلمة المرور">
                                                </div>


                                                <div class="form-group">
                                                    <label class="d-block">نوع الحساب:</label>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio"
                                                            name="account_type" id="individual" value="individual">
                                                        <label class="form-check-label" for="ind">فردي</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio"
                                                            name="account_type" id="corporate" value="corp">
                                                        <label class="form-check-label" for="ctop">شركة</label>
                                                    </div>
                                                </div>

                                                <!-- الاسم -->


                                                <!-- تاريخ الميلاد -->
                                                <div class="form-group">
                                                    <label for="birthdate">تاريخ الميلاد</label>
                                                    <input type="date" class="form-control" id="birthdate"
                                                        name="birthdate">
                                                </div>

                                            <div class="form-group">
                                                <label for="full_name">الاسم الكامل</label>
                                                <input type="text" class="form-control" id="full_name"
                                                    name="full_name" placeholder="أدخل اسمك الكامل" required minlength="8">
                                            </div>

                                            <div class="form-group">
                                                <label for="first_name">الاسم الأول</label>
                                                <input name="first_name" type="text" class="form-control" id="first_name"
                                                    placeholder="أدخل الاسم الأول" required minlength="5">
                                            </div>

                                            <!-- الاسم الأوسط -->
                                            <div class="form-group">
                                                <label for="middle_name">الاسم الأوسط</label>
                                                <input name="middle_name" type="text" class="form-control" id="middle_name"
                                                    placeholder="أدخل الاسم الأوسط" required minlength="5">
                                            </div>

                                            <!-- الاسم الأخير -->
                                            <div class="form-group">
                                                <label for="last_name">الاسم الأخير</label>
                                                <input name="last_name" type="text" class="form-control" id="last_name"
                                                    placeholder="أدخل الاسم الأخير" required minlength="5">
                                            </div>





                                                <!-- الجنس -->
                                                <div class="form-group">
                                                    <label class="d-block">الجنس:</label>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="gender"
                                                            id="male" value="Mr">
                                                        <label class="form-check-label" for="male">ذكر</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="gender"
                                                            id="female" value="Ms">
                                                        <label class="form-check-label" for="female">أنثى</label>
                                                    </div>
                                                </div>
                                                <br>




                                                <div class="mb-4">
                                                    <label class="form-label" for="useremail">رقم الهاتف<span
                                                            class="text-danger"> * </span></label>
                                                    <input type="text" class="form-control" id="Phone"
                                                        name="phone" placeholder="رقم الهاتف">
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label" for="useremail">البريد الالكترونى<span
                                                            class="text-danger"> * </span></label>
                                                    <input type="email" class="form-control" id="useremail"
                                                        name="email" placeholder="البريد الالكترونى">
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label" for="userpassword">كلمة المرور<span
                                                            class="text-danger"> * </span></label>
                                                    <input type="password" class="form-control" id="userpassword"
                                                        name="password" placeholder="كلمه المرور">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bannerImage" class="form-label">الصور</label>
                                                    <input type="file" class="form-control" id="bannerImage"
                                                        required name="image" onchange="previewImage(event)">
                                                    <img id="imagePreview" alt="Banner Image Preview"
                                                        class="img-thumbnail mt-2" style="display: none;"
                                                        width="100">
                                                </div>




                                                <!-- باقي الحقول هنا -->
                                                <div id="map-container">

                                                    <input id="searchInput" type="text"
                                                        placeholder="ابحث عن موقع...">

                                                    <div id="map"></div>
                                                </div>

                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="salonAddress"
                                                        placeholder="Salon Address" name="location"
                                                        style="height: 100px;" readonly>
                                                    <label for="salonAddress">عنوان </label>
                                                </div>


                                            </div>

                                            <div class="mb-3" id="services_div">
                                                <label for="services" class="form-label">القسم</label>
                                                <select class="form-control select2" id="services" name="service_ids[]" multiple>
                                                    @foreach ($services as $service)
                                                        <option value="{{ $service->id }}">
                                                            {{ $service->getTranslation('name', 'ar') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="row">

                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="file" class="form-control" id="salonNameAr" required
                                                            placeholder="Salon Name (AR)" name="comerical_file">
                                                        <label for="salonNameAr"> الرخصة المهنيه او السجل
                                                            التجارى</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="salonNameAr" required
                                                            placeholder="Salon Name (AR)" name="licence">
                                                        <label for="salonNameAr"> رقم السجل او الرقم الرخصه</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">

                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="file" class="form-control" id="salonNameAr" required
                                                            placeholder="Salon Name (AR)" name="national_file"
                                                            required>
                                                        <label for="salonNameAr"> الهويه الوطنيه
                                                        </label>
                                                    </div>
                                                </div>


                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <label>ايبان</label>
                                                        <input type="text" name="iban" class="form-control" required>
                                                    </div>
                                                </div>

                                            </div>
                                            {{-- Dropzone for Image Upload --}}
                                            <div class="dropzone" id="salonImageDropzone">
                                                <div class="dz-message needsclick text-center">
                                                    <i class="display-4 text-muted mdi mdi-cloud-upload-outline"></i>
                                                    <h4>ارفع الصور</h4>
                                                </div>
                                            </div>

                                            <input type="hidden" id="uploadedImages" name="uploaded_images"
                                                value="[]">
                                            <input type="hidden" id="lat" name="latitude" value="">
                                            <input type="hidden" id="lng" name="longitude" value="">

                                        </div>

                                        <div class="tab-pane fade" id="contact" role="tabpanel">
                                            <h3>الرخصة المهنيه او السجل التجارى</h3>
                                            <div class="row">

                                            </div>
                                        </div>
                                        {{-- <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="term-conditionCheck" required onclick="openTermsModal()">
                                            <label class="form-check-label fw-normal" for="term-conditionCheck">اوافق
                                                على الشروط والاحكام
                                            </label>
                                        </div> --}}

                                        <input type="checkbox" class="btn btn-primary" data-toggle="modal"
                                            data-target="#exampleModalCenter" id="term-conditionCheck" required
                                            onclick="openTermsModal()">

                                        <label class="form-check-label fw-normal" for="term-conditionCheck">

                                            إقرء الشروط للموافقه
                                        </label>


                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModalCenter" tabindex="-1"
                                            role="dialog" aria-labelledby="exampleModalCenterTitle"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        </h5>
                                                        <button type="button" class="close" id="icon_close"
                                                            data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {!! html_entity_decode($term->getTranslation('description', 'ar')) !!}


                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            id="close" data-dismiss="modal">اغلاق</button>
                                                        <button type="button" id="accept"
                                                            class="btn btn-primary">موافق</button>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-grid mt-4">
                                            <button class="btn btn-primary waves-effect waves-light"
                                                type="submit">انشاء حساب</button>
                                        </div>
                                </form>

                                <!-- Button trigger modal -->




                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- سكريبتات Bootstrap و jQuery -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {
            $('#services').select2({
                placeholder: "اختر الخدمات",
                allowClear: true
            });
        });
    </script>


    <script>
   $("input[type='radio']").on('change', function() {
            if ($(this).val() == 1) {
                $('#salonImageDropzone,#services_div').css('display', 'none');
            } else if($(this).val() ==0){

                $('#salonImageDropzone','#services_div').css('display', 'inline');
            }
        });
    </script>
    <script>
        let map, marker, searchBox, geocoder;

        function initMap() {
            var defaultLocation = {
                lat: 24.7136,
                lng: 46.6753
            }; // الرياض
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 10,
                center: defaultLocation
            });
            geocoder = new google.maps.Geocoder();
            marker = new google.maps.Marker({
                position: defaultLocation,
                map: map,

                draggable: true
            });

            // إضافة مربع البحث
            var input = document.getElementById('searchInput');
            searchBox = new google.maps.places.SearchBox(input);

            // تحسين نتائج البحث لتكون ضمن نطاق الخريطة
            map.addListener('bounds_changed', function() {
                searchBox.setBounds(map.getBounds());
            });

            searchBox.addListener('places_changed', function() {
                var places = searchBox.getPlaces();

                if (places.length === 0) return;

                var place = places[0];

                if (!place.geometry) return;

                // تحديث الخريطة والماركر
                map.setCenter(place.geometry.location);
                map.setZoom(15);
                marker.setPosition(place.geometry.location);

                // تحديث العنوان
                document.getElementById('salonAddress').value = place.formatted_address;
                document.getElementById('lat').value = place.geometry.location.lat();
                document.getElementById('lng').value = place.geometry.location.lng();
            });

            // عند سحب الماركر، يتم تحديث العنوان
            google.maps.event.addListener(marker, 'dragend', function(event) {
                updateAddress(event.latLng);
            });

            // عند الضغط على الخريطة، يتم وضع الماركر
            google.maps.event.addListener(map, 'click', function(event) {
                marker.setPosition(event.latLng);
                updateAddress(event.latLng);
            });
        }

        // تحديث العنوان عند اختيار موقع
        function updateAddress(latLng) {
            geocoder.geocode({
                'location': latLng
            }, function(results, status) {
                if (status === 'OK' && results[0]) {
                    document.getElementById('searchInput').value = results[0].formatted_address;
                    document.getElementById('salonAddress').value = results[0].formatted_address;
                    document.getElementById('lat').value = latLng.lat();
                    document.getElementById('lng').value = latLng.lng();
                }
            });
        }
    </script>

    <script>
        function previewImage(event, bannerId = null) {
            var reader = new FileReader();
            reader.onload = function() {
                var outputId = bannerId ? 'imagePreview' + bannerId : 'imagePreview';
                var output = document.getElementById(outputId);
                output.src = reader.result;
                output.style.display = 'block'; // Show the image when file is selected
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        let uploadedImagePaths = []; // لتخزين مسارات الصور

        const salonImageDropzone = new Dropzone("#salonImageDropzone", {
            url: "{{ route('salons.uploadImages') }}",
            paramName: "images",
            maxFilesize: 2, // Max file size in MB
            acceptedFiles: "image/*",
            uploadMultiple: true,
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            init: function() {
                this.on("success", function(file, response) {
                    // حفظ مسارات الصور المرفوعة في المصفوفة
                    uploadedImagePaths = uploadedImagePaths.concat(response.paths);
                    console.log(uploadedImagePaths);


                    // تحديث الحقل المخفي داخل الفورم لإرسال المسارات
                    document.getElementById('uploadedImages').value = JSON.stringify(
                        uploadedImagePaths);
                });

                this.on("error", function(file, errorMessage) {
                    console.error("Upload error:", errorMessage);
                });

                this.on("removedfile", function(file) {
                    // إزالة مسار الصورة المحذوفة من المصفوفة
                    const index = uploadedImagePaths.indexOf(file.name);
                    if (index !== -1) {
                        uploadedImagePaths.splice(index, 1);
                    }
                    document.getElementById('uploadedImages').value = JSON.stringify(
                        uploadedImagePaths);
                });
            }
        });
    </script>
    <style>
        #salonImageDropzone {
            display: flex;
            flex-wrap: wrap;
            /* لتمكين الصفوف عند امتلاء الصف الأول */
            gap: 10px;
            /* تباعد بين الصور */
            justify-content: flex-start;
            /* لمحاذاة الصور في الصف */
        }

        .dropzone {
            border: 1px dashed #007bff;
            padding: 20px;
            border-radius: 10px;
            background: #f9f9f9;
        }



        .dz-filename,
        .dz-details,
        .dz-success-mark,
        .dz-error-mark {
            display: none;
        }
    </style>


    <script>
        function openTermsModal() {
            var checkbox = document.getElementById("term-conditionCheck");

            if (!checkbox.checked) {
                checkbox.removeAttribute("data-target");
            } else {
                checkbox.setAttribute("data-target", "#exampleModalCenter");
            }
        }
        $('#close,#icon_close').on('click', function() {
            $('#term-conditionCheck').prop('checked', false);

        })
        $('#accept').on('click', function() {
            $('#exampleModalCenter').modal('hide'); // إغلاق المودال بشكل صحيح
            $('#term-conditionCheck').prop('checked', true); // تحديد الـ checkbox
        });
    </script>


    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDDikvw36767K97f7MpxrpHYw6vqaJ9emg&libraries=places&callback=initMap">
    </script>
</body>

</html>
