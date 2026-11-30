
@extends('layouts.main')

@section('content')
<section class="hero vbottom gray">
  <!-- Background-->
  <div style="background-image: url(/images/08.jpg); transform: translate3d(0px, 0px, 0px);" class="bg faded parallax"></div>
  <div class="container">
    <!-- Content-->
    <div class="content">
      <h1>{{ $service->title }}</h1>
      <p>{{ $service->short_text }}</p>
    </div>
  </div>
</section>
<section>
	
	<div class="container">
		<div class="grid">
			
			<div class="grid-sizer"></div>
			@foreach($service->images as $s)
			<a href="{{ $s->full_path() }}" class="grid-item lightbox">
              <div style="background-image: url({{ $s->thumb_path() }} )" class="thumb"></div>
              <div class="caption">
                <div class="type"></div>
                <div class="description">
                  <h4>{{ $s->text1 }}</h4>
                  <p>{{ $s->text2 }}</p>
                </div>
              </div>
            </a>
            @endforeach
		</div>	
	</div>
</section>
@stop