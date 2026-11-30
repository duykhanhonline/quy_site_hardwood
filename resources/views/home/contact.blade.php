@extends('layouts.main')
@section('css_add')

<style>
@media only screen and (max-width: 768px) {

  
}
#main-container-1{

      margin-top:100px;
  }

  #main-container-2{

      margin-bottom:150px;
  }
</style>
@stop
@section('content')
<br/>
<div  class="container">
  
  <div id="main-container-1" class="content">
    <div class="row">
      <div class="col-md-7">
        <h2>Please Fill The Form Below</h2>
      </div>
    </div>
  </div>
</div>
<div class="container" id="main-container-2">
  <!-- Portfolio grid-->
  <div class="grid contact-container" style="position: relative; height: 520.1px;">
    <div class="grid-sizer"></div>
    <div class="grid-item contact-form" style="position: absolute; left: 0%; top: 0px;">
      <div class="inner">
        <form id="form" action="/php/mail.php" name="form">
          <div class="row">
            <div class="col-md-6">
              <input placeholder="* Your name" name="name" required="" type="text" class="form-control" style="background-image: url(&quot;data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGP6zwAAAgcBApocMXEAAAAASUVORK5CYII=&quot;); cursor: auto;">
            </div>
            <div class="col-md-6">
              <input placeholder="* E-mail" name="email" required="" type="email" class="form-control">
            </div>
            <div class="col-md-6">
              <input placeholder="Phone number" name="phone" type="text" class="form-control">
            </div>
            <div class="col-md-6">
              <input placeholder="Website" name="website" type="text" class="form-control">
            </div>
            <div class="col-md-12">
              <textarea placeholder="* Message" name="message" required="" class="form-control"></textarea>
              <button id="send" type="submit" class="btn btn-default">Send</button>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="grid-item contact-details vcenter" style="position: absolute; left: 55%; top: 0px;">
      <div class="inner">
        {!! $text2->full_text !!}
        {!! $text3->full_text !!}
      </div>
    </div>
  </div>
  <div class="grid" style="position: relative; height: 629.966px;">
    <div class="grid-sizer"></div>
    <div class="grid-item" style="position: absolute; left: 0%; top: 0px;">
      <div style="background-image: url(../images/thumbs/10.png)" class="thumb"></div>
    </div>
    <div class="grid-item large" style="position: absolute; left: 33.254%; top: 0px;">
      <div style="background-image: url(../images/office/01.jpg)" class="thumb"></div>
    </div>
    <div class="grid-item" style="position: absolute; left: 0%; top: 314px;">
      <div style="background-image: url(../images/office/02.jpg)" class="thumb"></div>
    </div>
  </div>
</div>
@stop