<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>Category Tree | Glowing - Admin & Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Advanced Category Management with jsTree" name="description">
    <meta content="Themesdesign" name="author">

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <!-- Select2 CDN -->

    @if (app()->getLocale() == 'ar')
        <link href="{{ asset('assets/css/bootstrap-rtl.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/css/app-rtl.min.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">
    @endif

    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.12/themes/default/style.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <link href="{{ asset('assets/libs/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @php
        $font = app()->getLocale() == 'ar' ? 'Tajawal' : 'Comfortaa';
    @endphp

      <style>
        :root {
            --sidebar-icon-size: 22px;
            --sidebar-icon-margin: 14px;
            --sidebar-item-spacing: 14px;
            --submenu-icon-size: 20px;
            --submenu-icon-margin: 12px;
        }

        .vertical-menu {
            font-family: '{{ $font }}' !important;
            font-weight: bold !important;
        }

        .sidebar-icon {
            width: var(--sidebar-icon-size);
            height: var(--sidebar-icon-size);
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        /* تحديد اتجاه الهوامش بناءً على اللغة */
        html[dir="rtl"] .sidebar-icon {
            margin-left: var(--sidebar-icon-margin);
            margin-right: 0;
        }

        html[dir="ltr"] .sidebar-icon {
            margin-right: var(--sidebar-icon-margin);
            margin-left: 0;
        }

        .submenu-icon {
            width: var(--submenu-icon-size);
            height: var(--submenu-icon-size);
            flex-shrink: 0;
        }

        html[dir="rtl"] .submenu-icon {
            margin-left: var(--submenu-icon-margin);
            margin-right: 0;
        }

        html[dir="ltr"] .submenu-icon {
            margin-right: var(--submenu-icon-margin);
            margin-left: 0;
        }

        /* زيادة المسافة بين عناصر القائمة */
        .metismenu li {
            margin-bottom: var(--sidebar-item-spacing);
            position: relative;
        }

        .metismenu li a {
            padding: 16px 20px;
            transition: all 0.3s ease;
            position: relative;
        }

        .metismenu li a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* تحسين العداد */
        .menu-counter {
            background: #f46a6a;
            color: white;
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            min-width: 24px;
            text-align: center;
            margin-inline-start: auto;
            flex-shrink: 0;
        }

        /* تحسين الأسهم في القوائم الفرعية */
        .menu-arrow {
            transition: transform 0.3s ease;
            margin-inline-start: 8px;
        }

        html[dir="rtl"] .has-submenu.active .menu-arrow {
            transform: rotate(90deg);
        }

        html[dir="ltr"] .has-submenu.active .menu-arrow {
            transform: rotate(-90deg);
        }

        /* تحسين القوائم الفرعية */
        .submenu {
            background-color: rgba(0, 0, 0, 0.2);
        }

        .submenu li {
            margin-bottom: 8px;
        }

        .submenu li a {
            padding: 12px 20px 12px 40px;
            font-size: 14px;
        }

        html[dir="ltr"] .submenu li a {
            padding: 12px 40px 12px 20px;
        }

        /* تحسين التمرير */
        .vertical-menu {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
        }

        .vertical-menu::-webkit-scrollbar {
            width: 6px;
        }

        .vertical-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        .vertical-menu::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        /* ارفع الكروت فوق الفوتر */
        .main-content {
            padding-bottom: 80px;
        }

        /* تعديل بسيط للفوتر بتاع الكروت */
        .card-footer {
            position: relative;
            z-index: 2;
        }
/* اتجاه الصفحة */
.rtl {
    direction: rtl;
    text-align: right;
}

.ltr {
    direction: ltr;
    text-align: left;
}

/* الأكواد دايمًا LTR */
#codesContainer {
    direction: ltr;
    text-align: left;
}

/* صف الكودين */
.code-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 6px;
}

/* عنصر الكود */
.code-item {
    font-family: monospace;
    font-size: 15px;
    color: #2c5aa0;
    white-space: nowrap;
}

        /* الفوتر ثابت */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1;
        }
/* افتراضي LTR */
#sidebar-menu ul li .badge {
    margin-left: auto; /* يدفعها لليمين */
    margin-right: 0;
}

/* لو الصفحة RTL */
html[dir="rtl"] #sidebar-menu ul li .badge {
    margin-left: 0;
    margin-right: auto; /* يدفعها لليسار */
}

        /* الخط حسب اللغة + بولد */
        body {
            font-family: '{{ $font }}' !important;
            font-weight: bold !important;
        }
    </style>


</head>

<body>

    @include('partials.menu')

    <div id="layout-wrapper">
        @yield('content')
    </div>

    @include('partials.footer')

    <!-- JS Files -->
    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

    <!-- DataTables -->
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}"
        rel="stylesheet" />
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/libs/pdfmake/build/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/libs/pdfmake/build/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <!-- Quill -->
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/form-editor.init.js') }}"></script>

    <!-- Dropzone -->
    <script src="{{ asset('assets/libs/dropzone/min/dropzone.min.js') }}"></script>

    <!-- Select2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).on('shown.bs.modal', '.modal', function() {
            $(this).find('.select2, .select2-edit').each(function() {
                if (!$(this).data('select2')) {
                    $(this).select2({
                        dropdownParent: $(this).closest('.modal')
                    });
                }
            });
        });

        $(document).on("change", "#addAdModal #SwitchCheckSizemd", function() {
            let modal = $(this).closest(".modal");
            if (this.checked) {
                modal.find("#externalLinkField").show();
                modal.find("#internalScreenField").hide();
            } else {
                modal.find("#externalLinkField").hide();
                modal.find("#internalScreenField").show();
            }
        });

        $(document).on("change", ".externalToggle", function() {
            let modal = $(this).closest(".modal");
            if (this.checked) {
                modal.find(".externalLinkField").show();
                modal.find(".internalScreenField").hide();
            } else {
                modal.find(".externalLinkField").hide();
                modal.find(".internalScreenField").show();
            }
        });

        $(document).on('change', '.imageEnInput', function() {
            $(this).closest('.modal').find('.imageEnPreview')
                .attr('src', URL.createObjectURL(this.files[0]));
        });

        $(document).on('change', '.imageArInput', function() {
            $(this).closest('.modal').find('.imageArPreview')
                .attr('src', URL.createObjectURL(this.files[0]));
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('change', '#addExternalToggle', function() {
                if ($(this).is(':checked')) {
                    $('#addExternalLinkField').show();
                    $('#addInternalScreenField').hide();
                } else {
                    $('#addExternalLinkField').hide();
                    $('#addInternalScreenField').show();
                }
            });


            $(document).on('change', '#imageEnInput', function() {
                $("#imageEnPreview").attr("src", URL.createObjectURL(this.files[0])).show();
            });

            $(document).on('change', '#imageArInput', function() {
                $("#imageArPreview").attr("src", URL.createObjectURL(this.files[0])).show();
            });

        });
    </script>
    <!-- Toastr Flash Messages -->
    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif

        @if (session('message'))
            toastr.success("{{ session('message') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('info'))
            toastr.info("{{ session('info') }}");
        @endif

        @if (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>

    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('scripts')

</body>

</html>
