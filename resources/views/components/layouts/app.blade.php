@props(['title' => config('app.name', 'E-Learning')])

@include('layouts.app', ['slot' => $slot, 'title' => $title])
