<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <link href="{{ asset('/cms/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/redactor.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/jquery-ui.structure.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/jquery-ui.theme.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/timepicker.css') }}" rel="stylesheet">

    <link href="{{ asset('/cms/css/bootstrap-datepicker.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="/wysiwyg/css/froala_editor.css">
    <link rel="stylesheet" href="/wysiwyg/css/froala_style.css">
    <link rel="stylesheet" href="/wysiwyg/css/plugins/image_manager.css">
    <link rel="stylesheet" href="/wysiwyg/css/plugins/image.css">
    <link rel="stylesheet" href="/wysiwyg/css/plugins/code_view.css">
    <link rel="stylesheet" href="/wysiwyg/css/plugins/colors.css">
    <link rel="stylesheet" href="/wysiwyg/css/plugins/table.css">
    <link rel="stylesheet" href="/wysiwyg/css/plugins/file.css">
</head>
<body>
<nav class="navbar navbar-default" style="border-radius: 0">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Menu</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand admin-logo" href="#"><img src="/images/logo.png" alt="Admin"></a>
        </div>

        @if(Auth::guard('admin')->check())
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav" style="float:none">
                    <li>
                        <a href="{{ url('/admin/googleCalendars') }}"
                           class="@if (Request::is('admin/googleCalendars*')) btn-info @endif btn-default">Kalendoriai</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/calendar') }}"
                           class="@if (Request::is('admin/calendar*')) btn-info @endif btn-default">Kambariai</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/reservation') }}"
                           class="@if (Request::is('admin/reservation*')) btn-info @endif btn-default">Rezervacijos</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/discount') }}"
                           class="@if (Request::is('admin/discount*')) btn-info @endif btn-default">Nuolaidos</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/gift') }}"
                           class="@if (Request::is('admin/gift*')) btn-info @endif btn-default">Dovanų kuponai</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/customer') }}"
                           class="@if (Request::is('admin/customer*')) btn-info @endif btn-default">Registruoti klientai</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/duk') }}"
                           class="@if (Request::is('admin/duk*')) btn-info @endif btn-default">DUK</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/blog') }}"
                           class="@if (Request::is('admin/blog*')) btn-info @endif btn-default">Straipsniai</a>
                    </li>
                    <li>
                        <a href="{{ url('/admin/setting') }}"
                           class="@if (Request::is('admin/setting*')) btn-info @endif btn-default">{{ trans('admin.texts') }}</a>
                    </li>
                        <li>
                            <a href="{{ url('/admin/user') }}"
                               class="@if (Request::is('admin/user*')) btn-info @endif btn-default">{{ trans('admin.admins') }}</a>
                        </li>
                    <li class="pull-right"><a href="{{ url('/admin/logout') }}">{{ trans('admin.logout') }}</a></li>
                </ul>
            </div>
        @endif
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

<!-- Scripts -->
<script src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.1/js/bootstrap.min.js"></script>


<script src="/wysiwyg/js/froala_editor.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/code_view.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/colors.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/table.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/url.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/image.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/file.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/image_manager.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/align.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/lists.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/url.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/link.min.js"></script>
<script type="text/javascript" src="/wysiwyg/js/plugins/paragraph_format.min.js"></script>

<link href="/cms/css/select2.min.css" rel="stylesheet"/>
<script src="/cms/js/select2.min.js"></script>
<script src="/cms/js/redactor.js"></script>
<script src="/cms/js/jquery-ui.min.js"></script>
<script src="/cms/js/jquery-ui-timepicker-addon.js"></script>
<script src="/cms/js/jquery-ui.multidatespicker.js"></script>

<script src="/cms/js/bootstrap-datepicker.js"></script>

<script src="/cms/js/script.js"></script>
@yield('footer')
</body>
</html>
