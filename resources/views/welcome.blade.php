@extends('layouts.app')

@section('content')
    <x-carousel :recentPosts="$recentPosts" />
    <x-search />
    <x-blog-section />
    <x-hireMe />
    <x-projects-section />
@endsection
