@php
if(!defined('AST_VRSN')) {
define('AST_VRSN',2.03);
}
@endphp
<!DOCTYPE html>
<html lang="en" itemscope itemtype="http://www.schema.org">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{$person_data['name']??''}}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{$person_data['loqal']['designation']??''}} of Loqal | MetaXtudio | LocoWiz">
        <meta property="og:image" content="{{asset($person_data['image_path']??'')}}">
        <meta name="Keywords" content="">
        <link rel="icon" type="image/png" href="{{asset($person_data['favicon_path']??'')}}">
        <link rel="preload stylesheet" as="style" href="{{asset('vcard/fonts/font-awesome/font-awesome-all.css')}}">
        <link rel="preload stylesheet" as="style" href="{{asset('vcard/css/bootstrap.min.css')}}">
        <link rel="preload stylesheet" as="style" href="{{asset('vcard/fonts/icon_fonts/css/all_icons.css')}}">
        <link rel="preload stylesheet" as="style" href="{{asset('vcard/css/swiper-bundle.min.css')}}">
        <link rel="preload stylesheet" as="style" href="{{asset('vcard/css/v-card/v-card.css')."?v=".AST_VRSN}}">
        <style>
            .error{
                color: brown;
            }
        </style>
        @stack('css')
    </head>
    <body>
        @include('vcard.header')
        @include('vcard.sidebar')
        @yield('content')
        @include('vcard.footer')
        @stack('script')
    </body>
</html>
