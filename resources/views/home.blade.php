@extends('layouts.main')


@section('content')
<style>
@media only screen and (max-width: 768px) {

	#main-container-1{

			margin-top:75px;
	}
}

</style>
<section>
        <div class="container content" id="main-container-1">
          <div class="row">
            <div class="col-md-8 col-md-offset-2">
              

              {!! $text1 !!}
            </div>
          </div>
        </div>
      </section>

@stop

@section('service')
<section class="top-line">
        <div class="container content text-center">
          <div class="row">
          	@foreach($services as $s)
          	<div class="col-md-3 service">
              <div class="icon {{ $s->m_icon }} item"></div>
              <h4><a href="/service?id={{ $s->id }}" >{{ $s->title }}</a></h4>
              <p>{{ $s->short_text}}</p>
            </div>

          	@endforeach
        
          </div>
        </div>
      </section>

@stop


@section('works')
<section>
    <div class="container">

    	
      <div class="intro">
        <h3>Work</h3>
      </div>

      <!-- Portfolio grid-->
      <div class="grid">
        <!-- Portfolio item-->
        <div class="grid-sizer"></div>
        @foreach($my_work as $w)
        <a href="/service?id={{ $w->id }}" class="grid-item">
              <div style="background-image: url({{ $w->thumb_path() }})" class="thumb"></div>
              <div class="caption">
                <div class="type">{{ $w->service->title }}</div>
                <div class="description">
                  <h4>{{ $w->text1 }}</h4>
                  <p>{{ $w->text2 }}</p>
                </div>
              </div>
            </a>
        @endforeach
       </div>

    </div>
</section>


@stop