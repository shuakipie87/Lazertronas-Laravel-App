<!DOCTYPE html>
<html lang="en" ng-app="app">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.10/angular.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.10/angular-route.min.js"></script>
    <link href="{{ asset('/cms/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/redactor.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/jquery-ui.structure.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/cms/css/jquery-ui.theme.min.css') }}" rel="stylesheet">
    <script>
        angular.module('app', ['ngRoute'])

            .config(function($routeProvider) {

                $routeProvider
                    .when('/', {
                        controller:'ModuleController',
                        templateUrl:'{{ asset('app/detail.html') }}'
                    })
                    .when('/:moduleId', {
                        controller:'ModuleController',
                        templateUrl:'{{ asset('app/detail.html') }}',
                    });
            })

            .controller('AppController', function() {
                var app = this;
                app.menuList = {!! $menu !!};
            })

            .controller('ModuleController', function($location, $routeParams) {


                var moduleId = $routeParams.moduleId, projectIndex;
                var app = this;
                if(moduleId == 'categories') {
                    app.name = '{!! $items['categories']['name'] !!}';
                    app.items = {!! $items['categories']['items']->toJson() !!};
                } else {
                    app.name = '{!! $items['texts']['name'] !!}';
                    app.items = {!! $items['texts']['items']->toJson() !!};
                }

                var location2 = $location.path();
                app.menuList = {!! $menu !!};
            })
        ;
    </script>
</head>

<body>

<div ng-controller="AppController as menus">
    <nav class="navbar">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav" style="float:none">
                    <li ng-repeat="(link,name) in menus.menuList">
                        <a href="#!@{{link}}" ng-class="{active: location === '/'}">@{{name}}</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<div ng-view></div>

</body>
</html>
