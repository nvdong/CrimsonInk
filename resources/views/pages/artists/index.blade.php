@extends('layouts.app')

@section('title', 'Our Tattoo Artists | Crimson Ink Tattoo Studio Hanoi')
@section('body_class', 'wp-singular page-template page-template-elementor_header_footer page wp-custom-logo wp-embed-responsive wp-theme-hello-elementor ehf-header ehf-footer ehf-template-hello-elementor ehf-stylesheet-hello-elementor hello-elementor-default elementor-default elementor-template-full-width elementor-kit-6 elementor-page ci-dark-page')

@section('meta_description', 'Meet the tattoo artists at Crimson Ink Hanoi — their styles, experience and portfolio.')

@section('head')
<link rel="canonical" href="{{ route('page.artists') }}" />
@endsection

@section('content')
<div class="elementor">

	{{-- Banner dùng chung .ci-page-hero, giống /blog. Ảnh nền lấy từ biến
	     --ci-hero-image trong site.css, đúng tấm mà hero Elementor của
	     /gallery đang dùng (crimsontattoo_bg.jpg) nên hai trang khớp nhau. --}}
	<section class="ci-page-hero">
		<div class="ci-page-hero__media" role="img" aria-label="Crimson Ink Tattoo Studio"></div>
		<div class="ci-page-hero__inner">
			<p class="ci-page-hero__eyebrow">Meet Our</p>
			<h1 class="ci-page-hero__title">Professional Tattoo <span>Artists</span></h1>
			<nav class="ci-page-hero__crumbs" aria-label="Breadcrumb">
				<a href="{{ route('page.home') }}">Home</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page">Artists</span>
			</nav>
		</div>
	</section>

	{{-- Tiêu đề đã chuyển lên hero, ở đây chỉ còn danh sách — tránh hai thẻ h1
	     trên cùng một trang. --}}
	<div class="ci-page ci-page--after-hero">
		<div class="ci-page__inner">

		<div class="ci-artists">
			@foreach ($artists as $i => $artist)
				@include('partials.artist-row', ['artist' => $artist, 'reverse' => $i % 2 === 1])
			@endforeach
		</div>

		</div>
	</div>
</div>
@endsection
